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
        if (!Schema::hasTable('receptions')) {
            Schema::create('receptions', function (Blueprint $table) {
                $table->id();
                $table->string('reception_number', 255)->unique();
                $table->unsignedBigInteger('patient_id');
                $table->unsignedBigInteger('invoice_id')->nullable();
                $table->unsignedBigInteger('doctor_id')->nullable();
                $table->timestamp('reception_date');
                $table->string('visit_type', 30)->default('initial');
                $table->text('chief_complaint')->nullable();
                $table->string('status', 30)->default('checked_in');
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->foreign('patient_id')
                    ->references('id')->on('patients')
                    ->onDelete('cascade');

                $table->foreign('doctor_id')
                    ->references('id')->on('doctors')
                    ->onDelete('set null');

                $table->foreign('created_by')
                    ->references('id')->on('users')
                    ->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receptions');
    }
};
