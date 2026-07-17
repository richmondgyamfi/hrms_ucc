<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * unique(name, level) forbade two same-named units on the same tier anywhere in the
     * university — so a second "Administration" department, under a different faculty, failed
     * with a query exception instead of saving. Names only need to be unique among siblings.
     */
    public function up(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->dropUnique(['name', 'level']);
            $table->unique(['name', 'parent_id']);
        });
    }

    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->dropUnique(['name', 'parent_id']);
            $table->unique(['name', 'level']);
        });
    }
};
