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
        if (!Schema::hasTable('accounts')) {
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->string('account', 255)->nullable();
            $table->text('description')->nullable();
            $table->string('currency', 255)->nullable();
            $table->string('bank_id', 255)->nullable();

            $table->string('phone', 255)->nullable();
            $table->string('contact_person', 255)->nullable();
            $table->string('bank_url', 255)->nullable();
            $table->double('amount')->nullable();
            $table->double('initialize_balance')->nullable();
            $table->timestamps();
            $table->foreign('user_id', 'accounts_user_id_foreign')
                ->references('id')
                ->on('users')
                ->onUpdate('no action')
                ->onDelete('cascade');
            $table->index('user_id', 'accounts_user_id_index');
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
