<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `unit_fault`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `unit_fault`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `unit_fault` (
  `id` int NOT NULL AUTO_INCREMENT COMMENT 'Unit Identification',
  `parent_flag` int DEFAULT NULL,
  `parent_id` int DEFAULT NULL COMMENT 'Unit or Section Parent',
  `short_name` text COMMENT 'Short Name of Unit ',
  `long_name` text COMMENT 'Full Name of Unit',
  `unit_code` varchar(50) DEFAULT NULL COMMENT 'Unique Code (OSSIS map)',
  `type` varchar(20) DEFAULT NULL COMMENT 'Unit Domain',
  `level` enum('1','2','3') DEFAULT NULL COMMENT 'Unit Level in Heirarchical Chain {1-College/Directorate, 2 - Faculty/Division, 3 - Department/Unit}',
  `college_id` int DEFAULT NULL,
  `faculty_id` int DEFAULT NULL,
  `dept_id` int DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL COMMENT 'Location of Unit',
  `unit_head` int DEFAULT NULL,
  `unit_subhead` int DEFAULT NULL COMMENT 'Sub divisional head',
  `unit_domains` varchar(600) DEFAULT '' COMMENT 'Domains under the Units',
  `active` enum('0','1') DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5300 DEFAULT CHARSET=latin1 COMMENT='Units of the University Community';
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `unit_fault`;');
    }
};
