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
        if (!Schema::hasTable('past_medicals')) {
        Schema::create('past_medicals', function (Blueprint $table) {
            $table->increments('id');

            $table->json('record')->nullable();

            $table->unsignedInteger('patient_id')->nullable()->index();
            $table->unsignedInteger('medical_history_id')->nullable()->index();

            $table->timestamps();
            $table->softDeletes();

            $table->text('note_past_medical')->nullable();

            $table->foreign('medical_history_id')
                ->references('id')
                ->on('medical_histories')
                ->onDelete('cascade');

            $table->foreign('patient_id')
                ->references('id')
                ->on('patients')
                ->onDelete('cascade');
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('past_medicals');
    }
};
