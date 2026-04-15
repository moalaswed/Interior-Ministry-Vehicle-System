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
        // The id column was defined as primary key but missing auto_increment.
        // We add AUTO_INCREMENT to the existing column.
        DB::statement('ALTER TABLE maintenance_work_orders MODIFY id BIGINT UNSIGNED AUTO_INCREMENT');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove AUTO_INCREMENT
        DB::statement('ALTER TABLE maintenance_work_orders MODIFY id BIGINT UNSIGNED');
    }
};
