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
        if (!Schema::hasTable('notifications')) {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('from_id');
            $table->string('from_type')->nullable();

            $table->bigInteger('to_id');
            $table->string('to_type')->nullable();

            $table->integer('category_id');

            $table->string('url')->nullable();
            $table->text('extra')->nullable();

            $table->smallInteger('read')->default(0);

            $table->timestamps();

            $table->timestamp('expire_time')->nullable();

            $table->integer('stack_id')->nullable();

            // Foreign key
            $table->foreign('category_id', 'notifications_category_id_foreign')
                ->references('id')
                ->on('notification_categories')
                ->onUpdate('no action')
                ->onDelete('no action');

            // Indexes
            $table->index('category_id', 'notifications_category_id_index');
            $table->index('from_id', 'notifications_from_id_index');
            $table->index('from_type', 'notifications_from_type_index');
            $table->index('to_id', 'notifications_to_id_index');
            $table->index('to_type', 'notifications_to_type_index');
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
