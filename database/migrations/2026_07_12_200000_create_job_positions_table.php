<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_positions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('type', ['ACADEMIC', 'NON-ACADEMIC']);
            $table->enum('staff_group', ['JS', 'SS', 'SM']);
            // $table->unsignedBigInteger('unit_id')->nullable();
            $table->unsignedInteger('rank_years')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Friendly uniqueness to avoid accidental duplicates
            $table->unique(['title', 'type', 'staff_group']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_positions');
    }
};
