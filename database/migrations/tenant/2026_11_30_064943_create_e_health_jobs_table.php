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
        if (!Schema::hasTable('e_health_jobs')) {
        Schema::create('e_health_jobs', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('client_id');
            $table->bigInteger('medical_history_id')->nullable();
            $table->bigInteger('jobable_id');
            $table->string('jobable_type', 50);
            $table->smallInteger('status');
            $table->string('description', 255)->nullable();
            $table->jsonb('jobable_info')->nullable();
            $table->integer('patient_id')->nullable();
            $table->string('type', 50)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('e_health_jobs');
    }
};
