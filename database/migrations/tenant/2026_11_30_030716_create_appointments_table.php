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
        if (!Schema::hasTable('appointments')) {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->text('description')->nullable();

            $table->dateTime('start');
            $table->dateTime('end')->nullable();

            $table->integer('status');

            $table->foreignId('doctor_id')
                ->constrained('doctors')
                ->restrictOnDelete()
                ->restrictOnUpdate();

            $table->foreignId('patient_id')
                ->constrained('patients')
                ->restrictOnDelete()
                ->restrictOnUpdate();

            $table->timestamps();

            $table->foreignId('medical_history_id')
                ->nullable()
                ->constrained('medical_histories')
                ->cascadeOnDelete()
                ->restrictOnUpdate();

            // Indexes
            $table->index('doctor_id', 'appointments_doctor_id_index');
            $table->index('patient_id', 'appointments_patient_id_index');
            $table->index('medical_history_id', 'appointments_medical_history_id_index');
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
