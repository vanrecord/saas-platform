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
        if (!Schema::hasTable('purchase_invoices')) {
        Schema::create('purchase_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('reference_no')->nullable();

            $table->double('amount')->default(0);
            $table->double('discount')->default(0);

            $table->string('discount_as')->nullable();

            $table->integer('status')->nullable();

            $table->string('description')->nullable();

            $table->timestamp('purchased_at')->nullable();

            $table->double('rate')->nullable();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->integer('payment')->default(0);

            $table->integer('supplier_id')->nullable();

            // Indexes
            $table->index('user_id', 'purchase_invoices_user_id_index');
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_invoices');
    }
};
