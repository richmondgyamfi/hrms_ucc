<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sub-approvers. A delegate acts with the same authority as their principal: they see the
     * principal's queue and either may decide, whichever gets there first. The audit trail
     * records who actually acted.
     */
    public function up(): void
    {
        Schema::create('approver_delegates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('principal_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('delegate_user_id')->constrained('users')->cascadeOnDelete();

            /** Null applies the delegation to every module. */
            $table->string('module')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->unique(['principal_user_id', 'delegate_user_id', 'module'], 'approver_delegates_unique');
            $table->index(['delegate_user_id', 'active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approver_delegates');
    }
};
