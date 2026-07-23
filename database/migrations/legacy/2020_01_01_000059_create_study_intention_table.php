<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `study_intention`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `study_intention`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `study_intention` (
  `id` int NOT NULL AUTO_INCREMENT,
  `staff_no` varchar(20) DEFAULT NULL,
  `high_edu` text,
  `study_leave` varchar(40) DEFAULT NULL,
  `int_prog` text,
  `study_place` text,
  `date_commence` date DEFAULT NULL,
  `prog_duration` varchar(15) DEFAULT NULL,
  `prog_type` varchar(80) DEFAULT NULL,
  `study_mode` varchar(80) DEFAULT NULL,
  `sponsor_kind` text,
  `other_scholarship` varchar(80) DEFAULT NULL,
  `prog_relevance` text,
  `signed` varchar(8) DEFAULT NULL,
  `sub_date` date DEFAULT NULL,
  `appstatus` tinyint DEFAULT '0',
  `stage_status` tinyint DEFAULT '0',
  `activity_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `addedby` varchar(15) DEFAULT NULL,
  `edu_type` tinyint DEFAULT '0',
  `prog_details` text,
  `end_date` date DEFAULT NULL,
  `remarks` varchar(100) DEFAULT NULL,
  `remark_reason` text,
  `other_study_mode` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `study_intention`;');
    }
};
