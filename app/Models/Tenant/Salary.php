<?php

namespace App\Models\Tenant;

use App\Models\UserTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Salary extends Model
{
    protected $table = 'salaries';

    protected $fillable = [
        'user_id',
        'staff_id',
        'base',
        'rate',
        'approved_by',
        'service_doctor',
    ];

    protected $casts = [
        'staff_id' => 'integer',
        'approved_by' => 'integer',
        'base' => 'float',
        'rate' => 'float',
        'service_doctor' => 'array',
    ];

    /**
     * Stored as {"<service_id>": {service_id, commission, commission_as: "%"|"$"}}.
     * Returns the rows the form works with: [{service_id, amount, type}].
     */
    public function serviceRows(): array
    {
        return collect($this->service_doctor ?? [])
            ->map(fn ($row) => [
                'service_id' => isset($row['service_id']) ? (int) $row['service_id'] : null,
                'amount' => $row['commission'] ?? $row['amount'] ?? '',
                'type' => ($row['commission_as'] ?? null) === '$' || ($row['type'] ?? null) === 'fixed' ? 'fixed' : 'percent',
            ])
            ->values()
            ->all();
    }

    /** Converts form rows back to the stored format. */
    public static function toStoredServices(array $rows): array
    {
        return collect($rows)
            ->mapWithKeys(fn ($row) => [(string) $row['service_id'] => [
                'service_id' => (string) $row['service_id'],
                'commission' => (string) $row['amount'],
                'commission_as' => $row['type'] === 'fixed' ? '$' : '%',
            ]])
            ->all();
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(UserTenant::class, 'staff_id');
    }
}
