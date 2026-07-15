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
        Schema::create('appraisal_competency_ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appraisal_id')->constrained()->cascadeOnDelete();
            $table->foreignId('appraisal_competency_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('self_rating')->nullable();
            $table->unsignedTinyInteger('supervisor_rating')->nullable();
            $table->timestamps();

            $table->index('appraisal_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appraisal_competency_ratings');
    }
};
