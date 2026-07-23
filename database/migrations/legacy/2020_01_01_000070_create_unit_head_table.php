<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `unit_head`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `unit_head`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `unit_head` (
  `id` int NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `staff_no` int DEFAULT NULL COMMENT 'Staff No.',
  `unit_id` int DEFAULT NULL COMMENT 'Unit ID',
  `start_date` date DEFAULT NULL COMMENT 'Official Start',
  `end_date` date DEFAULT NULL COMMENT 'Office Expiry',
  `current` enum('0','1') DEFAULT NULL COMMENT 'Current Head of Unit',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COMMENT='Heads of Units & Sections';
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `unit_head`;');
    }
};
