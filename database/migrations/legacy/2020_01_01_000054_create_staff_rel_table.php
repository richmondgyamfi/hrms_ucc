<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `staff_rel`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `staff_rel`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `staff_rel` (
  `id` int NOT NULL AUTO_INCREMENT,
  `staff_no` int NOT NULL COMMENT 'Staff Number ',
  `fname` varchar(255) DEFAULT NULL COMMENT 'First Name',
  `mname` varchar(255) DEFAULT NULL COMMENT 'Middle Name(s)',
  `lname` varchar(255) DEFAULT NULL COMMENT 'Last Name',
  `dob` date DEFAULT NULL COMMENT 'Date of Birth',
  `code` varchar(20) DEFAULT NULL COMMENT 'Unique Code',
  `gender` enum('M','F') DEFAULT NULL COMMENT 'Gender',
  `photo` varchar(255) DEFAULT NULL COMMENT 'Image Path',
  `path` varchar(300) DEFAULT NULL COMMENT 'Birth Certificate & Document',
  `hometown` varchar(150) DEFAULT NULL COMMENT 'Home Town ',
  `phone` int(10) unsigned zerofill DEFAULT NULL COMMENT 'Contact of Relative',
  `address` varchar(350) DEFAULT NULL COMMENT 'Address of Relative',
  `relation` varchar(255) DEFAULT NULL COMMENT 'Relationship to Staff',
  `kin_relation` varchar(150) DEFAULT NULL COMMENT 'Relation to Staff',
  `active` enum('0','1') DEFAULT '1' COMMENT 'Active Status',
  `kin` enum('0','1') DEFAULT NULL,
  `alive` enum('0','1') DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1038554 DEFAULT CHARSET=latin1 COMMENT='Relatives of Staff including Kins';
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `staff_rel`;');
    }
};
