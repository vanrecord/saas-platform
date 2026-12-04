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
        if (!Schema::hasTable('experiences')) {
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('title', 300);
            $table->date('started_date')->nullable();
            $table->date('ended_date')->nullable();
            $table->text('description');
            $table->integer('experienceable_id');
            $table->string('experienceable_type');

            $table->timestamps();
            $table->index(
                ['experienceable_id', 'experienceable_type'],
                'experiences_experienceable_id_experienceable_type_index'
            );
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
