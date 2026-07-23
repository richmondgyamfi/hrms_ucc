<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `scale`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `scale`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `scale` (
  `id` int NOT NULL AUTO_INCREMENT,
  `grade` varchar(50) DEFAULT NULL COMMENT 'Grade title',
  `notch` int NOT NULL DEFAULT '1' COMMENT 'Current Step/Notch',
  `level` enum('L','H','AH') DEFAULT NULL,
  `grade_num` int DEFAULT NULL,
  `notch_amount` float DEFAULT '0' COMMENT 'Notch Amount',
  `staff_group` enum('JS','SS','SM') DEFAULT NULL COMMENT 'Related Group',
  `active` enum('0','1') NOT NULL DEFAULT '1' COMMENT 'Activate Scale',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2724 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `scale`;');
    }
};
