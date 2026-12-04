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
        if (!Schema::hasTable('deduction_types')) {
        Schema::create('deduction_types', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->string('type', 255)->nullable();
            $table->timestamps();
            $table->foreign('user_id', 'deduction_types_user_id_foreign')
                ->references('id')
                ->on('users')
                ->onUpdate('no action')
                ->onDelete('cascade');

            $table->index('user_id', 'deduction_types_user_id_index');
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deduction_types');
    }
};
