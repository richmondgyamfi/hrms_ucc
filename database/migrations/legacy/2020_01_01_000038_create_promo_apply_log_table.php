<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `promo_apply_log`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `promo_apply_log`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `promo_apply_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `promo_id` int DEFAULT NULL,
  `staff_no` varchar(20) DEFAULT NULL,
  `activity_done` text,
  `activity_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=85 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `promo_apply_log`;');
    }
};
