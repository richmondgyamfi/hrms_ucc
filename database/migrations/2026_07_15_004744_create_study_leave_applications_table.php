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
        Schema::create('study_leave_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained()->cascadeOnDelete();
            $table->foreignId('study_leave_intention_id')->constrained()->cascadeOnDelete();
            $table->boolean('academic')->default(false);
            $table->string('program');
            $table->string('institution');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('funding_type');
            $table->string('sponsor')->nullable();
            $table->unsignedSmallInteger('bond_years')->default(0);
            $table->string('status')->default('pending_hod');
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
        Schema::dropIfExists('study_leave_applications');
    }
};
