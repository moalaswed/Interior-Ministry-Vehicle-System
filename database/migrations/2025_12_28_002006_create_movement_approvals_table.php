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
        Schema::create('movement_approvals', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->unsignedBigInteger('movement_request_id');
            $table->unsignedBigInteger('approver_user_id')->index('approver_user_id');
            $table->string('approver_role', 50);
            $table->enum('decision', ['APPROVE', 'REJECT']);
            $table->string('comment', 255)->nullable();
            $table->dateTime('decided_at')->useCurrent();

            $table->index(['movement_request_id', 'decided_at'], 'idx_approval_req');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movement_approvals');
    }
};
