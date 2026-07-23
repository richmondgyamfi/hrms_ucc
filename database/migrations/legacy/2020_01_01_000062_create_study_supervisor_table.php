<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `study_supervisor`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `study_supervisor`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `study_supervisor` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `study_leave_id` int DEFAULT NULL,
  `name` varchar(500) DEFAULT NULL COMMENT 'Full name of Supervisor',
  `address` text COMMENT 'Address of Supervisor',
  `email` varchar(400) DEFAULT NULL COMMENT 'E-mail Address of Supervisor',
  `phone` varchar(20) DEFAULT NULL COMMENT 'Phone Number of Supervisor',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `study_supervisor`;');
    }
};
