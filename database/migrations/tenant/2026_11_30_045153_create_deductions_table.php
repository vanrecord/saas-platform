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
        if (!Schema::hasTable('deductions')) {
        Schema::create('deductions', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->double('amount')->nullable();
            $table->integer('deduction_type_id');
            $table->text('description')->nullable();
            $table->integer('staff_id');

            $table->date('date')->nullable();

            $table->timestamps();

            $table->foreign(
                'deduction_type_id',
                'deductions_deduction_type_id_foreign'
            )
                ->references('id')
                ->on('deduction_types')
                ->onUpdate('no action')
                ->onDelete('cascade');

            $table->foreign('staff_id', 'deductions_staff_id_foreign')
                ->references('id')
                ->on('users')
                ->onUpdate('no action')
                ->onDelete('cascade');

            $table->foreign('user_id', 'deductions_user_id_foreign')
                ->references('id')
                ->on('users')
                ->onUpdate('no action')
                ->onDelete('cascade');

            $table->index(
                'deduction_type_id',
                'deductions_deduction_type_id_index'
            );

            $table->index(
                'staff_id',
                'deductions_staff_id_index'
            );

            $table->index(
                'user_id',
                'deductions_user_id_index'
            );
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deductions');
    }
};
