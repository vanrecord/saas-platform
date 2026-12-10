<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Backfill the tenant guard on legacy role and permission rows.
     *
     * The guard_name columns were added as nullable, so older tenant
     * installations ended up with every role/permission having a null guard.
     * Spatie's role lookup and guard check require a concrete guard name.
     */
    public function up(): void
    {
        if (Schema::hasTable('roles') && Schema::hasColumn('roles', 'guard_name')) {
            DB::table('roles')
                ->whereNull('guard_name')
                ->update(['guard_name' => 'tenant']);
        }

        if (Schema::hasTable('permissions') && Schema::hasColumn('permissions', 'guard_name')) {
            DB::table('permissions')
                ->whereNull('guard_name')
                ->update(['guard_name' => 'tenant']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // The backfilled guard values are required by Spatie, so keep them.
    }
};
