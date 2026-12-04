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
        if (!Schema::hasTable('transactions')) {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('type')->nullable();
            $table->boolean('is_debitor')->default(false);
            $table->integer('transactionable_id');
            $table->string('transactionable_type');
            $table->timestamps();
            $table->string('account')->nullable();
            $table->double('amount')->nullable();

            $table->index(
                ['transactionable_id', 'transactionable_type'],
                'transactions_transactionable_id_transactionable_type_index'
            );
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
