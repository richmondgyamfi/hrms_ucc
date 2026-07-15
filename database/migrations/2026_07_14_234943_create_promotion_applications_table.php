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
        Schema::create('promotion_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained()->cascadeOnDelete();
            $table->foreignId('current_job_position_id')->nullable()->constrained('job_positions')->nullOnDelete();
            $table->foreignId('target_job_position_id')->constrained('job_positions')->cascadeOnDelete();
            $table->text('justification')->nullable();
            $table->string('document_path')->nullable();
            $table->unsignedSmallInteger('years_in_rank')->default(0);
            $table->string('status')->default('pending_hod');
            $table->string('stage_before_return')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();

            $table->index(['staff_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotion_applications');
    }
};
