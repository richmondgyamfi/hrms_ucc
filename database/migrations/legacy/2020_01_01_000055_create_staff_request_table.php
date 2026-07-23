<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `staff_request`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `staff_request`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `staff_request` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `staff_no` int DEFAULT NULL,
  `title` varchar(600) DEFAULT NULL,
  `description` text,
  `attachment` varchar(600) DEFAULT NULL COMMENT 'Document or letter',
  `status` varchar(100) DEFAULT NULL COMMENT 'PENDING, AWAITING_APPROVAL,RECEIVED,AWAITING_SIGNATURE,IN_OPERATION,UNDER_REVIEW,COMPLETED',
  `dhr_issuer` int DEFAULT NULL,
  `dhr_enforcer` int DEFAULT NULL,
  `dhr_channel` varchar(300) DEFAULT NULL,
  `dhr_remark` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `staff_request`;');
    }
};
