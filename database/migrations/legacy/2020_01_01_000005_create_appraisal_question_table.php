<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `appraisal_question`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `appraisal_question`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `appraisal_question` (
  `question_id` int NOT NULL AUTO_INCREMENT,
  `question` text,
  `cat_id` int DEFAULT NULL,
  `which_staff` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`question_id`)
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `appraisal_question`;');
    }
};
