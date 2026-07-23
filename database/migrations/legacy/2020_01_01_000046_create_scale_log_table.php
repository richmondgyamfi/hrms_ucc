<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `scale_log`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `scale_log`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `scale_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `new_scale_id` varchar(255) DEFAULT NULL,
  `old_scale_id` varchar(255) DEFAULT NULL,
  `promo_id` int DEFAULT NULL COMMENT 'Appointment/Promotion ID',
  `staff_no` int DEFAULT NULL,
  `issuer` int DEFAULT NULL,
  `issue_date` date DEFAULT NULL,
  `remark` text,
  `action_trigger` enum('PROMOTION','APPOINTMENT','INCREMENT') DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `scale_log`;');
    }
};
