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
        if (!Schema::hasTable('income_categories')) {
        Schema::create('income_categories', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->string('name', 255)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->foreign('user_id', 'income_categories_user_id_foreign')
                ->references('id')
                ->on('users')
                ->onUpdate('no action')
                ->onDelete('cascade');

            $table->index(
                'user_id',
                'income_categories_user_id_index'
            );
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('income_categories');
    }
};
