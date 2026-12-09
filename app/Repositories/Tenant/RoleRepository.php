<?php

namespace App\Repositories\Tenant;

use App\Models\Tenant\Permission;
use App\Models\Tenant\Role;
use App\Repositories\Base\BaseRepository;
use App\Repositories\RoleRepositoryInterface;
use App\Supports\TenantPermissions;
use Illuminate\Contracts\Container\Container;
use Illuminate\Support\Facades\DB;
use ProtoneMedia\LaravelQueryBuilderInertiaJs\InertiaTable;
use Spatie\Permission\PermissionRegistrar;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class RoleRepository extends BaseRepository implements RoleRepositoryInterface
{
    public function __construct(Container $container)
    {
        $this->setContainer($container)
             ->setModel(Role::class)
             ->setRepositoryId('tenant.role.repository');
    }

    public function getDataTable()
    {
        $globalSearch = AllowedFilter::callback('global', function ($query, $value) {
            if (is_array($value)) {
                $value = implode(',', $value);
            }
            $term = strtolower(trim((string) $value));
            $query->where(function ($query) use ($term, $value) {
                $query->where(DB::raw('LOWER(name)'), 'LIKE', "%{$term}%");
                if (is_numeric($value)) {
                    $query->orWhere('id', (int) $value);
                }
            });
        });

        $roles = QueryBuilder::for(Role::query())
            ->defaultSort('id')
            ->allowedFields(['id', 'name', 'guard_name', 'created_at', 'updated_at'])
            ->allowedSorts(['id', 'name', 'created_at', 'updated_at'])
            ->allowedFilters([
                'name',
                $globalSearch,
            ])
            ->paginate()
            ->withQueryString();

        return $roles;
    }

    public function columnsDataTable(InertiaTable $table)
    {
        $table->perPageOptions(config('core.per_page_option') ?? [10, 15, 30, 50, 100]);
        $table->withGlobalSearch();

        // Exact column order: ID, Role Name, Actions
        $table->column(key: 'id', label: 'ID', sortable: true);
        $table->column(key: 'name', label: 'Role Name', sortable: true, searchable: true);
        $table->column(key: 'actions', label: 'Actions');
    }

    public function findWithPermissions(int $id): ?Role
    {
        return Role::with('permissions')
            ->where(function ($query) {
                $query->where('guard_name', 'tenant')->orWhereNull('guard_name');
            })
            ->where('id', $id)
            ->first();
    }

    public function createRole(array $data): Role
    {
        return DB::transaction(function () use ($data) {
            $role = Role::create([
                'name' => $data['name'],
                'guard_name' => 'tenant',
            ]);

            $permissionNames = $data['permissions'] ?? [];

            $this->registerPermissions($permissionNames);
            $role->syncPermissions($permissionNames);

            app(PermissionRegistrar::class)->forgetCachedPermissions();

            return $role;
        });
    }

    public function updateRole(int $id, array $data): ?Role
    {
        return DB::transaction(function () use ($id, $data) {
            $role = $this->findWithPermissions($id);
            if (!$role) {
                return null;
            }

            $role->update([
                'name' => $data['name'],
            ]);

            $permissions = $data['permissions'] ?? [];

            $this->registerPermissions($permissions);
            $role->syncPermissions($permissions);

            app(PermissionRegistrar::class)->forgetCachedPermissions();

            return $role;
        });
    }

    public function deleteRole(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $role = $this->findWithPermissions($id);
            if (!$role || $role->isProtected()) {
                return false;
            }

            $role->syncPermissions([]);
            $deleted = (bool) $role->delete();

            app(PermissionRegistrar::class)->forgetCachedPermissions();

            return $deleted;
        });
    }

    protected function registerPermissions(array $permissionNames): void
    {
        $guard = TenantPermissions::guard();

        foreach (array_unique($permissionNames) as $permissionName) {
            // Match on the name only: the tenant permissions table has a unique
            // constraint on `name`, and legacy rows may still have a null guard.
            Permission::updateOrCreate(
                ['name' => $permissionName],
                ['guard_name' => $guard]
            );
        }
    }

    public function getAvailablePermissions(): array
    {
        return TenantPermissions::groups();
    }
}
