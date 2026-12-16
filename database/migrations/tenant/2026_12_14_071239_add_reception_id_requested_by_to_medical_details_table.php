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
        Schema::table('medical_details', function (Blueprint $table) {
            $table->unsignedBigInteger('reception_id')->nullable()->index();
            $table->bigInteger('requested_by')->nullable()->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('medical_details', function (Blueprint $table) {
            $table->dropColumn(['reception_id','requested_by']);
        });
    }
};
