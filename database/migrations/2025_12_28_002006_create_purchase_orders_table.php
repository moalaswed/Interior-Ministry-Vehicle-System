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
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->string('po_no', 60)->unique('po_no');
            $table->unsignedBigInteger('vendor_id')->index('vendor_id');
            $table->date('ordered_at');
            $table->enum('status', ['DRAFT', 'APPROVED', 'RECEIVED', 'CANCELLED'])->default('DRAFT');
            $table->decimal('total_amount', 12)->nullable();
            $table->unsignedBigInteger('created_by')->index('created_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
