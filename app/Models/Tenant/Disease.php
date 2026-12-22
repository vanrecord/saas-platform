<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Disease extends Model
{
    use SoftDeletes;

    protected $table = 'diseases';

    protected $fillable = [
        'name_en',
        'name_kh',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
