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
        Schema::create('vehicle_ownership_transfers', function (Blueprint $table) {
            $table->unsignedBigInteger('id');
            $table->unsignedBigInteger('vehicle_id');
            $table->unsignedBigInteger('from_agency_id')->nullable();
            $table->unsignedBigInteger('to_agency_id');
            $table->date('transfer_at');
            $table->string('transfer_reason', 255)->nullable();
            $table->string('document_no', 80)->nullable();
            $table->unsignedBigInteger('created_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_ownership_transfers');
    }
};
