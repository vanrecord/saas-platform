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
        if (!Schema::hasTable('bonuses')) {
        Schema::create('bonuses', function (Blueprint $table) {
            $table->id();
             $table->integer('user_id');
            $table->double('amount')->nullable();
            $table->text('description')->nullable();
            $table->integer('staff_id');
            $table->date('date')->nullable();
            $table->timestamps();
            $table->foreign('staff_id', 'bonuses_staff_id_foreign')
                ->references('id')
                ->on('users')
                ->onUpdate('no action')
                ->onDelete('cascade');
            $table->foreign('user_id', 'bonuses_user_id_foreign')
                ->references('id')
                ->on('users')
                ->onUpdate('no action')
                ->onDelete('cascade');
            $table->index('staff_id', 'bonuses_staff_id_index');
            $table->index('user_id', 'bonuses_user_id_index');
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bonuses');
    }
};
