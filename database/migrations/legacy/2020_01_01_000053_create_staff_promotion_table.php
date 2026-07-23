<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `staff_promotion`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `staff_promotion`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `staff_promotion` (
  `promotion_id` int NOT NULL AUTO_INCREMENT,
  `staff_no` varchar(10) DEFAULT NULL,
  `position_id` int DEFAULT NULL,
  `promo_doc1` text,
  `promo_doc2` text,
  `unit_id` int DEFAULT NULL,
  `staff_group` varchar(3) DEFAULT NULL,
  `job_id` int DEFAULT NULL,
  `scale_id` int DEFAULT NULL,
  `appointed_date` date DEFAULT NULL,
  `confirm_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `probation` text,
  `stage` text,
  `assessor1` text,
  `assessor2` text,
  `assessor3` text,
  `assessor4` text,
  `assessor5` text,
  `assessor6` text,
  `promo_status` tinyint(1) DEFAULT '0',
  `stage_status` tinyint(1) DEFAULT '0',
  `activity_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `type` int DEFAULT '0',
  `returned` tinyint DEFAULT '0',
  `promo_comments` text,
  `apply_form` text,
  `app_letter` text,
  `submitted_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`promotion_id`),
  KEY `idx_promotion_id` (`promotion_id`)
) ENGINE=InnoDB AUTO_INCREMENT=394 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `staff_promotion`;');
    }
};
