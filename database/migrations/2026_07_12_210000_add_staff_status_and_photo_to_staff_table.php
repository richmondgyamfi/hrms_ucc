<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            // HR status managed entirely within `staff`
            $table->string('status')->default('Active')->index();

            // Uploaded staff picture stored as path/filename
            $table->string('photo_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->dropColumn(['status', 'photo_path']);
        });
    }
};
