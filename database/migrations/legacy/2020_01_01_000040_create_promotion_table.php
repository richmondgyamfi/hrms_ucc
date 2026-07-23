<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `promotion`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `promotion`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `promotion` (
  `id` int NOT NULL AUTO_INCREMENT,
  `staff_no` int DEFAULT NULL,
  `job_id` int DEFAULT NULL,
  `unit_id` int DEFAULT NULL COMMENT 'Unit of New Designation',
  `scale_id` int DEFAULT NULL COMMENT 'Salary Grade',
  `staff_group` enum('JS','SS','SM') DEFAULT NULL,
  `appoint_date` date DEFAULT NULL COMMENT 'Appointment Date or Assumption Date',
  `confirm_date` date DEFAULT NULL COMMENT 'Date of Confirmation',
  `probation` int DEFAULT NULL,
  `promod_id` int DEFAULT NULL COMMENT 'Promotion Data ID',
  `renew_id` int DEFAULT NULL,
  `postretire_id` int DEFAULT NULL,
  `mentor_id` int DEFAULT NULL,
  `apply_type` enum('APPOINTMENT','PROMOTION') DEFAULT NULL COMMENT 'Application Type (APPOINTMENT or PROMOTION)',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8709 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `promotion`;');
    }
};
