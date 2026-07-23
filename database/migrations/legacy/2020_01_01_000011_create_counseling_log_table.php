<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `counseling_log`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `counseling_log`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `counseling_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reassigned_to` varchar(50) DEFAULT NULL,
  `cid` int DEFAULT NULL,
  `comments` text,
  `state` tinyint DEFAULT '0',
  `sub_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `counseling_log`;');
    }
};
