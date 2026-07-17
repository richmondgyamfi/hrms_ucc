<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * How leave days are counted for each staff group. This was hardcoded in LeaveDayCalculator
     * ("SM counts weekends, SS/JS do not"); it is HR's to set now.
     */
    public function up(): void
    {
        Schema::create('leave_group_rules', function (Blueprint $table) {
            $table->id();
            $table->enum('staff_group', ['JS', 'SS', 'SM'])->unique();
            $table->boolean('counts_weekends')->default(false);
            $table->timestamps();
        });

        /** Preserve the previously hardcoded behaviour exactly. */
        foreach (['JS' => false, 'SS' => false, 'SM' => true] as $group => $countsWeekends) {
            DB::table('leave_group_rules')->insert([
                'staff_group' => $group,
                'counts_weekends' => $countsWeekends,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_group_rules');
    }
};
