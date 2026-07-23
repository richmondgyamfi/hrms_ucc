<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `filelog`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `filelog`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `filelog` (
  `lid` int NOT NULL AUTO_INCREMENT,
  `fileid` int DEFAULT NULL,
  `sender_staffno` varchar(12) DEFAULT NULL,
  `receiver_uid` varchar(12) DEFAULT NULL,
  `comments` text,
  `fileattached` text,
  `logtype` text,
  `location` text,
  `activity_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `receiver_staffno` varchar(12) DEFAULT NULL,
  PRIMARY KEY (`lid`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `filelog`;');
    }
};
