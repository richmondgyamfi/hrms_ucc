<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `academic_advisers`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `academic_advisers`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `academic_advisers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `unit_head` varchar(10) DEFAULT NULL,
  `staff_no` varchar(10) DEFAULT NULL,
  `unit_id` varchar(10) DEFAULT NULL,
  `level_ass` int DEFAULT NULL,
  `activity` varchar(50) DEFAULT '0',
  `approved` tinyint DEFAULT '0',
  `stage_status` tinyint DEFAULT '0',
  `status` tinyint DEFAULT '0',
  `date_ass` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `date_approved` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `progid` varchar(20) DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  `total_students` int DEFAULT NULL,
  `student_interaction` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `academic_advisers`;');
    }
};
