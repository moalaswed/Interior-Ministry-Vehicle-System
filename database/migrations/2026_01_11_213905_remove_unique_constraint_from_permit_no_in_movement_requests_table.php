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
        Schema::table('movement_requests', function (Blueprint $table) {
            $table->dropUnique('uq_move_permit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movement_requests', function (Blueprint $table) {
            $table->unique('permit_no', 'uq_move_permit');
        });
    }
};
