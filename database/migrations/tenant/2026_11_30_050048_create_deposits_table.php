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
        if (!Schema::hasTable('deposits')) {
        Schema::create('deposits', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('income_category_id');
            $table->integer('payment_method_id');

            // Payment details
            $table->double('amount')->nullable();
            $table->text('note')->nullable();
            $table->string('reference', 255)->nullable();
            $table->integer('paid_by')->nullable();

            $table->date('date')->nullable();
            $table->timestamps();
            $table->foreign(
                'income_category_id',
                'deposits_income_category_id_foreign'
            )
                ->references('id')
                ->on('income_categories')
                ->onUpdate('no action')
                ->onDelete('cascade');

            $table->foreign(
                'payment_method_id',
                'deposits_payment_method_id_foreign'
            )
                ->references('id')
                ->on('payment_methods')
                ->onUpdate('no action')
                ->onDelete('cascade');

            $table->foreign('user_id', 'deposits_user_id_foreign')
                ->references('id')
                ->on('users')
                ->onUpdate('no action')
                ->onDelete('cascade');

            $table->index(
                'income_category_id',
                'deposits_income_category_id_index'
            );

            $table->index(
                'payment_method_id',
                'deposits_payment_method_id_index'
            );

            $table->index(
                'user_id',
                'deposits_user_id_index'
            );
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deposits');
    }
};
