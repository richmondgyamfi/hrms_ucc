<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `certificate`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `certificate`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `certificate` (
  `id` int NOT NULL AUTO_INCREMENT COMMENT 'Identification',
  `staff_no` int DEFAULT NULL COMMENT 'Staff Number',
  `institution` varchar(355) DEFAULT NULL COMMENT 'Name of Awarding Institution',
  `qualify` text COMMENT 'Specialization',
  `specialize` text COMMENT 'Specialization',
  `cert_title` varchar(255) DEFAULT NULL COMMENT 'Certificate Title',
  `cert_rate` varchar(255) DEFAULT NULL COMMENT 'Certificate weight or Type',
  `verified` enum('0','1') NOT NULL DEFAULT '0' COMMENT 'Verification of Certificate',
  `path` text COMMENT 'Location of File',
  `start_date` date DEFAULT NULL COMMENT 'Start date of Certificate Program',
  `end_date` date DEFAULT NULL COMMENT 'Expected Date of Completion of Program',
  `graduated` enum('0','1') NOT NULL DEFAULT '0' COMMENT 'Graduated Status',
  `grad_date` date DEFAULT NULL COMMENT 'Date of Graduation',
  `active` enum('0','1') DEFAULT '1' COMMENT 'Active Status',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5888 DEFAULT CHARSET=latin1 COMMENT='Staff Academic Qualification';
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `certificate`;');
    }
};
