<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `promotion_request`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `promotion_request`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `promotion_request` (
  `id` int NOT NULL AUTO_INCREMENT,
  `staff_no` int DEFAULT NULL,
  `special_areas` text COMMENT 'Areas of Specialization',
  `experience` text,
  `justification` text COMMENT 'Justification for Appointment/Promotion',
  `duties` text COMMENT 'Duties Performed in Previous Appointment',
  `papers` text,
  `old_pubs` text COMMENT 'Publications submitted for previous Appointment',
  `old_pubs_hist` varchar(255) DEFAULT NULL COMMENT 'IDs of Publication Docs for Previous Appointment',
  `new_pubs` text COMMENT 'Publications submitted for New Promotion',
  `new_pubs_hist` varchar(255) DEFAULT NULL COMMENT 'IDs of Publication Docs for New Promotion',
  `memgroups` text COMMENT 'Membership of Professional Bodies',
  `extras` text COMMENT 'Other Relevant Information for promotion',
  `cv` int DEFAULT NULL COMMENT 'ID of CV Doc for promotion',
  `assess_knowledge` text COMMENT 'Assessment on Knowledge of Job',
  `assess_organise` text COMMENT 'Assessment on Ability to Organise',
  `assess_creativity` text COMMENT 'Assessment on creativity',
  `assess_leadership` text COMMENT 'leadership Ability',
  `assess_dependabilty` text COMMENT 'Assessment on Dependability on carrying out assignment',
  `assess_punctuality` text COMMENT 'Assessment on Punctuality at work',
  `assess_skill` text COMMENT 'Assessment on Skill and efficiency at work',
  `assess_relation` text COMMENT 'Assessment on Interpersonal Relations',
  `head_allow` enum('0','1') DEFAULT NULL COMMENT 'Recommend Applicant for Promotion',
  `head_recommend` text COMMENT 'Reasons for Recommendations or not',
  `head_impressions` text COMMENT 'General Impressions on Applicant',
  `head_staff_no` int DEFAULT NULL COMMENT 'Staff Number of Head of Unit',
  `apply_date` date DEFAULT NULL COMMENT 'Application Date',
  `hr_approved` enum('0','1','2') DEFAULT NULL COMMENT 'HR Director Approval (0-PENDING,1-APPROVED,2-DECLINED)',
  `remark` text COMMENT 'Current Appointment',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `promotion_request`;');
    }
};
