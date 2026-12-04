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
        if (!Schema::hasTable('log_access_request_apis')) {
        Schema::create('log_access_request_apis', function (Blueprint $table) {
            $table->id();
            $table->string('action')->nullable();
            $table->string('description')->nullable();

            $table->string('request_ip')->nullable();
            $table->string('request_method')->nullable();
            $table->text('request_url')->nullable();

            $table->json('request_param')->nullable();
            $table->json('response_data')->nullable();

            $table->integer('causer_id')->nullable();
            $table->string('causer_type')->nullable();

            $table->timestamps();

            $table->text('response_message')->nullable();
        });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_access_request_apis');
    }
};
