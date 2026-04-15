<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lookups', function (Blueprint $table) {
            /**
             * 1) نجعل type عبارة عن ENUM للأنواع المسموح بها.
             * ملاحظة: تعديل enum في Laravel يتم عادة عبر raw SQL.
             */
        });

        // تعديل عمود type (MySQL)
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

        // 2) منع تكرار نفس القيمة داخل نفس النوع (اختياري لكنه مهم)
        Schema::table('lookups', function (Blueprint $table) {
            $table->unique(['type', 'value'], 'lookups_type_value_unique');
        });
    }

    public function down(): void
    {
        // إزالة الـ unique
        Schema::table('lookups', function (Blueprint $table) {
            $table->dropUnique('lookups_type_value_unique');
        });

        // إعادة type إلى VARCHAR (إن كان هذا نوعه السابق)
        DB::statement("ALTER TABLE lookups MODIFY COLUMN type VARCHAR(50) NOT NULL");
    }
};
