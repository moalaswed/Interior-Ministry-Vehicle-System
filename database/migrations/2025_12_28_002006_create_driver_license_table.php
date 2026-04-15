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
        Schema::create('driver_license', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->unsignedBigInteger('driver_id')->index('driver_id');
            $table->string('license_no', 60)->unique('license_no');
            $table->string('category', 50)->nullable();
            $table->date('issued_at')->nullable();
            $table->date('expires_at')->nullable()->index('idx_driver_license_exp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_license');
    }
};
