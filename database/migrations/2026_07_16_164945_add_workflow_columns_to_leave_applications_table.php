<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bring leave onto the shared ApprovalWorkflow trait. The fixed hod_id/hr_id pair cannot
     * express a chain whose length and membership depend on the applicant's place in the org
     * tree, so who-acted-when moves to the leave_actions log and approval_steps snapshot.
     */
    public function up(): void
    {
        Schema::table('leave_applications', function (Blueprint $table) {
            $table->timestamp('decided_at')->nullable()->after('status');

            $table->dropForeign(['hod_id']);
            $table->dropForeign(['hr_id']);
            $table->dropColumn(['hod_id', 'hod_acted_at', 'hr_id', 'hr_acted_at']);
        });
    }

    public function down(): void
    {
        Schema::table('leave_applications', function (Blueprint $table) {
            $table->dropColumn('decided_at');

            $table->foreignId('hod_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('hod_acted_at')->nullable();
            $table->foreignId('hr_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('hr_acted_at')->nullable();
        });
    }
};
