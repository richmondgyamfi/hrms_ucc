<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `leave_exclude`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `leave_exclude`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `leave_exclude` (
  `id` int NOT NULL AUTO_INCREMENT COMMENT 'Identification',
  `holiday` date DEFAULT NULL COMMENT 'Holiday to exclude from working days',
  `desc` varchar(355) DEFAULT NULL COMMENT 'Description of Holiday',
  `year` year DEFAULT NULL COMMENT 'Assigned Year',
  `category` enum('FESTIVE','PUBLIC','BREAK') DEFAULT NULL,
  `active` int NOT NULL DEFAULT '1' COMMENT 'Enabled',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=118 DEFAULT CHARSET=latin1 COMMENT='Exclusions & Holidays';
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `leave_exclude`;');
    }
};
