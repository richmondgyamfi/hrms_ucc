<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * HR's overrides of the chain derived from the org tree, scoped to a module and to a
     * department and/or a job position. The most specific matching rule wins.
     */
    public function up(): void
    {
        Schema::create('approval_route_rules', function (Blueprint $table) {
            $table->id();
            $table->string('module');

            /** Scope. Both null makes the rule apply university-wide for the module. */
            $table->foreignId('department_id')->nullable()->constrained('departments')->cascadeOnDelete();
            $table->foreignId('job_position_id')->nullable()->constrained('job_positions')->cascadeOnDelete();

            /** The stage this rule introduces or overrides, e.g. "registrar" or "dean". */
            $table->string('stage');

            /** Null derives the person from the org tree, so a rule can insert a stage without pinning who fills it. */
            $table->foreignId('approver_user_id')->nullable()->constrained('users')->nullOnDelete();

            /** replace | insert_before | insert_after */
            $table->string('mode');

            /** The existing stage an insert is positioned against. Required for the insert modes. */
            $table->string('anchor_stage')->nullable();

            $table->boolean('active')->default(true);
            $table->string('notes')->nullable();
            $table->timestamps();

            $table->index(['module', 'active']);
            $table->index(['department_id', 'job_position_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approval_route_rules');
    }
};
