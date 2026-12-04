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
        if (!Schema::hasTable('purchase_details')) {
        Schema::create('purchase_details', function (Blueprint $table) {
            $table->id();
            $table->double('price')->default(0);
            $table->double('cost')->default(0);
            $table->integer('qty')->default(0);
            $table->double('amount')->default(0);

            $table->foreignId('purchase_id')
                ->nullable()
                ->constrained('purchase_invoices')
                ->cascadeOnDelete();

            $table->foreignId('product_id')
                ->nullable()
                ->constrained('services')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->string('type')->nullable();

            // Indexes
            $table->index('product_id', 'purchase_details_product_id_index');
            $table->index('purchase_id', 'purchase_details_purchase_id_index');
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_details');
    }
};
