<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modify the enum to include WAITING_PARTS
        DB::statement("ALTER TABLE `maintenance_work_orders` MODIFY COLUMN `status` ENUM('OPEN', 'IN_PROGRESS', 'WAITING_PARTS', 'CLOSED', 'CANCELLED') DEFAULT 'OPEN'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove WAITING_PARTS from the enum (revert to original)
        // Note: This will fail if there are records with WAITING_PARTS status
        DB::statement("ALTER TABLE `maintenance_work_orders` MODIFY COLUMN `status` ENUM('OPEN', 'IN_PROGRESS', 'CLOSED', 'CANCELLED') DEFAULT 'OPEN'");
    }
};
