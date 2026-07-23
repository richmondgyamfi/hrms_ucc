<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `tndstudy_activities`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `tndstudy_activities`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `tndstudy_activities` (
  `id` int NOT NULL AUTO_INCREMENT,
  `unit_id` varchar(10) DEFAULT NULL,
  `user_id` varchar(20) DEFAULT NULL,
  `studyform_id` int DEFAULT NULL,
  `stage_activity` varchar(20) DEFAULT NULL,
  `comments` text,
  `promo_status` tinyint DEFAULT '0',
  `activity` varchar(25) DEFAULT 'null',
  `activity_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `tndstudy_activities`;');
    }
};
