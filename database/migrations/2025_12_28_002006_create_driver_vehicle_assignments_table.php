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
        Schema::create('driver_vehicle_assignments', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->unsignedBigInteger('driver_id');
            $table->unsignedBigInteger('vehicle_id');
            $table->dateTime('assigned_at')->useCurrent();
            $table->dateTime('unassigned_at')->nullable();
            $table->unsignedBigInteger('assigned_by')->nullable()->index('assigned_by');
            $table->string('notes', 255)->nullable();

            $table->index(['vehicle_id', 'unassigned_at'], 'idx_assignment_active');
            $table->index(['driver_id', 'unassigned_at'], 'idx_assignment_driver');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_vehicle_assignments');
    }
};
