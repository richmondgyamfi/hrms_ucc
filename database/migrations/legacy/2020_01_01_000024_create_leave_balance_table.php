<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `leave_balance`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `leave_balance`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `leave_balance` (
  `id` int NOT NULL AUTO_INCREMENT,
  `staff_no` int NOT NULL,
  `weight` int NOT NULL,
  `history` text,
  `year` year NOT NULL,
  `flag_used` enum('0','1') NOT NULL DEFAULT '0',
  `active` enum('0','1') NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2563 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `leave_balance`;');
    }
};
