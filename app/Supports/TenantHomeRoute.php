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
            'permissions' => ['dashboard:view'],
        ],
        [
            'route' => 'tenant.visit.create',
            'permissions' => ['register:view'],
        ],
        [
            'route' => 'patients.index',
            'permissions' => ['patient:view'],
        ],
        [
            'route' => 'quotes.index',
            'permissions' => ['quotes:quotes:view', 'quote:view'],
        ],
        [
            'route' => 'invoices.index',
            'permissions' => ['invoice:view'],
        ],
        [
            'route' => 'tenant.payments.index',
            'permissions' => ['payment:view'],
        ],
        [
            'route' => 'cash-deposits.index',
            'permissions' => ['accounting:cashDeposit:view', 'cash-deposit:view'],
        ],
        [
            'route' => 'prescriptions.index',
            'permissions' => ['prescription:view', 'prescriptions:prescriptions:view'],
        ],
        [
            'route' => 'dental-conditions.index',
            'permissions' => ['dental-condition:view'],
        ],
        [
            'route' => 'services.index',
            'permissions' => ['service:view'],
        ],
        [
            'route' => 'service-categories.index',
            'permissions' => ['service-category:view'],
        ],
        [
            'route' => 'product-categories.index',
            'permissions' => ['product-category:view'],
        ],
        [
            'route' => 'suppliers.index',
            'permissions' => ['supplier:view'],
        ],
        [
            'route' => 'products.index',
            'permissions' => ['product:view'],
        ],
        [
            'route' => 'targets.clinic.index',
            'permissions' => ['target-clinic:view', 'target:clinic:view', 'targets.clinic.index', 'target-clinic'],
        ],
        [
            'route' => 'targets.doctor.index',
            'permissions' => ['target-doctor:view', 'target:doctor:view', 'targets.doctor.index', 'target-doctor'],
        ],
        [
            'route' => 'doctors.index',
            'permissions' => ['doctor:view'],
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
            'permissions' => ['settings:general:view'],
        ],
        [
            'route' => 'settings.invoice-prefixes.index',
            'permissions' => ['invoice-prefix:view'],
        ],
        [
            'route' => 'medicines.index',
            'permissions' => ['medicine:view', 'medicines:medicines:view'],
        ],
        [
            'route' => 'settings.payment-methods.index',
            'permissions' => ['payment-method:view'],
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
        return (bool) $user?->can('dashboard:view');
    }
}
