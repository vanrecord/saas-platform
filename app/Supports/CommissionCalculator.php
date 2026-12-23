<?php

namespace App\Supports;

use App\Models\Tenant\Commission;
use App\Models\Tenant\Doctor;
use App\Models\Tenant\MedicalDetail;
use App\Models\Tenant\MedicalHistory;
use App\Models\Tenant\Payment;
use App\Models\Tenant\Salary;
use App\Models\Tenant\Service;

/** Commission earned by one staff member in a period, based on their commission rule. */
class CommissionCalculator
{
    public static function for(int $staffId, string $start, string $end): float
    {
        $rule = self::rule($staffId, $start, $end);
        if (!$rule) {
            return 0.0;
        }

        $doctorIds = Doctor::where('user_id', $staffId)->pluck('id');

        // Assistants on a service rule are paid for the scaling they assisted
        if ($doctorIds->isEmpty() && $rule->is_service) {
            return self::scaling($rule, $staffId, $start, $end);
        }

        // Money received in the period, per invoice
        $paid = Payment::whereDate('date', '>=', $start)
            ->whereDate('date', '<=', $end)
            ->get()
            ->groupBy('medical_history_id')
            ->map(fn ($payments) => (float) $payments->sum('amount'));

        $invoices = MedicalHistory::with(['medicalDetails', 'payments'])
            ->where('type', 'invoice')
            ->whereIn('id', $paid->keys())
            ->when(
                $doctorIds->isNotEmpty(),
                fn ($q) => $q->whereIn('doctor_id', $doctorIds),
                fn ($q) => $q->where('employee_id', $staffId)
            )
            ->get();

        $own = Salary::where('staff_id', $staffId)->orderByDesc('id')->first()?->service_doctor ?? [];
        $services = Service::whereIn('id', $invoices->flatMap->medicalDetails->pluck('service_id')->filter())
            ->get()->keyBy('id');

        $byService = $income = $costing = 0.0;

        foreach ($invoices as $invoice) {
            $total = $invoice->total;
            // "Paid" rule: only invoices that are fully paid
            if ($total <= 0 || ($rule->is_paid && $invoice->status !== MedicalHistory::PAID)) {
                continue;
            }

            $subtotal = $invoice->subtotal;
            $discountFactor = $subtotal > 0 ? $total / $subtotal : 0;
            // A fully paid percentage rule counts the whole invoice; all others count the part paid in this period
            $ratio = $rule->is_paid && !$rule->is_service ? 1 : min(1, $paid[$invoice->id] / $total);

            foreach ($invoice->medicalDetails as $line) {
                $net = self::lineAmount($line) * $discountFactor;
                $cost = (float) $line->cost_amount;

                if ($rule->is_service) {
                    $service = $services->get($line->service_id);
                    if (!$service) {
                        continue;
                    }
                    // The staff member's own rate overrides the service rate
                    $override = $own[(string) $service->id] ?? null;
                    $value = (float) ($override['commission'] ?? $service->commission);
                    $type = $override['commission_as'] ?? $service->commission_type ?: '%';
                    $earned = $type === '%' ? max(0, $net - $cost) * $value / 100 : $value;
                    $byService += $earned * $ratio;
                } else {
                    // "Only service" leaves out product sales, but every cost still counts
                    $isProduct = $line->item_type === 'product' || $services->get($line->service_id)?->type === 'product';
                    $income += $net * $ratio;
                    if ($rule->is_only_service && $isProduct) {
                        $income -= self::lineAmount($line) * $ratio;
                    }
                    $costing += $cost * $ratio;
                }
            }
        }

        if ($rule->is_service) {
            return $byService;
        }

        return ($income - $costing) * $rule->amount_percent / 100 + $rule->amount;
    }

    /** The latest rule dated in the period, else an earlier one marked to carry forward. */
    private static function rule(int $staffId, string $start, string $end): ?Commission
    {
        $rule = Commission::where('staff_id', $staffId)
            ->whereDate('date', '<=', $end)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->first();

        if (!$rule || ($rule->date->toDateString() < $start && !$rule->is_next)) {
            return null;
        }

        return $rule;
    }

    private static function scaling(Commission $rule, int $staffId, string $start, string $end): float
    {
        $ids = Service::whereRaw('lower(name) like ?', ['%scal%'])->pluck('id');

        $lines = MedicalDetail::whereIn('service_id', $ids)
            ->whereHas('medicalHistory', fn ($q) => $q
                ->where('type', 'invoice')
                ->where('employee_id', $staffId)
                ->whereDate('date', '>=', $start)
                ->whereDate('date', '<=', $end))
            ->get();

        // A rate on the rule wins over the rate on the service
        if ($rule->amount || $rule->amount_percent) {
            $total = $lines->sum(fn ($line) => self::lineAmount($line));

            return $rule->amount * $lines->count() + $total * $rule->amount_percent / 100;
        }

        $services = Service::whereIn('id', $ids)->get()->keyBy('id');

        return (float) $lines->sum(function ($line) use ($services) {
            $service = $services->get($line->service_id);

            return ($service->commission_type ?: '%') === '%'
                ? $service->price * $service->commission / 100
                : (float) $service->commission;
        });
    }

    /** Line total after its own discount. */
    private static function lineAmount(MedicalDetail $line): float
    {
        if ($line->amount !== null) {
            return (float) $line->amount;
        }

        $gross = $line->quantity * $line->unit_price;
        $discount = ($line->discount_as ?: '%') === '%' ? $gross * $line->discount / 100 : $line->discount;

        return max(0, $gross - $discount);
    }
}
