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
        if (!Schema::hasTable('working_hours')) {
        Schema::create('working_hours', function (Blueprint $table) {
            $table->id();
            $table->string('from');
            $table->string('to');

            $table->integer('day_number');
            $table->integer('workingable_id');
            $table->string('workingable_type');
            $table->timestamps();
            $table->index(
                ['workingable_id', 'workingable_type'],
                'working_hours_workingable_id_workingable_type_index'
            );
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('working_hours');
    }
};
