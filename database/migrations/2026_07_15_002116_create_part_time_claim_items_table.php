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
        Schema::create('part_time_claim_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('part_time_claim_id')->constrained()->cascadeOnDelete();
            $table->string('description');
            $table->decimal('hours', 8, 2);
            $table->decimal('rate', 10, 2);
            $table->decimal('amount', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('part_time_claim_items');
    }
};
