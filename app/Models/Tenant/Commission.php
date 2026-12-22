<?php

namespace App\Models\Tenant;

use App\Models\UserTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Commission extends Model
{
    protected $table = 'commissions';

    protected $fillable = ['user_id', 'staff_id', 'date', 'amount', 'amount_percent', 'description', 'is_paid', 'is_only_service', 'is_service', 'is_next'];

    protected $casts = [
        'staff_id' => 'integer',
        'amount' => 'float',
        'amount_percent' => 'float',
        'is_paid' => 'boolean',
        'is_only_service' => 'boolean',
        'is_service' => 'boolean',
        'is_next' => 'boolean',
        'date' => 'date:Y-m-d',
    ];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(UserTenant::class, 'staff_id');
    }
}
