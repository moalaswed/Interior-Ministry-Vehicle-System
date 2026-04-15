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
        Schema::create('accident_relations', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->unsignedBigInteger('accident_id')->unique('uq_accident_unique');
            $table->unsignedBigInteger('vehicle_id')->index('idx_ar_vehicle');
            $table->unsignedBigInteger('driver_id')->nullable()->index('idx_ar_driver');
            $table->unsignedBigInteger('movement_request_id')->nullable()->index('idx_ar_movement');
            $table->unsignedBigInteger('created_by')->nullable()->index('fk_ar_created_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accident_relations');
    }
};
