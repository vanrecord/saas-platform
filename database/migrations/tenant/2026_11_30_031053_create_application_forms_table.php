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
        if (!Schema::hasTable('application_forms')) {
        Schema::create('application_forms', function (Blueprint $table) {
            $table->id();
            $table->string('form_type', 100);
            $table->integer('patient_id')->nullable();
            $table->text('json_data')->nullable();
            $table->softDeletes();
            $table->timestamps();
            $table->integer('medical_history_id')->nullable();
            $table->foreign('medical_history_id', 'application_forms_medical_history_id_foreign')
                ->references('id')
                ->on('medical_histories')
                ->onUpdate('no action')
                ->onDelete('cascade');
            $table->foreign('patient_id', 'application_forms_patient_id_foreign')
                ->references('id')
                ->on('patients')
                ->onUpdate('no action')
                ->onDelete('cascade');
            $table->index(
                'medical_history_id',
                'application_forms_medical_history_id_index'
            );

            $table->index(
                'patient_id',
                'application_forms_patient_id_index'
            );
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_forms');
    }
};
