<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `file`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `file`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `file` (
  `file_id` int(11) unsigned zerofill NOT NULL AUTO_INCREMENT,
  `folder_id` int(11) unsigned zerofill NOT NULL,
  `admin_id` int(11) unsigned zerofill NOT NULL,
  `file_title` varchar(20) NOT NULL,
  `file_ref` varchar(20) NOT NULL,
  `file_desc` text NOT NULL,
  `file_link` text NOT NULL,
  `date_on_file` date NOT NULL,
  `date_created` date NOT NULL,
  `date_modified` date NOT NULL,
  PRIMARY KEY (`file_id`),
  KEY `admin_id` (`admin_id`),
  KEY `folder_id` (`folder_id`)
) ENGINE=InnoDB AUTO_INCREMENT=74 DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `file`;');
    }
};
