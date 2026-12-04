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
        if (!Schema::hasTable('booking_appointments')) {
        Schema::create('booking_appointments', function (Blueprint $table) {
            $table->id();
             $table->integer('medical_history_id')->nullable();
            $table->integer('ehealth_appointment_id')->nullable();
            $table->string('ehealth_code', 255)->nullable();
            $table->string('patient_name', 255)->nullable();
            $table->string('phone_number', 255)->nullable();
            $table->string('email', 255)->nullable();
            $table->decimal('deposit_balance', 12, 2)->nullable();
            $table->string('deposit_currency', 20)->nullable();

            $table->string('status', 255)->nullable();
            $table->string('specialist', 255)->nullable();
            $table->integer('doctor_code')->nullable();
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->string('type', 255)->nullable();
            $table->integer('package_id')->nullable();
            $table->string('package_name', 255)->nullable();
            $table->json('medical_data')->nullable();
            $table->json('data')->nullable();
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
        Schema::dropIfExists('booking_appointments');
    }
};
