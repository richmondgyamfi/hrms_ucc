<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('short_name')->nullable();
            $table->unsignedTinyInteger('level')->default(3);

            // Hierarchy: parent department/unit (nullable for top-level)
            $table->foreignId('parent_id')->nullable()->constrained('departments')->nullOnDelete();

            $table->timestamps();

            $table->unique(['name', 'level']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
