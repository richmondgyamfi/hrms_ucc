<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The approval chain resolved for one application, snapshotted at submission so that
     * later edits to the org tree or to HR's route rules cannot reshape an in-flight request.
     */
    public function up(): void
    {
        Schema::create('approval_steps', function (Blueprint $table) {
            $table->id();
            $table->morphs('approvable');
            $table->unsignedTinyInteger('position');
            $table->string('stage');

            /**
             * The user who must act. Null means "any user holding this stage's role" — used
             * for role-wide stages such as HR, and as the fallback when a head has no linked
             * login account.
             */
            $table->foreignId('approver_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();

            $table->string('status')->default('pending');
            $table->foreignId('acted_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('acted_at')->nullable();
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->unique(['approvable_type', 'approvable_id', 'position']);
            $table->index(['approver_user_id', 'status']);
            $table->index(['stage', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approval_steps');
    }
};
