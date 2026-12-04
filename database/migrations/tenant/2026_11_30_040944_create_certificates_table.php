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
        if (!Schema::hasTable('certificates')) {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
             $table->string('title', 300);
            $table->text('path');
            $table->text('description');
            // Polymorphic relationship
            $table->integer('certificateable_id');
            $table->string('certificateable_type', 255);
            $table->timestamps();
            $table->index(
                ['certificateable_id', 'certificateable_type'],
                'certificates_certificateable_id_certificateable_type_index'
            );
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
