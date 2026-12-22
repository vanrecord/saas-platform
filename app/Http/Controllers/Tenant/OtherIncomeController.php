<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\OtherIncomeRequest;
use App\Models\Tenant\Deposit;
use App\Models\Tenant\IncomeCategory;
use App\Models\Tenant\PaymentMethod;
use App\Supports\Trait\BuildsUserOptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use ProtoneMedia\LaravelQueryBuilderInertiaJs\InertiaTable;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class OtherIncomeController extends Controller
{
    use BuildsUserOptions;

    public function index(): Response
    {
        authorizePermission('accounting:other-income:view');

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

        $incomes = QueryBuilder::for(Deposit::query()->with('category:id,name'))
            ->defaultSort('-id')
            ->allowedSorts(['note', 'amount'])
            ->allowedFilters([$globalSearch])
            ->paginate()
            ->withQueryString();

        return Inertia::render('Tenant/OtherIncome/Index', [
            'incomes' => $incomes,
            'categories' => IncomeCategory::orderBy('name')->get(['id', 'name'])
                ->map(fn ($c) => ['value' => $c->id, 'text' => $c->name]),
            'methods' => PaymentMethod::active()->orderBy('name')->get()
                ->map(fn ($m) => ['value' => $m->id, 'text' => $m->name]),
            'payers' => $this->userOptions(),
        ])->table(function (InertiaTable $table) {
            $table->perPageOptions(config('core.per_page_option') ?? [10, 15, 30, 50, 100]);
            $table->withGlobalSearch();
            $table->column(key: 'actions', label: 'Action');
            $table->column(key: 'note', label: 'Note', sortable: true);
            $table->column(key: 'category', label: 'Category');
            $table->column(key: 'amount', label: 'Amount', sortable: true);
        });
    }

    public function store(OtherIncomeRequest $request): RedirectResponse
    {
        authorizePermission('accounting:other-income:create');

        $data = $request->validated();
        $data['date'] = $data['date'] ?? now()->toDateString();
        $data['user_id'] = auth()->id();
        Deposit::create($data);

        return redirect()->route('other-income.index');
    }

    public function update(OtherIncomeRequest $request, $id): RedirectResponse
    {
        authorizePermission('accounting:other-income:edit');

        Deposit::findOrFail($id)->update($request->validated());

        return redirect()->route('other-income.index');
    }

    public function destroy($id): RedirectResponse
    {
        authorizePermission('accounting:other-income:delete');

        Deposit::findOrFail($id)->delete();

        return redirect()->route('other-income.index');
    }
}
