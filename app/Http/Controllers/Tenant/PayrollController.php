<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\PayrollRequest;
use App\Models\Tenant\Payroll;
use App\Supports\Trait\BuildsUserOptions;
use App\Supports\Trait\ClinicInfoTrait;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use ProtoneMedia\LaravelQueryBuilderInertiaJs\InertiaTable;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class PayrollController extends Controller
{
    use BuildsUserOptions, ClinicInfoTrait;

    public function index(): Response
    {
        authorizePermission('payroll:payroll:view');

        $globalSearch = AllowedFilter::callback('global', function ($query, $value) {
            if (is_array($value)) {
                $value = implode(' ', $value);
            }
            $term = '%' . strtolower(trim($value)) . '%';

            $query->whereHas('staff', function ($staff) use ($term) {
                $staff->where(function ($s) use ($term) {
                    $s->where(DB::raw('LOWER(name)'), 'LIKE', $term)
                        ->orWhere(DB::raw('LOWER(username)'), 'LIKE', $term)
                        ->orWhere(DB::raw('LOWER(email)'), 'LIKE', $term)
                        ->orWhereHas('profile', fn ($p) => $p->where(DB::raw('LOWER(firstname)'), 'LIKE', $term)
                            ->orWhere(DB::raw('LOWER(lastname)'), 'LIKE', $term));
                });
            });
        });

        // With no dates chosen, show the current month
        $startDate = $this->filterDate('start_date');
        $endDate = $this->filterDate('end_date');
        if (!$startDate && !$endDate) {
            $startDate = now()->startOfMonth()->toDateString();
            $endDate = now()->endOfMonth()->toDateString();
        }

        // Payrolls whose period overlaps the chosen range
        $query = Payroll::query()
            ->with(['staff.profile', 'staff.roles'])
            ->when($startDate, fn ($q) => $q->whereDate('end_date', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('start_date', '<=', $endDate));

        $payrolls = QueryBuilder::for($query)
            ->defaultSort('-id')
            ->allowedSorts(['id', 'hours_worked', 'start_date', 'end_date'])
            ->allowedFilters([$globalSearch])
            ->paginate()
            ->withQueryString()
            ->through(function (Payroll $payroll) {
                $name = $this->staffName($payroll);
                $roles = $payroll->staff?->roles->pluck('name')->implode(', ');

                return [
                    'id' => $payroll->id,
                    'staff_id' => $payroll->staff_id,
                    'staff_name' => $roles ? "{$name} ({$roles})" : $name,
                    'hours_worked' => $payroll->hours_worked,
                    'start_date' => $payroll->start_date?->format('Y-m-d'),
                    'end_date' => $payroll->end_date?->format('Y-m-d'),
                ];
            });

        return Inertia::render('Tenant/Payroll/Index', [
            'payrolls' => $payrolls,
            'users' => $this->userOptions(),
            'filterDates' => ['start_date' => $startDate ?? '', 'end_date' => $endDate ?? ''],
        ])->table(function (InertiaTable $table) {
            $table->perPageOptions(config('core.per_page_option') ?? [10, 15, 30, 50, 100]);
            $table->withGlobalSearch();
            $table->column(key: 'actions', label: 'Action');
            $table->column(key: 'staff_name', label: 'Staff name');
            $table->column(key: 'hours_worked', label: 'Hours Worked', sortable: true);
            $table->column(key: 'start_date', label: 'Start Date', sortable: true);
            $table->column(key: 'end_date', label: 'End Date', sortable: true);
        });
    }

    public function store(PayrollRequest $request): RedirectResponse
    {
        authorizePermission('payroll:payroll:create');

        $data = $request->safe()->except('recalculate');

        Payroll::create($data + $this->pay($data) + ['user_id' => auth()->id()]);

        return back();
    }

    public function update(PayrollRequest $request, $id): RedirectResponse
    {
        authorizePermission('payroll:payroll:edit');

        $payroll = Payroll::findOrFail($id);
        $data = $request->safe()->except('recalculate');
        $payroll->fill($data);

        // Saved pay is history: only recalculate when the inputs change or it is asked for
        if ($request->boolean('recalculate') || $payroll->isDirty(['staff_id', 'start_date', 'end_date', 'hours_worked'])) {
            $payroll->fill($this->pay($data));
        }
        $payroll->save();

        return back();
    }

    public function destroy($id): RedirectResponse
    {
        authorizePermission('payroll:payroll:delete');

        Payroll::findOrFail($id)->delete();

        return back();
    }

    public function print($id): Response
    {
        authorizePermission('payroll:payroll:view');

        $payroll = Payroll::with('staff.profile')->findOrFail($id);
        $start = $payroll->start_date?->format('Y-m-d');
        $end = $payroll->end_date?->format('Y-m-d');

        $rows = Payroll::breakdown($payroll->staff_id, (string) $start, (string) $end, (float) $payroll->hours_worked);
        $total = round((float) $payroll->netpay, 2);

        return Inertia::render('Tenant/Payroll/Print', [
            'payroll' => [
                'id' => $payroll->id,
                'start_date' => $payroll->start_date?->format('d-m-Y'),
                'end_date' => $payroll->end_date?->format('d-m-Y'),
                'staff_name' => $this->staffName($payroll),
                // Staff profiles have no address field
                'address' => null,
                'phone' => $payroll->staff?->profile?->primary_mobile ?: $payroll->staff?->profile?->primary_telephone,
                'rows' => $rows,
                // Difference between today's entries and the pay that was saved
                'adjustment' => round($total - Payroll::totals($rows)['netpay'], 2),
                'total' => $total,
                'printed_at' => Carbon::now()->format('d/m/Y g:i A'),
            ],
            'clinic' => $this->getClinicInfo(),
        ]);
    }

    private function pay(array $data): array
    {
        return Payroll::totals(Payroll::breakdown(
            (int) $data['staff_id'], $data['start_date'], $data['end_date'], (float) $data['hours_worked']
        ));
    }

    private function staffName(Payroll $payroll): ?string
    {
        $staff = $payroll->staff;

        return $staff?->profile?->full_name ?: ($staff?->name ?: ($staff?->username ?: $staff?->email));
    }

    private function filterDate(string $key): ?string
    {
        $value = request()->query($key);

        if (!is_string($value) || !Carbon::hasFormat($value, 'Y-m-d')) {
            return null;
        }

        // Reject impossible dates such as 2026-02-31, which Carbon would roll into March
        $date = Carbon::createFromFormat('Y-m-d', $value)->toDateString();

        return $date === $value ? $date : null;
    }
}
