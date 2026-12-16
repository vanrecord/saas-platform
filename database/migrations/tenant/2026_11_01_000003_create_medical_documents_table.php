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
        if (!Schema::hasTable('medical_documents')) {
        Schema::create('medical_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('medical_history_id')->index();
            $table->string('document', 200);
            $table->string('description', 200)->nullable();
            $table->string('title', 200);
            $table->timestamps();
            $table->foreign('medical_history_id')
                ->references('id')
                ->on('medical_histories')
                ->onDelete('cascade');
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_documents');
    }
};
