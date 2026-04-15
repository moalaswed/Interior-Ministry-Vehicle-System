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
        // إضافة insurance_companies إلى ENUM الخاص بـ lookups
        DB::statement("
            ALTER TABLE lookups
            MODIFY COLUMN type ENUM(
                'vehicle_type',
                'design_type',
                'manufacture_country',
                'color',
                'purchase_source',
                'vehicle_model',
                'maintenance_type',
                'insurance_companies'
            ) NOT NULL
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // إزالة insurance_companies من ENUM
        DB::statement("
            ALTER TABLE lookups
            MODIFY COLUMN type ENUM(
                'vehicle_type',
                'design_type',
                'manufacture_country',
                'color',
                'purchase_source',
                'vehicle_model',
                'maintenance_type'
            ) NOT NULL
        ");
    }
};
