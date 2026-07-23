<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `counselors`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `counselors`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `counselors` (
  `id` int NOT NULL AUTO_INCREMENT,
  `council_needed` varchar(80) DEFAULT NULL,
  `phone_no` varchar(20) DEFAULT NULL,
  `email` text,
  `studid` varchar(50) DEFAULT NULL,
  `comments` text,
  `received_by` varchar(20) DEFAULT NULL,
  `status` tinyint DEFAULT '0',
  `sub_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `counselors`;');
    }
};
