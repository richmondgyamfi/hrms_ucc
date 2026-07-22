<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Manual movements of a staff member's balance, kept as a permanent record for reporting.
     *
     * Two kinds, with different origins:
     *  - carry_over       — HR adds unused days into a year, only against an official letter.
     *  - excess_deduction — a HOD raises a notice for days taken beyond entitlement; HR approves
     *                       it before anything comes off the balance.
     */
    public function up(): void
    {
        Schema::create('leave_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained()->cascadeOnDelete();
            $table->foreignId('leave_type_id')->constrained()->cascadeOnDelete();

            /** The leave year the adjustment lands in. */
            $table->unsignedSmallInteger('year');

            /** Signed: positive credits the balance (carry-over), negative debits it (excess). */
            $table->smallInteger('days');

            $table->string('type');
            $table->string('status')->default('pending_hr');

            /** The official letter or memo authorising this. Required for a carry-over. */
            $table->string('reference')->nullable();
            $table->text('reason')->nullable();

            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('decided_at')->nullable();
            $table->text('decision_note')->nullable();
            $table->timestamps();

            $table->index(['staff_id', 'leave_type_id', 'year', 'status']);
            $table->index(['status', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_adjustments');
    }
};
