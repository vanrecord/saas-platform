<?php

namespace App\Models\Tenant;

use App\Models\UserTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Overtime extends Model
{
    protected $table = 'overtimes';

    protected $fillable = ['user_id', 'staff_id', 'date', 'working', 'rate', 'amount'];

    protected $casts = [
        'staff_id' => 'integer',
        'working' => 'integer',
        'rate' => 'float',
        'amount' => 'float',
        'date' => 'date:Y-m-d',
    ];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(UserTenant::class, 'staff_id');
    }
}
