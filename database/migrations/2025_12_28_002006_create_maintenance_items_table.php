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
        Schema::create('maintenance_items', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->unsignedBigInteger('work_order_id')->index('work_order_id');
            $table->unsignedBigInteger('spare_part_id')->nullable()->index('spare_part_id');
            $table->decimal('qty', 12, 3)->nullable();
            $table->decimal('labor_cost', 12)->nullable();
            $table->decimal('part_cost', 12)->nullable();
            $table->string('line_notes', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_items');
    }
};
