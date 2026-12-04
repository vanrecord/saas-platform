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
        if (!Schema::hasTable('transfers')) {
        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('from_account')
                ->constrained('accounts')
                ->cascadeOnDelete();

            $table->foreignId('to_account')
                ->constrained('accounts')
                ->cascadeOnDelete();

            $table->foreignId('payment_method_id')
                ->constrained('payment_methods')
                ->cascadeOnDelete();

            $table->double('amount')->nullable();

            $table->text('note')->nullable();

            $table->string('reference')->nullable();

            $table->date('date')->nullable();

            $table->timestamps();

            $table->index('from_account', 'transfers_from_account_index');
            $table->index('payment_method_id', 'transfers_payment_method_id_index');
            $table->index('to_account', 'transfers_to_account_index');
            $table->index('user_id', 'transfers_user_id_index');
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfers');
    }
};
