<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `establishment`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `establishment`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `establishment` (
  `id` int NOT NULL AUTO_INCREMENT,
  `unit_id` int DEFAULT NULL,
  `parent_id` int DEFAULT NULL,
  `staff_group` varchar(5) DEFAULT NULL,
  `staff_type` varchar(20) DEFAULT NULL,
  `actual_no` int DEFAULT NULL,
  `expected_no` int DEFAULT NULL,
  `difference` int DEFAULT NULL,
  `jobtitle` text,
  `job_id` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=146 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `establishment`;');
    }
};
