<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `job`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `job`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `job` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` text COMMENT 'Designation',
  `type` enum('ACADEMIC','NON-ACADEMIC') DEFAULT NULL COMMENT 'Job type or nature',
  `rank_years` int DEFAULT NULL,
  `upgradable` enum('0','1') DEFAULT NULL,
  `staff_group` enum('JS','SS','SM') DEFAULT NULL,
  `unit_id` int NOT NULL DEFAULT '0' COMMENT 'Assigned Unit',
  `active` enum('0','1') NOT NULL DEFAULT '1' COMMENT 'Active Status',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5491 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `job`;');
    }
};
