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
        // Drop foreign key if it exists (try different possible names)
        $foreignKeys = ['fk_vp_vendor', 'vehicle_purchases_vendor_id_foreign'];
        foreach ($foreignKeys as $fkName) {
            try {
                DB::statement("ALTER TABLE vehicle_purchases DROP FOREIGN KEY {$fkName}");
            } catch (\Exception $e) {
                // Foreign key doesn't exist with this name, continue
            }
        }
        
        Schema::table('vehicle_purchases', function (Blueprint $table) {
            // Ensure vendor_id is nullable (it might already be, but this ensures it)
            $table->unsignedBigInteger('vendor_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_purchases', function (Blueprint $table) {
            // Note: We don't recreate the foreign key in down() since we're intentionally removing it
            // If you need to restore it, you would add it back here
        });
    }
};
