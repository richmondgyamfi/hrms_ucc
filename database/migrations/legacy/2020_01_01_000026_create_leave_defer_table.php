<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `leave_defer`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `leave_defer`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `leave_defer` (
  `id` int NOT NULL AUTO_INCREMENT,
  `staff_no` int NOT NULL,
  `reason` text,
  `year` year NOT NULL,
  `active` enum('0','1') NOT NULL DEFAULT '1',
  `approved_by` int DEFAULT NULL,
  `approved_status` int DEFAULT '0',
  `weight` int DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `leave_defer`;');
    }
};
