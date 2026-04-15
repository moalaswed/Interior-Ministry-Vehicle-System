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
        Schema::create('movement_trips', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->unsignedBigInteger('movement_request_id')->unique('uq_trip_req');
            $table->dateTime('depart_at')->nullable();
            $table->dateTime('return_at')->nullable();
            $table->unsignedInteger('depart_odometer')->nullable();
            $table->unsignedInteger('return_odometer')->nullable();
            $table->text('actual_notes')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movement_trips');
    }
};
