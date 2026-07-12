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
        Schema::create('promotion', function (Blueprint $table) {
            $table->id();

            $table->integer('staff_no')->nullable();
            $table->integer('job_id')->nullable();
            $table->integer('unit_id')->nullable()->comment('Unit of New Designation');
            $table->integer('scale_id')->nullable()->comment('Salary Grade');
            $table->enum('staff_group', ['JS', 'SS', 'SM'])->nullable();

            $table->date('appoint_date')->nullable()->comment('Appointment Date or Assumption Date');
            $table->date('confirm_date')->nullable()->comment('Date of Confirmation');
            $table->integer('probation')->nullable();
            $table->integer('promod_id')->nullable()->comment('Promotion Data ID');
            $table->integer('renew_id')->nullable();
            $table->integer('postretire_id')->nullable();
            $table->integer('mentor_id')->nullable();

            $table->enum('apply_type', ['APPOINTMENT', 'PROMOTION'])->nullable()->comment('Application Type');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotion');
    }
};
