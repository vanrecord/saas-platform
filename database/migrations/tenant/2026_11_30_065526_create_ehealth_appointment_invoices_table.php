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
        if (!Schema::hasTable('ehealth_appointment_invoices')) {
        Schema::create('ehealth_appointment_invoices', function (Blueprint $table) {
            $table->id();
            $table->integer('medical_history_id')->nullable();
            $table->integer('booking_appointment_id')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ehealth_appointment_invoices');
    }
};
