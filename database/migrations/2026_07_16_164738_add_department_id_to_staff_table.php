<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->foreignId('department_id')->nullable()->after('department')->constrained('departments')->nullOnDelete();
        });

        /**
         * Backfill by matching the legacy free-text `staff.department` against department
         * names and short names. Unmatched staff keep a null node and are reported by
         * `php artisan org:unlinked-staff` for HR to place by hand.
         */
        foreach (DB::table('departments')->select('id', 'name', 'short_name')->get() as $department) {
            DB::table('staff')
                ->whereNull('department_id')
                ->where(function ($query) use ($department) {
                    $query->where('department', $department->name);

                    if ($department->short_name !== null && $department->short_name !== '') {
                        $query->orWhere('department', $department->short_name);
                    }
                })
                ->update(['department_id' => $department->id]);
        }
    }

    public function down(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn('department_id');
        });
    }
};
