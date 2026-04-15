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
        Schema::table('driver_assignments', function (Blueprint $table) {
            $table->dropColumn('driver_name');
            $table->dateTime('departure_date')->nullable()->after('assignment_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('driver_assignments', function (Blueprint $table) {
            $table->string('driver_name', 200)->nullable()->after('driver_id');
            $table->dropColumn('departure_date');
        });
    }
};
