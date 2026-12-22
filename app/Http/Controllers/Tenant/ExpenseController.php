<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\ExpenseRequest;
use App\Models\Tenant\Expense;
use App\Models\Tenant\ExpenseCategory;
use App\Models\Tenant\PaymentMethod;
use App\Supports\Trait\BuildsUserOptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use ProtoneMedia\LaravelQueryBuilderInertiaJs\InertiaTable;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ExpenseController extends Controller
{
    use BuildsUserOptions;

    public function index(): Response
    {
        authorizePermission('accounting:expense:view');

        $globalSearch = AllowedFilter::callback('global', function ($query, $value) {
            if (is_array($value)) {
                $value = implode(' ', $value);
            }
            $term = strtolower(trim($value));

            $query->where(function ($q) use ($term) {
                $q->where(DB::raw('LOWER(note)'), 'LIKE', "%{$term}%")
                    ->orWhereHas('category', fn ($c) => $c->where(DB::raw('LOWER(name)'), 'LIKE', "%{$term}%"));
            });
        });

        $expenses = QueryBuilder::for(Expense::query()->where('type', false)->with('category:id,name'))
            ->defaultSort('-id')
            ->allowedSorts(['note', 'amount'])
            ->allowedFilters([$globalSearch])
            ->paginate()
            ->withQueryString();

        return Inertia::render('Tenant/Expense/Index', [
            'expenses' => $expenses,
            'categories' => ExpenseCategory::orderBy('name')->get(['id', 'name'])
                ->map(fn ($c) => ['value' => $c->id, 'text' => $c->name]),
            'methods' => PaymentMethod::active()->orderBy('name')->get()
                ->map(fn ($m) => ['value' => $m->id, 'text' => $m->name]),
            'payees' => $this->userOptions(),
        ])->table(function (InertiaTable $table) {
            $table->perPageOptions(config('core.per_page_option') ?? [10, 15, 30, 50, 100]);
            $table->withGlobalSearch();
            $table->column(key: 'actions', label: 'Action');
            $table->column(key: 'note', label: 'Note', sortable: true);
            $table->column(key: 'category', label: 'Category');
            $table->column(key: 'amount', label: 'Amount', sortable: true);
        });
    }

    public function store(ExpenseRequest $request): RedirectResponse
    {
        authorizePermission('accounting:expense:create');

        $data = $request->validated();
        $data['date'] = $data['date'] ?? now()->toDateString();
        $data['user_id'] = auth()->id();
        Expense::create($data);

        return redirect()->route('expenses.index');
    }

    public function update(ExpenseRequest $request, $id): RedirectResponse
    {
        authorizePermission('accounting:expense:edit');

        Expense::where('type', false)->findOrFail($id)->update($request->validated());

        return redirect()->route('expenses.index');
    }

    public function destroy($id): RedirectResponse
    {
        authorizePermission('accounting:expense:delete');

        Expense::where('type', false)->findOrFail($id)->delete();

        return redirect()->route('expenses.index');
    }
}
