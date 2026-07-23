<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `promo_activities`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `promo_activities`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `promo_activities` (
  `activity_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `unit_id` int DEFAULT NULL,
  `promotion_id` int DEFAULT NULL,
  `stage_activity` text,
  `comments` text,
  `promo_status` tinyint(1) DEFAULT '0',
  `activity` tinyint(1) DEFAULT '0',
  `activity_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `type` tinyint DEFAULT '0',
  `stage_file` text,
  `updatedpapers` text,
  `updatedcv` text,
  `returned` tinyint DEFAULT '0',
  `updatedform` text,
  PRIMARY KEY (`activity_id`)
) ENGINE=InnoDB AUTO_INCREMENT=1511 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `promo_activities`;');
    }
};
