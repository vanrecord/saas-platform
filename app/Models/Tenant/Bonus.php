<?php

namespace App\Models\Tenant;

use App\Models\UserTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bonus extends Model
{
    protected $table = 'bonuses';

    protected $fillable = ['user_id', 'staff_id', 'date', 'amount', 'description'];

    protected $casts = [
        'staff_id' => 'integer',
        'amount' => 'float',
        'date' => 'date:Y-m-d',
    ];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(UserTenant::class, 'staff_id');
    }
}
