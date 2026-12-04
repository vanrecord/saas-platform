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
        if (!Schema::hasTable('notification_categories')) {
        Schema::create('notification_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('text', 255);
            $table->unique('name', 'notification_categories_name_unique');
            $table->index('name', 'notification_categories_name_index');
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_categories');
    }
};
