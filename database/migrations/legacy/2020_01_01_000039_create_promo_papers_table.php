<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `promo_papers`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `promo_papers`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `promo_papers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `staff_no` varchar(10) DEFAULT NULL,
  `promo_id` int DEFAULT NULL,
  `link` varchar(200) DEFAULT NULL,
  `title` varchar(200) DEFAULT NULL,
  `file` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `type` tinyint DEFAULT '0',
  `status` tinyint DEFAULT '0',
  `date_submitted` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `unique_num` varchar(80) DEFAULT NULL,
  `deleted` tinyint DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2695 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `promo_papers`;');
    }
};
