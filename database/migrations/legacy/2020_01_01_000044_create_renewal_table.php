<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `renewal`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `renewal`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `renewal` (
  `id` int NOT NULL AUTO_INCREMENT,
  `promo_id` int DEFAULT NULL COMMENT 'Promotion or Appointment ID',
  `staff_no` int DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `renewal_period` int DEFAULT NULL,
  `new_pubs_hist` varchar(255) DEFAULT NULL COMMENT 'IDs of Publication Docs for Renewal',
  `duties` text COMMENT 'Duties on Renewal of Contract',
  `extras` text COMMENT 'Other Relevant Information for Renewal',
  `applied_date` date DEFAULT NULL,
  `hr_approved` enum('0','1','2') DEFAULT NULL COMMENT 'HR Director Approval (0-PENDING,1-APPROVED,2-DECLINED)',
  `active` enum('0','1') DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=75 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `renewal`;');
    }
};
