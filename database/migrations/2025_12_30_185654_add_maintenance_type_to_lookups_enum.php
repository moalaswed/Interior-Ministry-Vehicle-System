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
        // إضافة maintenance_type إلى ENUM الخاص بـ lookups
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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // إزالة maintenance_type من ENUM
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
};
