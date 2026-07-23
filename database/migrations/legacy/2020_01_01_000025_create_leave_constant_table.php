<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `leave_constant`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `leave_constant`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `leave_constant` (
  `id` int NOT NULL AUTO_INCREMENT COMMENT 'Indentification',
  `weight` int NOT NULL DEFAULT '0' COMMENT 'Weight in Days',
  `type` enum('ADD','SUB') DEFAULT NULL,
  `category` enum('JS','SS','SM') DEFAULT NULL,
  `exclusion` text,
  `year` year DEFAULT NULL COMMENT 'Year assigned',
  `desc` text COMMENT 'Description of Leave constant',
  `exclude_unit` text COMMENT 'Units to exclude',
  `exclude_staff` text COMMENT 'Staff Members to exclude',
  `exclude_job` text COMMENT 'Designations to exclude',
  `active` int NOT NULL DEFAULT '1' COMMENT 'Enabled',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=latin1 COMMENT='Leave Constants';
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `leave_constant`;');
    }
};
