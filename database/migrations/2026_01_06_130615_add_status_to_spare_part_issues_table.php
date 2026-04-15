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
        Schema::table('spare_part_issues', function (Blueprint $table) {
            $table->enum('status', ['available', 'issued'])->default('issued')->after('issue_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('spare_part_issues', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
