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
        Schema::create('vehicle_decommission', function (Blueprint $table) {
            $table->unsignedBigInteger('id');
            $table->unsignedBigInteger('vehicle_id');
            $table->date('decommission_at');
            $table->string('reason', 255);
            $table->text('committee_notes')->nullable();
            $table->string('document_no', 80)->nullable();
            $table->enum('status', ['PENDING', 'APPROVED', 'EXECUTED'])->default('PENDING');
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_decommission');
    }
};
