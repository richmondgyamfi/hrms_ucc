<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `staff_appraisal`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `staff_appraisal`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `staff_appraisal` (
  `app_id` int NOT NULL AUTO_INCREMENT,
  `staff_no` int DEFAULT NULL,
  `supervisor_name` varchar(100) DEFAULT NULL,
  `supervisors_rank` varchar(100) DEFAULT NULL,
  `yr_onreview` varchar(10) DEFAULT NULL,
  `purpose_curr_review` varchar(50) DEFAULT NULL,
  `curr_year_obj` varchar(100) DEFAULT NULL,
  `appraisal_data` text,
  `dev_needs` text,
  `overall_summary` text,
  `sup_rating` varchar(50) DEFAULT NULL,
  `emp_comments` text,
  `sup_signed` varchar(50) DEFAULT NULL,
  `app_status` tinyint DEFAULT '0',
  `emp_signed` varchar(25) DEFAULT NULL,
  `question_cat` int DEFAULT NULL,
  `question` int DEFAULT NULL,
  `reply` varchar(2) DEFAULT NULL,
  `eg` text,
  `activity_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`app_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `staff_appraisal`;');
    }
};
