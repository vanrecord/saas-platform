<?php

namespace App\Http\Controllers\Tenant;

use App\Exports\PayrollReportExport;
use App\Http\Controllers\Controller;
use App\Models\Tenant\Payroll;
use App\Supports\Trait\BuildsUserOptions;
use App\Supports\Trait\ClinicInfoTrait;
use Carbon\Carbon;
use Inertia\Inertia;
use Inertia\Response;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PayrollReportController extends Controller
{
    use BuildsUserOptions, ClinicInfoTrait;

    public function index(): Response
    {
        authorizePermission('payroll:payroll:view');

        return Inertia::render('Tenant/PayrollReport/Index', $this->report() + [
            'users' => $this->userOptions(),
        ]);
    }

    public function print(): Response
    {
        authorizePermission('payroll:payroll:view');

        return Inertia::render('Tenant/PayrollReport/Print', $this->report() + [
            'clinic' => $this->getClinicInfo(),
        ]);
    }

    public function export(): BinaryFileResponse
    {
        authorizePermission('payroll:payroll:view');

        return Excel::download(
            new PayrollReportExport($this->report()),
            'Report' . now()->format('Y-m-d_H_i_s') . '.xls',
            ExcelFormat::XLS
        );
    }

    /** Rows and totals for the chosen staff member and date range (current month by default). */
    private function report(): array
    {
        $start = $this->filterDate('start_date');
        $end = $this->filterDate('end_date');
        if (!$start && !$end) {
            $start = now()->startOfMonth()->toDateString();
            $end = now()->endOfMonth()->toDateString();
        }
        $staffId = (int) request()->query('staff_id') ?: null;

        // Payrolls whose period overlaps the range, the same rule as the Payroll list
        $rows = Payroll::query()
            ->with('staff.profile')
            ->when($start, fn ($q) => $q->whereDate('end_date', '>=', $start))
            ->when($end, fn ($q) => $q->whereDate('start_date', '<=', $end))
            ->when($staffId, fn ($q) => $q->where('staff_id', $staffId))
            ->orderBy('id')
            ->get()
            ->map(function (Payroll $payroll) {
                $pay = Payroll::breakdown(
                    $payroll->staff_id,
                    $payroll->start_date->format('Y-m-d'),
                    $payroll->end_date->format('Y-m-d'),
                    (float) $payroll->hours_worked
                );
                $staff = $payroll->staff;

                return [
                    'id' => $payroll->id,
                    'name' => $staff?->profile?->full_name ?: ($staff?->name ?: ($staff?->username ?: '-')),
                    'salary' => $pay['salary'],
                    'bonus' => $pay['bonus'],
                    'overtime' => $pay['overtime'],
                    'deduction' => $pay['deduction'],
                    'commission' => $pay['commission'],
                    'patient' => '',
                    'total' => Payroll::totals($pay)['netpay'],
                ];
            })
            ->values();

        return [
            'rows' => $rows->all(),
            'total' => round($rows->sum('total'), 2),
            'totalCommission' => round($rows->sum('commission'), 2),
            'filters' => ['staff_id' => $staffId, 'start_date' => $start, 'end_date' => $end],
            'period' => trim(
                ($start ? 'From ' . Carbon::parse($start)->format('d/m/Y') . ' ' : '')
                . ($end ? 'To ' . Carbon::parse($end)->format('d/m/Y') : '')
            ),
        ];
    }

    private function filterDate(string $key): ?string
    {
        $value = request()->query($key);
        if (!is_string($value) || !Carbon::hasFormat($value, 'Y-m-d')) {
            return null;
        }
        // Reject impossible dates such as 2026-02-31
        return Carbon::createFromFormat('Y-m-d', $value)->toDateString() === $value ? $value : null;
    }
}
