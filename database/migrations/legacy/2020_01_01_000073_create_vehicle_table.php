<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `vehicle`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `vehicle`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `vehicle` (
  `id` int NOT NULL AUTO_INCREMENT,
  `staff_no` int NOT NULL,
  `old` int DEFAULT NULL,
  `new` int DEFAULT NULL,
  `type` enum('CAR','MOTO','BIKE') DEFAULT NULL,
  `maker` varchar(255) DEFAULT NULL,
  `model` varchar(255) DEFAULT NULL,
  `reg_no` varchar(255) DEFAULT NULL,
  `chassis_no` varchar(255) DEFAULT NULL,
  `engine_cc` varchar(255) DEFAULT NULL,
  `desc` varchar(355) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL,
  `reg_date` date DEFAULT NULL,
  `owner_changed` enum('0','1') DEFAULT NULL,
  `active` enum('0','1') DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `vehicle`;');
    }
};
