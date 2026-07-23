<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `share`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `share`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `share` (
  `share_id` int NOT NULL AUTO_INCREMENT,
  `shared_by` int(11) unsigned zerofill NOT NULL,
  `shared_to` int(11) unsigned zerofill NOT NULL,
  `file_shared` int(11) unsigned zerofill NOT NULL,
  `expiry` date NOT NULL,
  `status` tinyint(1) NOT NULL,
  `date_shared` date NOT NULL,
  PRIMARY KEY (`share_id`),
  KEY `file_shared` (`file_shared`),
  KEY `shared_by` (`shared_by`),
  KEY `shared_to` (`shared_to`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `share`;');
    }
};
