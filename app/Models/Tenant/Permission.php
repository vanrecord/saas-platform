<?php

namespace App\Models\Tenant;

use App\Models\UserTenant;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    protected $guard_name = 'tenant';

    protected $fillable = [
        'name',
        'guard_name',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            UserTenant::class,
            'user_has_permissions',
            'permission_id',
            'user_id'
        );
    }
}
