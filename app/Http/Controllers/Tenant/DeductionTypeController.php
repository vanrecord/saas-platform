<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\DeductionTypeRequest;
use App\Models\Tenant\DeductionType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use ProtoneMedia\LaravelQueryBuilderInertiaJs\InertiaTable;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class DeductionTypeController extends Controller
{
    public function index(): Response
    {
        authorizePermission('payroll:deduction_type:view');

        $globalSearch = AllowedFilter::callback('global', function ($query, $value) {
            if (is_array($value)) {
                $value = implode(' ', $value);
            }
            $query->where(DB::raw('LOWER(type)'), 'LIKE', '%' . mb_strtolower(trim($value)) . '%');
        });

        $types = QueryBuilder::for(DeductionType::class)
            ->defaultSort('-id')
            ->allowedSorts(['id', 'type'])
            ->allowedFilters([$globalSearch])
            ->paginate()
            ->withQueryString();

        return Inertia::render('Tenant/DeductionType/Index', [
            'deductionTypes' => $types,
        ])->table(function (InertiaTable $table) {
            $table->perPageOptions(config('core.per_page_option') ?? [10, 15, 30, 50, 100]);
            $table->withGlobalSearch();
            $table->column(key: 'actions', label: 'Action');
            $table->column(key: 'id', label: 'ID', sortable: true);
            $table->column(key: 'type', label: 'Type', sortable: true);
        });
    }

    public function store(DeductionTypeRequest $request): RedirectResponse
    {
        authorizePermission('payroll:deduction_type:create');

        DeductionType::create($request->validated() + ['user_id' => auth()->id()]);

        return back();
    }

    public function update(DeductionTypeRequest $request, $id): RedirectResponse
    {
        authorizePermission('payroll:deduction_type:edit');

        DeductionType::findOrFail($id)->update($request->validated());

        return back();
    }

    public function destroy($id): RedirectResponse
    {
        authorizePermission('payroll:deduction_type:delete');

        $type = DeductionType::findOrFail($id);

        // The database would delete the related deductions too, so block it
        if (DB::connection($type->getConnectionName())->table('deductions')->where('deduction_type_id', $type->id)->exists()) {
            return back()->withErrors(['delete' => 'in_use']);
        }

        $type->delete();

        return back();
    }
}
