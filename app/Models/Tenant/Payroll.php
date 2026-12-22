<?php

namespace App\Models\Tenant;

use App\Models\UserTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payroll extends Model
{
    protected $table = 'payrolls';

    protected $fillable = ['user_id', 'staff_id', 'start_date', 'end_date', 'hours_worked', 'grosspay', 'netpay'];

    protected $casts = [
        'staff_id' => 'integer',
        'start_date' => 'date:Y-m-d',
        'end_date' => 'date:Y-m-d',
        'hours_worked' => 'float',
        'grosspay' => 'float',
        'netpay' => 'float',
    ];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(UserTenant::class, 'staff_id');
    }

    /** Pay rows for one staff member and period, from their salary and dated entries. */
    public static function breakdown(int $staffId, string $start, string $end, float $hours): array
    {
        $sum = fn (string $model) => round((float) $model::where('staff_id', $staffId)
            ->whereDate('date', '>=', $start)
            ->whereDate('date', '<=', $end)
            ->sum('amount'), 2);

        $salary = Salary::where('staff_id', $staffId)->orderByDesc('id')->first();

        return [
            'salary' => $salary ? round($salary->base + $hours * $salary->rate, 2) : 0.0,
            'overtime' => $sum(Overtime::class),
            'bonus' => $sum(Bonus::class),
            'commission' => $sum(Commission::class),
            'deduction' => $sum(Deduction::class),
        ];
    }

    /** Gross is before deductions, net is after. */
    public static function totals(array $rows): array
    {
        $gross = $rows['salary'] + $rows['overtime'] + $rows['bonus'] + $rows['commission'];

        return ['grosspay' => round($gross, 2), 'netpay' => round($gross - $rows['deduction'], 2)];
    }
}
