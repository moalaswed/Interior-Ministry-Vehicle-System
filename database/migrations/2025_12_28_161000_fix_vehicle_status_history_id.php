<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Using raw SQL to ensure compatibility and handle the specific alteration needed for MySQL
        DB::statement('ALTER TABLE vehicle_status_history MODIFY id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to plain unsigned big integer (drops auto_increment and primary key)
        // Note: Dropping primary key might be tricky if other constraints exist, but for this specific issue:
        DB::statement('ALTER TABLE vehicle_status_history MODIFY id BIGINT UNSIGNED');
        DB::statement('ALTER TABLE vehicle_status_history DROP PRIMARY KEY');
    }
};
