<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `disciplinary`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `disciplinary`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `disciplinary` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `staff_no` int DEFAULT NULL,
  `reason` text,
  `remark` text,
  `action_type` varchar(70) DEFAULT NULL,
  `issue_date` date DEFAULT NULL,
  `active` enum('0','1') DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `disciplinary`;');
    }
};
