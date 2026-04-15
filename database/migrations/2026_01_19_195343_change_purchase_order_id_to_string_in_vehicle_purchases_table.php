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
        $foreignKeys = ['fk_vp_po', 'vehicle_purchases_purchase_order_id_foreign'];
        foreach ($foreignKeys as $fkName) {
            try {
                DB::statement("ALTER TABLE vehicle_purchases DROP FOREIGN KEY {$fkName}");
            } catch (\Exception $e) {
                // Foreign key doesn't exist with this name, continue
            }
        }
        
        Schema::table('vehicle_purchases', function (Blueprint $table) {
            // Change column type to string
            $table->string('purchase_order_id', 50)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_purchases', function (Blueprint $table) {
            // Change back to integer
            $table->unsignedBigInteger('purchase_order_id')->nullable()->change();
            // Recreate foreign key (optional - only if you want to restore the relationship)
            // $table->foreign('purchase_order_id')->references('id')->on('purchase_orders')->onDelete('set null');
        });
    }
};
