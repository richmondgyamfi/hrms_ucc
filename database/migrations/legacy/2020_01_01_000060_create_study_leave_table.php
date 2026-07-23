<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `study_leave`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `study_leave`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `study_leave` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `staff_no` int DEFAULT NULL COMMENT 'Staff Number',
  `promo_id` int DEFAULT NULL COMMENT 'Appointment/Promotion ID',
  `study_type` enum('FULL','PART') DEFAULT NULL COMMENT 'Type of Study',
  `study_nature` enum('REGULAR','WEEKEND','SANDWICH','DISTANCE','ONLINE','OTHER') DEFAULT NULL COMMENT 'Nature of Study',
  `study_nature_other` varchar(255) DEFAULT NULL COMMENT 'Nature of Study Other',
  `study_program` varchar(400) DEFAULT NULL COMMENT 'Programme of Study',
  `study_institute` varchar(500) DEFAULT NULL COMMENT 'Institution of Study',
  `study_country` varchar(300) DEFAULT NULL COMMENT 'Study Country',
  `study_start` date DEFAULT NULL COMMENT 'Study start date',
  `study_end` date DEFAULT NULL COMMENT 'Study end date',
  `study_period` int DEFAULT NULL COMMENT 'Duration of Study in years',
  `study_benefits` varchar(100) DEFAULT NULL COMMENT 'Benefits Entitled',
  `study_benefit_other` varchar(500) DEFAULT NULL COMMENT 'Other Benefits',
  `study_gurantor_1` int DEFAULT NULL COMMENT 'Study Gurantor 1 Staff Number',
  `study_gurantor_2` int DEFAULT NULL COMMENT 'Study Gurantor 2 Staff Number',
  `study_supervisor_1` int DEFAULT NULL COMMENT 'Study Supervisor 1',
  `study_supervisor_2` int DEFAULT NULL COMMENT 'Study Supervisor 2',
  `study_refer_name` varchar(400) DEFAULT NULL COMMENT 'Emergency Contact Person',
  `study_refer_relation` varchar(255) DEFAULT NULL COMMENT 'Emergency Contact Relation',
  `study_refer_address` varchar(400) DEFAULT NULL COMMENT 'Emergency Contac Address',
  `study_refer_phone` int(10) unsigned zerofill DEFAULT NULL COMMENT 'Emergency Contact Phone',
  `study_refer_email` varchar(450) DEFAULT NULL COMMENT 'Emergency Contact Email Address',
  `study_cert_title` varchar(450) DEFAULT NULL COMMENT 'Certificate Title',
  `study_cert_validity` enum('AUTHENTIC','FAKE') DEFAULT NULL COMMENT 'Certificate Validity',
  `doc_path` varchar(450) DEFAULT NULL COMMENT 'Certificate Document (File)',
  `study_bond_start` date DEFAULT NULL COMMENT 'Bond Start Date or Resumption Date',
  `study_bond_end` date DEFAULT NULL COMMENT 'Bond End Date',
  `study_bond_period` int DEFAULT NULL COMMENT 'Bond Duration',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `study_leave`;');
    }
};
