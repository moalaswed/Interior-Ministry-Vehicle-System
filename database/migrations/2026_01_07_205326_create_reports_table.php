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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // نوع التقرير
            $table->string('title'); // عنوان التقرير
            $table->text('description')->nullable(); // وصف التقرير
            $table->json('data')->nullable(); // بيانات التقرير (JSON)
            $table->string('status')->default('draft'); // حالة التقرير (draft, completed, archived)
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
