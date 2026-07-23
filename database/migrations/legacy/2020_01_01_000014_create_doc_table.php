<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `doc`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `doc`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `doc` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL COMMENT 'Title of Document being uploaded',
  `path` text COMMENT 'Path of Document',
  `staff_no` int DEFAULT NULL COMMENT 'Staff Number of Applicant',
  `category` varchar(255) DEFAULT NULL COMMENT 'Category of Document (''BIRTH'',''MARITAL'',''CV'',''MEDICAL'')',
  `default` int DEFAULT NULL COMMENT 'Default',
  `active` enum('0','1') NOT NULL COMMENT 'Enabled',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `doc`;');
    }
};
