<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `aux_staff`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `aux_staff`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `aux_staff` (
  `id` int(4) unsigned zerofill NOT NULL AUTO_INCREMENT,
  `appt_no` varchar(20) DEFAULT NULL,
  `imported_name` varchar(100) DEFAULT NULL,
  `title` varchar(5) DEFAULT NULL,
  `lname` varchar(80) DEFAULT NULL,
  `fname` varchar(80) DEFAULT NULL,
  `mname` varchar(255) DEFAULT NULL,
  `gender` enum('M','F') DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `address` varchar(80) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `status_id` int DEFAULT NULL,
  `deptid` int DEFAULT NULL,
  `designation` varchar(80) DEFAULT NULL,
  `unit_id` int DEFAULT NULL,
  `job_id` int DEFAULT NULL,
  `promo_id` int DEFAULT NULL,
  `sso_mail` varchar(350) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `is_member` int DEFAULT '0',
  `ucc_no` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=128 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `aux_staff`;');
    }
};
