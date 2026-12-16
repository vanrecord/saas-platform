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
        if (!Schema::hasTable('patients')) {
            Schema::create('patients', function (Blueprint $table) {
                $table->id();
                $table->string('firstname', 50)->nullable();
                $table->string('lastname', 50)->nullable();
                $table->integer('age')->nullable();
                $table->string('gender', 10)->nullable();
                $table->string('avatar', 50)->nullable();
                $table->string('phone', 255)->nullable();
                $table->text('address')->nullable();
                $table->integer('id_number')->nullable()->unique();
                $table->string('email', 255)->nullable();
                $table->string('profession', 255)->nullable();
                $table->date('dob')->nullable();
                $table->double('balance')->nullable();
                $table->boolean('card_activated')->default(false);
                $table->text('card_code')->nullable();
                $table->boolean('is_trail_card')->default(false);
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
