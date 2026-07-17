<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The public-holiday calendar HR maintains. A holiday falling inside a leave period is not
     * charged against the applicant's balance.
     */
    public function up(): void
    {
        Schema::create('holidays', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('date');
            $table->string('category')->default('statutory');

            /**
             * Whether this holiday comes off staff leave days. HR sets it per holiday, because
             * not every day the university marks is a day nobody is expected to work.
             */
            $table->boolean('deduct_from_leave')->default(true);

            $table->string('note')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique('date');
            $table->index(['date', 'deduct_from_leave']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('holidays');
    }
};
