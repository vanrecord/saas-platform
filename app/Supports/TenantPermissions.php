<?php

declare(strict_types=1);

namespace App\Supports;

class TenantPermissions
{
    /**
     * The permission groups shown when creating or editing a tenant role.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function groups(): array
    {
        return config('tenant.permission.groups', []);
    }

    /**
     * Every permission name that can be assigned to a tenant role,
     * including the legacy aliases still referenced by the application.
     *
     * @return array<int, string>
     */
    public static function names(): array
    {
        $names = [];

        foreach (static::groups() as $group) {
            foreach ($group['permissions'] ?? [] as $permission) {
                $names[] = $permission['key'];
            }

            foreach ($group['menus'] ?? [] as $menu) {
                foreach ($menu['permissions'] ?? [] as $permission) {
                    $names[] = $permission['key'];
                }
            }
        }

        foreach (config('tenant.permission.aliases', []) as $alias) {
            $names[] = $alias;
        }

        return array_values(array_unique($names));
    }

    /**
     * Check whether the given name is a known tenant permission.
     */
    public static function exists(string $name): bool
    {
        return in_array($name, static::names(), true);
    }

    /**
     * The guard used to register tenant permissions.
     */
    public static function guard(): string
    {
        return config('tenant.permission.guard', 'tenant');
    }
}
