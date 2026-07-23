<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `leave_weight`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `leave_weight`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `leave_weight` (
  `id` int NOT NULL AUTO_INCREMENT COMMENT 'Identification',
  `type_id` int DEFAULT NULL COMMENT 'Leave Type',
  `group` enum('JS','SS','SM') DEFAULT NULL COMMENT 'Staff Group or Domain',
  `jobs` varchar(355) DEFAULT NULL COMMENT 'Affected designation or job roles ( job_id,job_id)',
  `weight` int NOT NULL DEFAULT '0' COMMENT 'Days entitled',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=latin1 COMMENT='Leave Entitlements';
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `leave_weight`;');
    }
};
