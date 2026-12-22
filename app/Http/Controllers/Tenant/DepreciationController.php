<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\DepreciationRequest;
use App\Models\Tenant\Expense;
use App\Models\Tenant\ExpenseCategory;
use App\Models\Tenant\PaymentMethod;
use App\Supports\Trait\BuildsUserOptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use ProtoneMedia\LaravelQueryBuilderInertiaJs\InertiaTable;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class DepreciationController extends Controller
{
    use BuildsUserOptions;

    public function index(): Response
    {
        authorizePermission('accounting:depreciation:view');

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

        $depreciations = QueryBuilder::for(Expense::query()->where('type', true)->with('category:id,name'))
            ->defaultSort('-id')
            ->allowedSorts(['id', 'note', 'amount', 'term'])
            ->allowedFilters([$globalSearch])
            ->paginate()
            ->withQueryString();

        return Inertia::render('Tenant/Depreciation/Index', [
            'depreciations' => $depreciations,
            'categories' => ExpenseCategory::orderBy('name')->get(['id', 'name'])
                ->map(fn ($c) => ['value' => $c->id, 'text' => $c->name]),
            'methods' => PaymentMethod::active()->orderBy('name')->get()
                ->map(fn ($m) => ['value' => $m->id, 'text' => $m->name]),
            'payees' => $this->userOptions(),
        ])->table(function (InertiaTable $table) {
            $table->perPageOptions(config('core.per_page_option') ?? [10, 15, 30, 50, 100]);
            $table->withGlobalSearch();
            $table->column(key: 'actions', label: 'Action');
            $table->column(key: 'id', label: 'ID', sortable: true);
            $table->column(key: 'category', label: 'Category');
            $table->column(key: 'note', label: 'Note', sortable: true);
            $table->column(key: 'amount', label: 'Amount', sortable: true);
            $table->column(key: 'term', label: 'Term', sortable: true);
        });
    }

    public function store(DepreciationRequest $request): RedirectResponse
    {
        authorizePermission('accounting:depreciation:create');

        $data = $request->validated();
        $data['date'] = $data['date'] ?? now()->toDateString();
        $data['user_id'] = auth()->id();
        $data['type'] = true;

        DB::transaction(fn () => $this->buildSchedule(Expense::create($data)));

        return redirect()->route('depreciations.index');
    }

    public function update(DepreciationRequest $request, $id): RedirectResponse
    {
        authorizePermission('accounting:depreciation:edit');

        $expense = Expense::where('type', true)->findOrFail($id);
        $data = $request->validated();
        $data['date'] = $data['date'] ?? $expense->date ?? now()->toDateString();

        DB::transaction(function () use ($expense, $data) {
            $expense->update($data);

            // Rebuild the monthly rows only when something they depend on changed
            if ($expense->wasChanged(['amount', 'term', 'date'])) {
                $this->buildSchedule($expense);
            }
        });

        return redirect()->route('depreciations.index');
    }

    public function destroy($id): RedirectResponse
    {
        authorizePermission('accounting:depreciation:delete');

        $expense = Expense::where('type', true)->findOrFail($id);

        DB::transaction(function () use ($expense) {
            $expense->depreciations()->delete();
            $expense->delete();
        });

        return redirect()->route('depreciations.index');
    }

    /**
     * Spread the amount evenly over `term` months, starting on the expense date.
     */
    private function buildSchedule(Expense $expense): void
    {
        $start = Carbon::parse($expense->date)->setTimeFrom($expense->created_at ?? now());
        $monthly = $expense->amount / $expense->term;

        $expense->depreciations()->delete();
        $expense->depreciations()->createMany(
            collect(range(0, $expense->term - 1))->map(fn ($month) => [
                'amount' => $monthly,
                'depre_at' => $start->copy()->addMonthsNoOverflow($month),
            ])->all()
        );
    }
}
