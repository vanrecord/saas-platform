<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\SalaryRequest;
use App\Models\Tenant\Salary;
use App\Models\Tenant\Service;
use App\Supports\Trait\BuildsUserOptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use ProtoneMedia\LaravelQueryBuilderInertiaJs\InertiaTable;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class SalaryController extends Controller
{
    use BuildsUserOptions;

    public function index(): Response
    {
        authorizePermission('payroll:salary:view');

        $globalSearch = AllowedFilter::callback('global', function ($query, $value) {
            if (is_array($value)) {
                $value = implode(' ', $value);
            }
            $term = '%' . strtolower(trim($value)) . '%';
            $query->whereHas('staff', function ($staff) use ($term) {
                $staff->where(function ($q) use ($term) {
                    $q->where(DB::raw('LOWER(name)'), 'LIKE', $term)
                        ->orWhere(DB::raw('LOWER(username)'), 'LIKE', $term)
                        ->orWhere(DB::raw('LOWER(email)'), 'LIKE', $term)
                        ->orWhereHas('profile', fn ($p) => $p->where(DB::raw('LOWER(firstname)'), 'LIKE', $term)
                            ->orWhere(DB::raw('LOWER(lastname)'), 'LIKE', $term));
                });
            });
        });

        $staffId = (int) request()->query('staff_id') ?: null;
        $salaries = QueryBuilder::for(Salary::query()->with(['staff.profile', 'staff.roles'])
            ->when($staffId, fn ($q) => $q->where('staff_id', $staffId)))
            ->defaultSort('-id')
            ->allowedSorts(['id', 'base', 'rate'])
            ->allowedFilters([$globalSearch])
            ->paginate()
            ->withQueryString()
            ->through(function (Salary $salary) {
                $staff = $salary->staff;
                $name = $staff?->profile?->full_name ?: ($staff?->name ?: ($staff?->username ?: $staff?->email));
                $roles = $staff?->roles->pluck('name')->implode(', ');

                return [
                    'id' => $salary->id,
                    'staff_id' => $salary->staff_id,
                    'staff_name' => $roles ? "{$name} ({$roles})" : $name,
                    'base' => $salary->base,
                    'rate' => $salary->rate,
                    'approved_by' => $salary->approved_by,
                    'service_doctor' => $salary->serviceRows(),
                ];
            });

        return Inertia::render('Tenant/Salary/Index', [
            'salaries' => $salaries,
            'filters' => ['staff_id' => $staffId],
            'users' => $this->userOptions(),
            'services' => Service::orderBy('name')->get(['id', 'name'])
                ->map(fn ($s) => ['value' => $s->id, 'text' => $s->name]),
        ])->table(function (InertiaTable $table) {
            $table->perPageOptions(config('core.per_page_option') ?? [10, 15, 30, 50, 100]);
            $table->withGlobalSearch();
            $table->column(key: 'actions', label: 'Action');
            $table->column(key: 'id', label: 'ID', sortable: true);
            $table->column(key: 'staff_name', label: 'Staff name');
            $table->column(key: 'base', label: 'Base', sortable: true);
            $table->column(key: 'rate', label: 'Rate', sortable: true);
        });
    }

    public function store(SalaryRequest $request): RedirectResponse
    {
        authorizePermission('payroll:salary:create');

        Salary::create($request->salaryData() + ['user_id' => auth()->id()]);

        return redirect()->route('salaries.index');
    }

    public function update(SalaryRequest $request, $id): RedirectResponse
    {
        authorizePermission('payroll:salary:edit');

        Salary::findOrFail($id)->update($request->salaryData());

        return redirect()->route('salaries.index');
    }

    public function destroy($id): RedirectResponse
    {
        authorizePermission('payroll:salary:delete');

        Salary::findOrFail($id)->delete();

        return redirect()->route('salaries.index');
    }
}
