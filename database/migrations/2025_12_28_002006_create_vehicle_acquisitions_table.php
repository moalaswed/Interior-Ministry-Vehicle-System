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
        Schema::create('vehicle_acquisitions', function (Blueprint $table) {
            $table->unsignedBigInteger('id');
            $table->unsignedBigInteger('vehicle_id');
            $table->unsignedBigInteger('purchase_order_id')->nullable();
            $table->date('acquired_at')->nullable();
            $table->enum('acquisition_type', ['PURCHASE', 'TRANSFER_IN', 'DONATION'])->default('PURCHASE');
            $table->string('document_no', 80)->nullable();
            $table->string('notes', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_acquisitions');
    }
};
