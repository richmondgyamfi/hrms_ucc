<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `staff_self_appraisal`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `staff_self_appraisal`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `staff_self_appraisal` (
  `app_self_id` int NOT NULL AUTO_INCREMENT,
  `staff_no` int DEFAULT NULL,
  `supervisor_name` varchar(150) DEFAULT NULL,
  `supervisors_rank` varchar(100) DEFAULT NULL,
  `yr_onreview` varchar(100) DEFAULT NULL,
  `accomplishments` text,
  `barriers_challenges` text,
  `barriers_challenges_goal` text,
  `strength_improvement` text,
  `new_knowledge` text,
  `other_information` text,
  `sup_signed` varchar(50) DEFAULT NULL,
  `emp_signed` varchar(25) DEFAULT NULL,
  `app_status` tinyint DEFAULT '0',
  `activity_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`app_self_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `staff_self_appraisal`;');
    }
};
