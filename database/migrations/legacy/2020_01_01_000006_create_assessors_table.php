<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `assessors`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `assessors`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `assessors` (
  `assessor_id` int NOT NULL AUTO_INCREMENT,
  `fname` varchar(80) DEFAULT NULL,
  `lname` varchar(80) DEFAULT NULL,
  `address` varchar(150) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `phone_no` varchar(20) DEFAULT NULL,
  `country` varchar(80) DEFAULT NULL,
  `edu_level` varchar(80) DEFAULT NULL,
  `institution` varchar(80) DEFAULT NULL,
  `special_area` varchar(80) DEFAULT NULL,
  `active` tinyint DEFAULT '0',
  `date_added` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `added_unit_id` int DEFAULT NULL,
  PRIMARY KEY (`assessor_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `assessors`;');
    }
};
