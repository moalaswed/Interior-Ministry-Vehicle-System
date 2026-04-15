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
        Schema::create('drivers', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->string('full_name', 150);
            $table->integer('military_no')->unique('military_or_national_no');
            $table->bigInteger('national_no')->unique('national_no');
            $table->unsignedBigInteger('agency_id')->nullable()->index('agency_id');
            $table->string('phone', 30)->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['military_no', 'national_no'], 'military');
            $table->unique(['national_no'], 'uq_drivers_national_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
