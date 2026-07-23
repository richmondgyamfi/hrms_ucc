<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `staff`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `staff`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `staff` (
  `id` int NOT NULL AUTO_INCREMENT COMMENT 'Identificaton',
  `staff_no` int NOT NULL COMMENT 'Staff Number',
  `title` varchar(100) DEFAULT NULL,
  `fname` varchar(100) DEFAULT NULL COMMENT 'First Name',
  `mname` varchar(150) DEFAULT NULL COMMENT 'Middle Name(s)',
  `lname` varchar(100) DEFAULT NULL COMMENT 'Last Name',
  `dob` date DEFAULT NULL COMMENT 'Date of Birth',
  `phone` varchar(15) DEFAULT NULL COMMENT 'Mobile Number',
  `email` varchar(150) DEFAULT NULL COMMENT 'E-mail Address',
  `address` varchar(255) DEFAULT NULL COMMENT 'Residential Address',
  `paddress` text COMMENT 'Permanent Address',
  `emergency_contact` text COMMENT 'Emergency Contact & Address',
  `mstatus` enum('SINGLE','MARRIED','SEPARATED','WIDOW','DIVORCED','NONE') DEFAULT NULL,
  `religion` varchar(255) DEFAULT NULL,
  `gender` enum('M','F') DEFAULT NULL COMMENT 'Gender',
  `photo` text COMMENT 'Photo of Applicant',
  `hometown` varchar(100) DEFAULT NULL COMMENT 'Hometown',
  `birth_place` varchar(100) DEFAULT NULL COMMENT 'Place of Birth',
  `district` varchar(100) DEFAULT NULL COMMENT 'District',
  `region` varchar(100) DEFAULT NULL COMMENT 'Region',
  `country` varchar(50) DEFAULT NULL COMMENT 'Country of Birth',
  `ssnit` varchar(25) DEFAULT NULL COMMENT 'SSNIT NUMBER',
  `ucc_mail` varchar(255) DEFAULT NULL COMMENT 'Mail ID for UCC Domain',
  `unit_id` int DEFAULT NULL COMMENT 'Affliated Unit',
  `p_unit_id` int DEFAULT NULL COMMENT 'Primary Unit Assigned',
  `job_id` int DEFAULT NULL COMMENT 'Assigned Job Info',
  `scale_id` int DEFAULT NULL COMMENT 'Salary Scale Assigned',
  `bank_id` int DEFAULT NULL COMMENT 'Default Bank Account ID of Staff',
  `promo_id` int DEFAULT NULL,
  `first_appoint_date` date DEFAULT NULL,
  `appoint_date` date DEFAULT NULL COMMENT 'Date of First Appointment Letter ID',
  `assume_date` date DEFAULT NULL COMMENT 'Date of Assumption',
  `confirm_date` date DEFAULT NULL COMMENT 'Date of Confirmation',
  `probation` int DEFAULT NULL COMMENT 'Probation Period in years',
  `staff_group` enum('SM','SS','JS') DEFAULT NULL COMMENT 'Staff Group',
  `staff_status` varchar(50) DEFAULT NULL COMMENT 'Employment Status',
  `exit_remark` text COMMENT 'Exit Remarks and Notices',
  `exit_date` date DEFAULT NULL,
  `flag_delete` int DEFAULT '0',
  `flag_leave` int DEFAULT '0' COMMENT 'Staff On-Leave [0=not onleave, 1 = on-leave, 2 = on relief duty]',
  `flag_leave_lock` int DEFAULT '0' COMMENT 'pply New Leave? [0=yes,1=no]',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Timestamp of record created',
  `updated_at` datetime DEFAULT NULL,
  `ghcard_no` varchar(25) DEFAULT NULL,
  `ghana_card_no` varchar(30) DEFAULT NULL,
  `title_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `staff_no` (`staff_no`)
) ENGINE=InnoDB AUTO_INCREMENT=40000 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `staff`;');
    }
};
