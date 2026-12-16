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
        if (!Schema::hasTable('medical_histories')) {
            Schema::create('medical_histories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('doctor_id')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->unsignedBigInteger('patient_id')->nullable();
                $table->text('description')->nullable();
                $table->text('diagnosis')->nullable();
                $table->string('medical_alert', 255)->nullable();
                $table->double('rate')->nullable();
                $table->double('discount_invoice')->nullable()->default(0);
                $table->integer('status')->nullable();
                $table->timestamp('date')->nullable();
                $table->integer('employee_id')->default(0);
                $table->unsignedBigInteger('invoice_id')->nullable();
                $table->string('discount_inv_as', 255)->nullable();
                $table->boolean('term')->nullable()->default(false);
                $table->string('chief_complaint', 255)->nullable();
                $table->string('type', 255)->default('invoice');
                $table->integer('id_usage')->nullable()->unique();
                $table->integer('requested_by')->nullable();
                $table->string('vattin', 255)->nullable();
                $table->boolean('show_vattin')->default(false);
                $table->string('prefix_invoice', 255)->nullable()->default('INV');
                $table->integer('invoice_num_year_series')->nullable();
                $table->string('prefix_format', 255)->nullable();
                $table->integer('prefix_id')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->foreign('doctor_id')
                    ->references('id')->on('doctors')
                    ->onDelete('cascade');

                $table->foreign('patient_id')
                    ->references('id')->on('patients')
                    ->onDelete('cascade');

                $table->foreign('user_id')
                    ->references('id')->on('users')
                    ->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_histories');
    }
};
