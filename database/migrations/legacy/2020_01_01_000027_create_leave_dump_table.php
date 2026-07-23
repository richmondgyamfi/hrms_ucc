<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `leave_dump`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `leave_dump`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `leave_dump` (
  `id` int NOT NULL AUTO_INCREMENT COMMENT 'Identification',
  `type_id` int DEFAULT NULL COMMENT 'Leave Type',
  `start_date` date DEFAULT NULL COMMENT 'Date of Leave Start',
  `end_date` date DEFAULT NULL COMMENT 'Date of Leave Completion',
  `applied_date` date DEFAULT NULL COMMENT 'Date Applied',
  `resume_date` date DEFAULT NULL COMMENT 'Date of Resumption',
  `entitlement` int DEFAULT NULL COMMENT 'Entitlement of Leave Per Year',
  `approved_days` int DEFAULT NULL COMMENT 'Days Approved',
  `doc` text COMMENT 'Certificate or Proof of Leave',
  `exam_plan` text COMMENT 'Exam Leave Off-Days plan',
  `staff_no` int DEFAULT NULL COMMENT 'Staff Number',
  `status` enum('STAFF-PENDING','HEAD-PENDING','HEAD-REJECTED','HR-PENDING','HR-REJECTED','GRANTED','ENDED','CANCELLED') DEFAULT 'HEAD-PENDING',
  `relieved_by` int DEFAULT NULL COMMENT 'Staff Number of Replacement',
  `emergency_note` text COMMENT 'Emergency Notice and Address',
  `emergency_contact` int(10) unsigned zerofill DEFAULT NULL COMMENT 'Emergency contact Number',
  `apply_note` text COMMENT 'Leave Application Letter or Note',
  `head_endorse` int DEFAULT NULL COMMENT 'Unit Head Staff Number',
  `head_date` date DEFAULT NULL COMMENT 'Date of Head Endorsement',
  `head_remark` text,
  `hr_endorse` int DEFAULT NULL COMMENT 'HR Head Endorsement (Staff Number only)',
  `hr_date` date DEFAULT NULL COMMENT 'HR Head endorsement date',
  `hr_remark` text,
  `flag_resumed` int DEFAULT '0' COMMENT 'Resumption Status (Reported to duties)',
  `auto_end` tinyint DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13705 DEFAULT CHARSET=latin1 COMMENT='Leave Application ';
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `leave_dump`;');
    }
};
