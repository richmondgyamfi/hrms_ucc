<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `leave_type`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `leave_type`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `leave_type` (
  `id` int NOT NULL AUTO_INCREMENT COMMENT 'Identification',
  `title` varchar(255) DEFAULT NULL COMMENT 'Title of Leave',
  `desc` text COMMENT 'Description of Leave',
  `active` int NOT NULL DEFAULT '1' COMMENT 'Enabled',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1 COMMENT='Categories of Leave ';
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `leave_type`;');
    }
};
