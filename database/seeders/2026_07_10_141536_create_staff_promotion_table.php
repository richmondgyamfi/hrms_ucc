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
        Schema::create('staff_promotion', function (Blueprint $table) {
            $table->id();

            $table->string('staff_no', 10)->nullable();
            $table->integer('position_id')->nullable();

            $table->text('promo_doc1')->nullable();
            $table->text('promo_doc2')->nullable();

            $table->integer('unit_id')->nullable();
            $table->string('staff_group', 3)->nullable();

            $table->integer('job_id')->nullable();
            $table->integer('scale_id')->nullable();

            $table->date('appointed_date')->nullable();
            $table->date('confirm_date')->nullable();
            $table->date('expiry_date')->nullable();

            $table->text('probation')->nullable();
            $table->text('stage')->nullable();

            $table->text('assessor1')->nullable();
            $table->text('assessor2')->nullable();
            $table->text('assessor3')->nullable();
            $table->text('assessor4')->nullable();
            $table->text('assessor5')->nullable();
            $table->text('assessor6')->nullable();

            $table->tinyInteger('promo_status')->default(0);
            $table->tinyInteger('stage_status')->default(0);

            $table->timestamp('activity_date')->nullable();

            $table->integer('type')->default(0);

            $table->tinyInteger('returned')->default(0);

            $table->text('promo_comments')->nullable();
            $table->longText('apply_form')->nullable();
            $table->longText('app_letter')->nullable();

            $table->timestamp('submitted_at')->useCurrent()->nullable();
            $table->timestamp('updated_at')->useCurrent()->nullable();

            $table->index('promotion_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_promotion');
    }
};
