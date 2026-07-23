<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `activities`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `activities`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `activities` (
  `id` int NOT NULL AUTO_INCREMENT,
  `objectives_id` int DEFAULT NULL,
  `project_summary` text,
  `performance_indicators_activities` text,
  `b_estimated_activities` float DEFAULT NULL,
  `b_actual_activities` float DEFAULT NULL,
  `t_estimated_activities` float DEFAULT NULL,
  `t_actual_activities` float DEFAULT NULL,
  `activity_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `activities`;');
    }
};
