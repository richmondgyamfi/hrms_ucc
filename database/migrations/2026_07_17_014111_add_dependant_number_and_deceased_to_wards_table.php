<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wards', function (Blueprint $table) {
            /**
             * The dependant's own number: the staff number with a letter appended. A spouse takes
             * "A", a second spouse "AA", and every other dependant a letter from "B" in the order
             * they were added. Null while a registration is rejected, since a rejected one is not
             * a dependant and must not hold a number.
             */
            $table->string('dependant_no')->nullable()->after('full_name');

            /**
             * Recorded by HR. A deceased dependant keeps their number and history but stops
             * counting towards the caps, so the staff member may register a replacement.
             */
            $table->date('deceased_on')->nullable()->after('rejection_reason');
            $table->foreignId('deceased_recorded_by')->nullable()->after('deceased_on')
                ->constrained('users')->nullOnDelete();

            $table->unique(['staff_id', 'dependant_no']);
            $table->index(['staff_id', 'relationship', 'deceased_on']);
        });
    }

    public function down(): void
    {
        Schema::table('wards', function (Blueprint $table) {
            $table->dropForeign(['deceased_recorded_by']);
            $table->dropUnique(['staff_id', 'dependant_no']);
            $table->dropIndex(['staff_id', 'relationship', 'deceased_on']);
            $table->dropColumn(['dependant_no', 'deceased_on', 'deceased_recorded_by']);
        });
    }
};
