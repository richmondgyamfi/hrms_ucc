<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `academic_advisers_log`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `academic_advisers_log`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `academic_advisers_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `aca_id` int DEFAULT NULL,
  `unit_head` varchar(10) DEFAULT NULL,
  `unit_id` varchar(10) DEFAULT NULL,
  `activity` varchar(50) DEFAULT '0',
  `approved` tinyint DEFAULT '0',
  `stage_status` tinyint DEFAULT '0',
  `status` tinyint DEFAULT '0',
  `date_ass` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `date_approved` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `academic_year` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `academic_advisers_log`;');
    }
};
