<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('profiles', 'is_publish')) {
                $table->boolean('is_publish')->default(false);
            }

            if (!Schema::hasColumn('profiles', 'ehealth_is_doctor_appointment')) {
                $table->boolean('ehealth_is_doctor_appointment')->default(false);
            }

            if (!Schema::hasColumn('profiles', 'ehealth_consult_type')) {
                $table->json('ehealth_consult_type')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $columns = [
                'is_publish',
                'ehealth_is_doctor_appointment',
                'ehealth_consult_type',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('profiles', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
