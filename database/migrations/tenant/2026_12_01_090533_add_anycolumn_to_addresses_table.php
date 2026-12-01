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
        
        Schema::table('provinces', function (Blueprint $table) {
            
            $table->string('code')->nullable()->unique();
            $table->integer('calling_code')->nullable();
            $table->string('prefix_code')->nullable();
            $table->string('province_type_kh')->nullable();
            $table->string('province_type_en')->nullable();
        });
        Schema::table('districts', function (Blueprint $table) {
            $table->string('code')->nullable()->unique();
            $table->string('type')->nullable();
            $table->string('official_note',255)->nullable();
            $table->string('reference',255)->nullable();
        });
        Schema::table('communes', function (Blueprint $table) {
            $table->string('code')->nullable()->unique();
            $table->string('type')->nullable();
            $table->string('official_note',255)->nullable();
            $table->string('reference',255)->nullable();
        });
        Schema::table('villages', function (Blueprint $table) {
            $table->string('code')->nullable()->unique();
            $table->string('type')->nullable();
            $table->string('official_note', 255)->nullable();
            $table->string('reference', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('provinces', function (Blueprint $table) {
            $table->dropColumn(['code','calling_code','prefix_code','province_type_kh','province_type_en']);
        });
        Schema::table('districts', function (Blueprint $table) {
            $table->dropColumn(['code','type','official_note','reference']);
        });
        Schema::table('communes', function (Blueprint $table) {
            $table->dropColumn(['code','type','official_note','reference']);
        });
        Schema::table('villages', function (Blueprint $table) {
            $table->dropColumn(['code','type','official_note','reference']);
        });
    }
};
