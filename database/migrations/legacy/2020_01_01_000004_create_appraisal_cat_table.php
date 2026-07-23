<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `appraisal_cat`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `appraisal_cat`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `appraisal_cat` (
  `cat_id` int NOT NULL AUTO_INCREMENT,
  `cat_name` text,
  `which_staff` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`cat_id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `appraisal_cat`;');
    }
};
