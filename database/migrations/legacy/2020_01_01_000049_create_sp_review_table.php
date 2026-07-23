<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `sp_review`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `sp_review`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `sp_review` (
  `id` int NOT NULL AUTO_INCREMENT,
  `objectives_id` int DEFAULT NULL,
  `opportunities` text,
  `challenges` text,
  `action_taken` text,
  `remarks` text,
  `r_status` varchar(100) DEFAULT NULL,
  `activity_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `sp_review`;');
    }
};
