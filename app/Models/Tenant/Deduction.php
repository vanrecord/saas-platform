<?php

namespace App\Models\Tenant;

use App\Models\UserTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Deduction extends Model
{
    protected $table = 'deductions';

    protected $fillable = ['user_id', 'staff_id', 'deduction_type_id', 'date', 'amount', 'description'];

    protected $casts = [
        'staff_id' => 'integer',
        'deduction_type_id' => 'integer',
        'amount' => 'float',
        'date' => 'date:Y-m-d',
    ];

    public function deductionType(): BelongsTo
    {
        return $this->belongsTo(DeductionType::class, 'deduction_type_id');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(UserTenant::class, 'staff_id');
    }
}
