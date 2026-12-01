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
        Schema::table('treatment_teeths', function (Blueprint $table) {
            $table->string('tooth_type')->nullable();
            $table->string('tooth_status')->nullable();
            $table->unsignedBigInteger('medical_history_id')->nullable();
            $table->foreign('medical_history_id')
                ->references('id')
                ->on('medical_histories')
                ->onDelete('cascade')
                ->onUpdate('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('treatment_teeths', function (Blueprint $table) {
            $table->dropColumn(['tooth_type','tooth_status','medical_history_id']);
        });
    }
};
