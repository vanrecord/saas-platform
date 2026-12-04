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
        if (!Schema::hasTable('commissions')) {
        Schema::create('commissions', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('staff_id');
            $table->double('amount')->default(0);
            $table->double('amount_percent')->default(0);
            $table->text('description')->nullable();
            $table->boolean('is_paid')->default(false);
            $table->boolean('is_service')->default(false);
            $table->boolean('is_next')->default(false);
            $table->boolean('is_only_service')->default(false);
            $table->date('date')->nullable();
            $table->timestamps();
            $table->foreign('staff_id', 'commissions_staff_id_foreign')
                ->references('id')
                ->on('users')
                ->onUpdate('no action')
                ->onDelete('cascade');
            $table->foreign('user_id', 'commissions_user_id_foreign')
                ->references('id')
                ->on('users')
                ->onUpdate('no action')
                ->onDelete('cascade');
            $table->index('staff_id', 'commissions_staff_id_index');
            $table->index('user_id', 'commissions_user_id_index');
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commissions');
    }
};
