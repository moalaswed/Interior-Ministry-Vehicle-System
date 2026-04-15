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
        Schema::create('maintenance_work_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->unsignedBigInteger('vehicle_id');
            $table->enum('wo_type', ['PREVENTIVE', 'CORRECTIVE', 'EMERGENCY']);
            $table->dateTime('opened_at')->useCurrent();
            $table->dateTime('closed_at')->nullable();
            $table->enum('status', ['OPEN', 'IN_PROGRESS', 'CLOSED', 'CANCELLED'])->default('OPEN');
            $table->text('description')->nullable();
            $table->text('notes')->nullable();
            $table->date('next_due_at')->nullable()->index('idx_wo_next_due');
            $table->unsignedBigInteger('created_by')->index('created_by');

            $table->index(['vehicle_id', 'status'], 'idx_wo_vehicle_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_work_orders');
    }
};
