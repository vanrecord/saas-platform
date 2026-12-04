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
        if (!Schema::hasTable('expense_categories')) {
        Schema::create('expense_categories', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->string('name', 255)->nullable();
            $table->text('description')->nullable();

            // Timestamps
            $table->timestamps();

            // Foreign key
            $table->foreign('user_id', 'expense_categories_user_id_foreign')
                ->references('id')
                ->on('users')
                ->onUpdate('no action')
                ->onDelete('cascade');

            // Index
            $table->index(
                'user_id',
                'expense_categories_user_id_index'
            );
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expense_categories');
    }
};
