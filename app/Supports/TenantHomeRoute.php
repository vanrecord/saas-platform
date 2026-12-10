<?php

declare(strict_types=1);

namespace App\Supports;

use App\Models\UserTenant;
use Illuminate\Support\Facades\Route;

class TenantHomeRoute
{
    /**
     * Tenant destinations in the same order as the sidebar navigation.
     *
     * Each entry lists every permission key that grants access to the route.
     * The first destination the user can access becomes their landing page.
     *
     * @var array<int, array{route: string, permissions: array<int, string>}>
     */
    private const DESTINATIONS = [
        [
            'route' => 'tenant.dashboard',
            'permissions' => ['setting:dashboard:view'],
        ],
        [
            'route' => 'tenant.visits.index',
            'permissions' => ['visit:view'],
        ],
        [
            'route' => 'tenant.visit.create',
            'permissions' => ['appointment:create'],
        ],
        [
            'route' => 'patients.index',
            'permissions' => ['patient:view'],
        ],
        [
            'route' => 'quotes.index',
            'permissions' => ['quote:quote:view'],
        ],
        [
            'route' => 'invoices.index',
            'permissions' => ['accounting:invoice:view'],
        ],
        [
            'route' => 'tenant.payments.index',
            'permissions' => ['accounting:payment:view'],
        ],
        [
            'route' => 'cash-deposits.index',
            'permissions' => ['accounting:cashDeposit:view'],
        ],
        [
            'route' => 'prescriptions.index',
            'permissions' => ['prescription:view'],
        ],
        [
            'route' => 'dental-conditions.index',
            'permissions' => ['setting:disease:view'],
        ],
        [
            'route' => 'services.index',
            'permissions' => ['hospital:service:view'],
        ],
        [
            'route' => 'service-categories.index',
            'permissions' => ['hospital:category-service:view'],
        ],
        [
            'route' => 'product-categories.index',
            'permissions' => ['inventory:category-product:view'],
        ],
        [
            'route' => 'suppliers.index',
            'permissions' => ['supplier:view'],
        ],
        [
            'route' => 'products.index',
            'permissions' => ['inventory:product:view'],
        ],
        [
            'route' => 'targets.clinic.index',
            'permissions' => ['hospital:target:view'],
        ],
        [
            'route' => 'targets.doctor.index',
            'permissions' => ['hospital:doctor-target:view'],
        ],
        [
            'route' => 'doctors.index',
            'permissions' => ['hospital:doctor:view'],
        ],
        [
            'route' => 'users.index',
            'permissions' => ['user:view'],
        ],
        [
            'route' => 'roles.index',
            'permissions' => ['role:view'],
        ],
        [
            'route' => 'settings.general.index',
            'permissions' => ['setting:general:view'],
        ],
        [
            'route' => 'settings.invoice-prefixes.index',
            'permissions' => ['accounting:prefix:view'],
        ],
        [
            'route' => 'medicines.index',
            'permissions' => ['medicine:medicine:view'],
        ],
        [
            'route' => 'settings.payment-methods.index',
            'permissions' => ['setting:payment-method:view'],
        ],
    ];

    /**
     * Resolve the first tenant route the given user is allowed to visit.
     */
    public static function resolve(?UserTenant $user): string
    {
        if (! $user) {
            return 'tenant.dashboard';
        }

        foreach (self::DESTINATIONS as $destination) {
            if (! Route::has($destination['route'])) {
                continue;
            }

            foreach ($destination['permissions'] as $permission) {
                if ($user->can($permission)) {
                    return $destination['route'];
                }
            }
        }

        return 'tenant.dashboard';
    }

    /**
     * Determine whether the user may view the tenant dashboard.
     */
    public static function canAccessDashboard(?UserTenant $user): bool
    {
        return (bool) $user?->can('setting:dashboard:view');
    }
}
