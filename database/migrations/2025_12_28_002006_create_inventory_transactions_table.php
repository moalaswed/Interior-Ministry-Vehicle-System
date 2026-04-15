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
        Schema::create('inventory_transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->unsignedBigInteger('warehouse_id')->index('warehouse_id');
            $table->unsignedBigInteger('spare_part_id');
            $table->enum('tx_type', ['IN', 'OUT', 'ADJUST']);
            $table->decimal('qty', 12, 3);
            $table->string('ref_type', 80)->nullable();
            $table->unsignedBigInteger('ref_id')->nullable();
            $table->string('notes', 255)->nullable();
            $table->unsignedBigInteger('created_by')->index('created_by');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['spare_part_id', 'created_at'], 'idx_inv_part_time');
            $table->index(['ref_type', 'ref_id'], 'idx_inv_ref');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_transactions');
    }
};
