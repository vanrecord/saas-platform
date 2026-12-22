<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;

class DeductionType extends Model
{
    protected $table = 'deduction_types';

    protected $fillable = ['user_id', 'type'];
}
