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
        // إضافة vehicle_model إلى ENUM
        DB::statement("
            ALTER TABLE lookups
            MODIFY COLUMN type ENUM(
                'vehicle_type',
                'design_type',
                'manufacture_country',
                'color',
                'purchase_source',
                'vehicle_model'
            ) NOT NULL
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // إعادة ENUM إلى الحالة السابقة (بدون vehicle_model)
        DB::statement("
            ALTER TABLE lookups
            MODIFY COLUMN type ENUM(
                'vehicle_type',
                'design_type',
                'manufacture_country',
                'color',
                'purchase_source'
            ) NOT NULL
        ");
    }
};
