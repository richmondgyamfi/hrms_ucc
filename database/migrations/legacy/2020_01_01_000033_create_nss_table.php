<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `nss`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `nss`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `nss` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nss_no` varchar(40) DEFAULT NULL,
  `fname` varchar(255) DEFAULT NULL,
  `mname` varchar(255) DEFAULT NULL,
  `lname` varchar(255) DEFAULT NULL,
  `photo` text,
  `dob` date DEFAULT NULL,
  `gender` enum('M','F') DEFAULT NULL,
  `address` text,
  `mobile` varchar(11) DEFAULT NULL,
  `email` varchar(355) DEFAULT NULL,
  `hometown` varchar(300) DEFAULT NULL,
  `emergency_contact` text,
  `unit_id` int DEFAULT NULL,
  `token` text,
  `secret_pin` int DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `nss_form` text,
  `ucc_cert` text,
  `active` enum('0','1') DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nss_no` (`nss_no`),
  UNIQUE KEY `nss_no_2` (`nss_no`)
) ENGINE=InnoDB AUTO_INCREMENT=2157 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `nss`;');
    }
};
