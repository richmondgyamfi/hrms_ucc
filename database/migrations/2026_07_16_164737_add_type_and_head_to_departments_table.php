<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->string('type')->default('department')->after('short_name');
            $table->foreignId('head_staff_id')->nullable()->after('parent_id')->constrained('staff')->nullOnDelete();

            $table->index('type');
        });

        /**
         * Seed `type` from the numeric tier the nodes were created under. Non-academic trees
         * (registry/directorate) are indistinguishable from academic ones at this point, so
         * they default to the academic labels and HR re-types them.
         */
        DB::table('departments')->where('level', 1)->update(['type' => 'college']);
        DB::table('departments')->where('level', 2)->update(['type' => 'faculty']);
        DB::table('departments')->where('level', '>=', 3)->update(['type' => 'department']);
    }

    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->dropForeign(['head_staff_id']);
            $table->dropIndex(['type']);
            $table->dropColumn(['type', 'head_staff_id']);
        });
    }
};
