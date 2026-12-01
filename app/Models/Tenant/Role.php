<?php

namespace App\Models\Tenant;

use App\Models\UserTenant;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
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
            'user_has_roles',
            'role_id',
            'user_id'
        );
    }

    /**
     * Checks if this is a system/protected role that should not be deleted.
     */
    public function isProtected(): bool
    {
        return in_array(strtolower($this->name), ['owner', 'super-admin', 'super admin', 'admin']);
    }
}
