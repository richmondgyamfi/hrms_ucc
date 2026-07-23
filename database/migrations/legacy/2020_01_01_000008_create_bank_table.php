<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `bank`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `bank`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `bank` (
  `id` int NOT NULL AUTO_INCREMENT,
  `staff_no` int DEFAULT NULL COMMENT 'Staff Number',
  `account_no` varchar(150) DEFAULT NULL COMMENT 'Account Number',
  `account_name` varchar(350) DEFAULT NULL COMMENT 'Account Name',
  `account_branch` varchar(150) DEFAULT NULL COMMENT 'Account Branch',
  `bank_name` varchar(255) DEFAULT NULL COMMENT 'Name of Bank',
  `date_added` date DEFAULT NULL COMMENT 'Date Added',
  `active` enum('0','1') NOT NULL DEFAULT '0' COMMENT 'Default Bank Account',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=591 DEFAULT CHARSET=latin1 COMMENT='Bank Accounts of Staff';
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `bank`;');
    }
};
