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
        if (!Schema::hasTable('expenses')) {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('expense_category_id');
            $table->integer('payment_method_id');

            $table->double('amount')->nullable();
            $table->text('note')->nullable();
            $table->string('reference', 255)->nullable();
            $table->integer('paid_by')->nullable();
            $table->date('date')->nullable();

            $table->timestamps();

            $table->boolean('type')->default(false);
            $table->integer('term')->nullable();

            // Foreign keys
            $table->foreign('user_id', 'expenses_user_id_foreign')
                ->references('id')
                ->on('users')
                ->onDelete('cascade')
                ->onUpdate('no action');

            $table->foreign('expense_category_id', 'expenses_expense_category_id_foreign')
                ->references('id')
                ->on('expense_categories')
                ->onDelete('cascade')
                ->onUpdate('no action');

            $table->foreign('payment_method_id', 'expenses_payment_method_id_foreign')
                ->references('id')
                ->on('payment_methods')
                ->onDelete('cascade')
                ->onUpdate('no action');

            // Indexes
            $table->index('user_id', 'expenses_user_id_index');
            $table->index('expense_category_id', 'expenses_expense_category_id_index');
            $table->index('payment_method_id', 'expenses_payment_method_id_index');
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
