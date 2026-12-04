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
        if (!Schema::hasTable('events')) {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
            $table->text('description');
            $table->integer('hospital_id');
            $table->index('hospital_id', 'events_hospital_id_index');
            $table->foreign('hospital_id', 'events_hospital_id_foreign')
                ->references('id')
                ->on('hospitals')
                ->onUpdate('no action')
                ->onDelete('cascade');

            $table->timestamps();
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
