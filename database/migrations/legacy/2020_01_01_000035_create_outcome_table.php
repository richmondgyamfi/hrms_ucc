<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `outcome`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `outcome`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `outcome` (
  `id` int NOT NULL AUTO_INCREMENT,
  `objectives_id` int DEFAULT NULL,
  `project_summary_outcome` text,
  `performance_indicators_outcome` text,
  `activity_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `outcome`;');
    }
};
