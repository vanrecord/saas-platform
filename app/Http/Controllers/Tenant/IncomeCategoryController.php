<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\IncomeCategoryRequest;
use App\Models\Tenant\IncomeCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use ProtoneMedia\LaravelQueryBuilderInertiaJs\InertiaTable;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class IncomeCategoryController extends Controller
{
    public function index(): Response
    {
        authorizePermission('accounting:incomeCategory:view');

        $globalSearch = AllowedFilter::callback('global', function ($query, $value) {
            if (is_array($value)) {
                $value = implode(' ', $value);
            }
            $term = strtolower(trim($value));
            $query->where(function ($q) use ($term, $value) {
                $q->where(DB::raw('LOWER(name)'), 'LIKE', "%{$term}%")
                    ->orWhere(DB::raw('LOWER(description)'), 'LIKE', "%{$term}%");
                if (is_numeric($value)) {
                    $q->orWhere('id', (int) $value);
                }
            });
        });

        $categories = QueryBuilder::for(IncomeCategory::query())
            ->defaultSort('-id')
            ->allowedSorts(['id', 'name', 'description', 'created_at'])
            ->allowedFilters(['name', $globalSearch])
            ->paginate()
            ->withQueryString();

        return Inertia::render('Tenant/Setting/IncomeCategory/Index', [
            'categories' => $categories,
        ])->table(function (InertiaTable $table) {
            $table->perPageOptions(config('core.per_page_option') ?? [10, 15, 30, 50, 100]);
            $table->withGlobalSearch();
            $table->column(key: 'actions', label: 'Action');
            $table->column(key: 'id', label: 'ID', sortable: true);
            $table->column(key: 'name', label: 'Name', sortable: true, searchable: true);
            $table->column(key: 'description', label: 'Description', sortable: true, searchable: true);
            $table->column(key: 'created_at', label: 'Created Date', sortable: true);
        });
    }

    public function store(IncomeCategoryRequest $request): RedirectResponse
    {
        authorizePermission('accounting:incomeCategory:create');

        $data = $request->validated();
        $data['user_id'] = auth()->id();
        IncomeCategory::create($data);

        return redirect()->route('settings.income-categories.index')
            ->with('success', 'Income category created successfully.');
    }

    public function update(IncomeCategoryRequest $request, $id): RedirectResponse
    {
        authorizePermission('accounting:incomeCategory:edit');

        $category = IncomeCategory::findOrFail($id);
        $category->update($request->validated());

        return redirect()->route('settings.income-categories.index')
            ->with('success', 'Income category updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        authorizePermission('accounting:incomeCategory:delete');

        $category = IncomeCategory::findOrFail($id);
        $category->delete();

        return redirect()->route('settings.income-categories.index')
            ->with('success', 'Income category deleted successfully.');
    }
}
