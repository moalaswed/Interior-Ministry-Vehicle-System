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
        Schema::create('accidents', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->dateTime('accident_date')->index('idx_accidents_date');
            $table->string('accident_place', 255)->index('idx_accidents_place');
            $table->string('driver_name', 150);
            $table->integer('military_no')->nullable()->unique('military_no');
            $table->integer('national_no')->nullable()->unique('national_no');
            $table->string('accident_type', 80)->nullable();
            $table->enum('severity', ['MINOR', 'MODERATE', 'SEVERE', 'FATAL'])->nullable();
            $table->unsignedInteger('casualties_count')->nullable();
            $table->text('damages_description')->nullable();
            $table->string('police_report_no', 80)->nullable()->index('idx_accidents_police_report');
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accidents');
    }
};
