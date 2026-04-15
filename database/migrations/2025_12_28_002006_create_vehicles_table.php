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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('military_no')->unique()->change();
            $table->integer('civil_plate_no')->unique()->change();
            $table->string('chassis_no', 17)->unique()->change();
            $table->string('engine_no', 17)->unique()->change();
            $table->string('vehicle_type', 120);
            $table->string('design_type', 120)->nullable();
            $table->unsignedSmallInteger('manufacture_year')->nullable();
            $table->string('manufacture_country', 80)->nullable();
            $table->unsignedInteger('horsepower')->nullable();
            $table->decimal('purchase_price', 12)->nullable();
            $table->unsignedInteger('payload_kg')->nullable();
            $table->string('color', 50)->nullable();
            $table->enum('odometer_state', ['NEW', 'USED'])->nullable();
            $table->unsignedInteger('odometer_value')->nullable();
            $table->string('operational_status', 50);
            $table->unsignedBigInteger('agency_id')->nullable();
            $table->unsignedBigInteger('current_location_id')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropUnique(['engine_no']);
            $table->dropUnique(['chassis_no']);
            $table->dropUnique(['military_no']);
            $table->dropUnique(['civil_plate_no']);
        });
    }
};
