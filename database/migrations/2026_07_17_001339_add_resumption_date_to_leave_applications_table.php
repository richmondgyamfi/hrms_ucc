<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The day the applicant is expected back at work. Always a working day: never a weekend and
     * never a public holiday, whatever the leave period ends on. Stored rather than derived so
     * that what the approver saw is what the record keeps.
     */
    public function up(): void
    {
        Schema::table('leave_applications', function (Blueprint $table) {
            $table->date('resumption_date')->nullable()->after('end_date');
        });
    }

    public function down(): void
    {
        Schema::table('leave_applications', function (Blueprint $table) {
            $table->dropColumn('resumption_date');
        });
    }
};
