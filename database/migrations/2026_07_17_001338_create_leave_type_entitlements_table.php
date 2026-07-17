<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Per-staff-group entitlement for a leave type. `leave_types.annual_entitlement_days` stays
     * as the fallback for a group HR has not given its own figure.
     */
    public function up(): void
    {
        Schema::create('leave_type_entitlements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('leave_type_id')->constrained()->cascadeOnDelete();
            $table->enum('staff_group', ['JS', 'SS', 'SM']);
            $table->unsignedSmallInteger('days');
            $table->timestamps();

            $table->unique(['leave_type_id', 'staff_group']);
        });

        /** Seed each group from the existing flat figure, so nobody's entitlement changes today. */
        foreach (DB::table('leave_types')->select('id', 'annual_entitlement_days')->get() as $type) {
            foreach (['JS', 'SS', 'SM'] as $group) {
                DB::table('leave_type_entitlements')->insert([
                    'leave_type_id' => $type->id,
                    'staff_group' => $group,
                    'days' => $type->annual_entitlement_days,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_type_entitlements');
    }
};
