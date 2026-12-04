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
        if (!Schema::hasColumn('medical_histories', 'visit_type')) {
        Schema::table('medical_histories', function (Blueprint $table) {
            $table->string('visit_type')->nullable();
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('medical_histories', 'visit_type')) {
        Schema::table('medical_histories', function (Blueprint $table) {
            $table->dropColumn(['visit_type']);
        });
        }
    }
};
