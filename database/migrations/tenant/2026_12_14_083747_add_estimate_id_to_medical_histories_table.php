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
        if (!Schema::hasColumn('medical_histories','estimate_id')) {
            Schema::table('medical_histories', function (Blueprint $table) {
                $table->unsignedBigInteger('estimate_id')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('medical_histories','estimate_id')) {
            Schema::table('medical_histories', function (Blueprint $table) {
                $table->dropColumn(['estimate_id']);
            });
        }
    }
};
