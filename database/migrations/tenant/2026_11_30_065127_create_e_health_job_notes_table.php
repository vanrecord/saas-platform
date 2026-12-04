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
        if (!Schema::hasTable('e_health_job_notes')) {
        Schema::create('e_health_job_notes', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('ehealth_job_id');
            $table->string('description')->nullable();
            $table->timestamps();
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('e_health_job_notes');
    }
};
