<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `transfer_request`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `transfer_request`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `transfer_request` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `staff_no` int DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `to_unit` int DEFAULT NULL,
  `reason` text,
  `remark` text,
  `transfer_id` int DEFAULT NULL,
  `transfer_status` enum('APPROVED','REJECTED','PENDING') DEFAULT 'PENDING',
  `applied_date` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `transfer_request`;');
    }
};
