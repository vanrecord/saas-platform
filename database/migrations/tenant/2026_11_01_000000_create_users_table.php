<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('username')->nullable();
                $table->string('email')->unique();
                $table->string('password');
                $table->boolean('active')->nullable()->default(false);
                $table->boolean('is_super_admin')->nullable()->default(false);
                $table->string('confirmation_code')->nullable();
                $table->softDeletes();
                $table->rememberToken(); 
                $table->timestamps();
                $table->string('settings')->nullable();
                $table->integer('hospital_id')->nullable();
                $table->bigInteger('e_health_physician_code')->nullable();
                $table->boolean('is_api')->nullable()->default(false);
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};
