<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `notification`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `notification`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `notification` (
  `id` int NOT NULL AUTO_INCREMENT,
  `parent_id` int DEFAULT NULL COMMENT 'ID of initial conversation',
  `type` varchar(255) DEFAULT NULL COMMENT 'Type of message or notification',
  `staff_no` int DEFAULT NULL COMMENT 'Staff User',
  `members` text COMMENT 'Members of notification',
  `action` varchar(255) DEFAULT '' COMMENT 'Action Performed',
  `title` varchar(600) DEFAULT '',
  `message` text COMMENT 'Description of Action',
  `attachment` text,
  `read_flag` enum('0','1') DEFAULT '0' COMMENT 'Notification Read or Seen',
  `priority` enum('1','2') DEFAULT '1' COMMENT 'Message Priority or Importance, [1 = normal, 2 = Highest]',
  `datetime` datetime DEFAULT NULL COMMENT 'Time of Action',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=35101 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `notification`;');
    }
};
