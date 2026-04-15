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
        Schema::create('movement_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->enum('request_type', ['DISPATCH', 'ASSIGNMENT']);
            $table->string('permit_no', 60)->nullable()->unique('uq_move_permit');
            $table->string('reference_no', 60)->nullable()->unique('uq_move_ref');
            $table->unsignedBigInteger('requesting_agency_id')->nullable()->index('requesting_agency_id');
            $table->string('delivered_by_doc', 120)->nullable();
            $table->string('recipient_name', 150)->nullable();
            $table->string('recipient_rank', 80)->nullable();
            $table->string('destination', 200)->nullable();
            $table->unsignedBigInteger('vehicle_id');
            $table->unsignedBigInteger('driver_id')->nullable()->index('driver_id');
            $table->dateTime('request_date');
            $table->dateTime('expected_return_at')->nullable();
            $table->enum('status', ['DRAFT', 'PENDING', 'APPROVED', 'REJECTED', 'IN_PROGRESS', 'COMPLETED', 'CANCELLED'])->default('PENDING');
            $table->unsignedBigInteger('created_by')->index('created_by');
            $table->timestamps();

            $table->index(['status', 'request_date'], 'idx_move_status_time');
            $table->index(['vehicle_id', 'status'], 'idx_move_vehicle_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movement_requests');
    }
};
