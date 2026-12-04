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
        if (!Schema::hasTable('notifications_categories_in_groups')) {
        Schema::create('notifications_categories_in_groups', function (Blueprint $table) {
            $table->id();

            $table->integer('category_id');
            $table->integer('group_id');

            // Foreign keys
            $table->foreign(
                'category_id',
                'notifications_categories_in_groups_category_id_foreign'
            )
                ->references('id')
                ->on('notification_categories')
                ->onUpdate('no action')
                ->onDelete('cascade');

            $table->foreign(
                'group_id',
                'notifications_categories_in_groups_group_id_foreign'
            )
                ->references('id')
                ->on('notification_groups')
                ->onUpdate('no action')
                ->onDelete('cascade');

            // Indexes
            $table->index(
                'category_id',
                'notifications_categories_in_groups_category_id_index'
            );

            $table->index(
                'group_id',
                'notifications_categories_in_groups_group_id_index'
            );
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications_categories_in_groups');
    }
};
