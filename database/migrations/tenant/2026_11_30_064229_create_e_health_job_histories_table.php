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
        if (!Schema::hasTable('e_health_job_histories')) {
        Schema::create('e_health_job_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_id')->nullable();
            $table->unsignedBigInteger('medical_history_id')->nullable();

            $table->unsignedBigInteger('jobable_id')->nullable();
            $table->string('jobable_type', 50)->nullable();
            $table->smallInteger('status')->nullable();
            $table->string('description', 255)->nullable();
            $table->jsonb('jobable_info')->nullable();
            $table->unsignedInteger('patient_id')->nullable();
            $table->string('type', 50)->nullable();

            $table->timestamps();
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('e_health_job_histories');
    }
};
