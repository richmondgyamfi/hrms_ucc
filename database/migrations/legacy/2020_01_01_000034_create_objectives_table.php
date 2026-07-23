<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `objectives`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `objectives`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `objectives` (
  `id` int NOT NULL AUTO_INCREMENT,
  `unit_id` int DEFAULT NULL,
  `staff_no` int DEFAULT NULL,
  `project_summary` text,
  `performance_indicators` text,
  `ucsp_link` varchar(200) DEFAULT NULL,
  `b_estimated` varchar(100) DEFAULT NULL,
  `b_actual` varchar(100) DEFAULT NULL,
  `risk_assump` text,
  `responsibility` varchar(200) DEFAULT NULL,
  `t_estimated` varchar(100) DEFAULT NULL,
  `t_actual` varchar(100) DEFAULT NULL,
  `sources_means` varchar(255) DEFAULT NULL,
  `review_year` varchar(30) DEFAULT NULL,
  `status` tinyint DEFAULT '0',
  `activity_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `objectives`;');
    }
};
