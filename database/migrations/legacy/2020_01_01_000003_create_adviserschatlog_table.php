<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `adviserschatlog`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `adviserschatlog`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `adviserschatlog` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sender_id` varchar(30) DEFAULT NULL,
  `status` tinyint DEFAULT '0',
  `message` text,
  `receiver` varchar(30) DEFAULT NULL,
  `sent_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `adviser_id` int DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `adviserschatlog`;');
    }
};
