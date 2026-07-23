<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `transfer`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `transfer`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `transfer` (
  `id` int NOT NULL AUTO_INCREMENT COMMENT 'Identification',
  `staff_no` int NOT NULL DEFAULT '0' COMMENT 'Staff Number',
  `from_unit` int NOT NULL DEFAULT '0' COMMENT 'Existing Unit of Staff',
  `to_unit` int NOT NULL DEFAULT '0' COMMENT 'New Unit being Transferred',
  `transfer_date` date DEFAULT NULL COMMENT 'Date Transfered',
  `reason` text COMMENT 'Reason for Transfer Request',
  `remark` text COMMENT 'Remark & Notes on Transfer',
  `request_by` int DEFAULT NULL COMMENT 'Transfer Requested By',
  `request_date` date DEFAULT NULL COMMENT 'Date of Transfer Request',
  `approved_by` int DEFAULT NULL COMMENT 'Approved By',
  `approved_date` date DEFAULT NULL COMMENT 'Date Approved',
  `approve_status` int DEFAULT NULL,
  `flag_delete` int DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2515 DEFAULT CHARSET=latin1 COMMENT='Transfers of Staff';
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `transfer`;');
    }
};
