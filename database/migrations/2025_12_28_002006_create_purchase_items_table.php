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
        Schema::create('purchase_items', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->unsignedBigInteger('purchase_order_id')->index('purchase_order_id');
            $table->enum('item_type', ['VEHICLE', 'SPARE_PART', 'SERVICE']);
            $table->unsignedBigInteger('spare_part_id')->nullable()->index('spare_part_id');
            $table->string('description', 255)->nullable();
            $table->decimal('qty', 12, 3)->default(1);
            $table->decimal('unit_price', 12)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_items');
    }
};
