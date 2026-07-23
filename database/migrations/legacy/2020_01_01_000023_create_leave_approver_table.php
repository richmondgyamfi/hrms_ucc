<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `leave_approver`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `leave_approver`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `leave_approver` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `field` enum('unit_id','job_id','staff_no') DEFAULT NULL COMMENT 'Identifier Field',
  `value` varchar(255) DEFAULT NULL COMMENT 'Field value',
  `approver` int DEFAULT NULL COMMENT 'Approving Staff',
  `extent` int DEFAULT NULL COMMENT 'Unit Extent',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `leave_approver`;');
    }
};
