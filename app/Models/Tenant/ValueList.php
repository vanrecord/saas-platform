<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;

class ValueList extends Model
{
    public const TYPE = 'value_list';

    protected $table = 'lists';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'description',
        'listable_type',
    ];
}
