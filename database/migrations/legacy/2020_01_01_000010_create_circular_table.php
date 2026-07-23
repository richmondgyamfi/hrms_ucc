<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `circular`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `circular`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `circular` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `letter_no` varchar(100) DEFAULT NULL,
  `subject` text,
  `message` text,
  `sms_note` text,
  `attachment` varchar(500) DEFAULT NULL,
  `cat_staff_no` text COMMENT 'Applied Individual Staff',
  `cat_job_id` text COMMENT 'Applied Job designation',
  `cat_unit_id` text COMMENT 'Applied Unit',
  `cat_unit_status` enum('HOD','ALL') DEFAULT NULL COMMENT 'Applied Unit members category',
  `cat_staff_group` text COMMENT 'Applied Staff category',
  `send_sms` int DEFAULT '1',
  `status` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb3;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `circular`;');
    }
};
