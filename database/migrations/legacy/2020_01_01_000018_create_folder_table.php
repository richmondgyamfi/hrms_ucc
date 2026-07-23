<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `folder`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `folder`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `folder` (
  `folder_id` int(11) unsigned zerofill NOT NULL AUTO_INCREMENT,
  `folder_name` varchar(25) NOT NULL,
  `admin_id` int(11) unsigned zerofill NOT NULL,
  `date_created` date NOT NULL,
  `date_modified` date NOT NULL,
  `foldernumber` varchar(20) DEFAULT NULL,
  `discription` text,
  `unit_id` int DEFAULT NULL,
  PRIMARY KEY (`folder_id`),
  UNIQUE KEY `folder_name` (`folder_name`),
  KEY `admin_id` (`admin_id`)
) ENGINE=InnoDB AUTO_INCREMENT=67 DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `folder`;');
    }
};
