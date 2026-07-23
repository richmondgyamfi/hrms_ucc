<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `session`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `session`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `session` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `ip` varchar(20) DEFAULT '' COMMENT 'IP  or Domain',
  `app_name` varchar(50) DEFAULT NULL COMMENT 'Initializing App',
  `token` varchar(50) DEFAULT NULL COMMENT 'Token',
  `authenticated` enum('0','1') DEFAULT NULL COMMENT 'Authenticated',
  `data` text COMMENT 'Session Data',
  `ttl` int DEFAULT NULL COMMENT 'Time to Live or Expiry time in seconds',
  `user` int DEFAULT NULL COMMENT 'Requesting Staff',
  `created_at` timestamp NULL DEFAULT NULL COMMENT 'Initialization Time',
  `updated_at` timestamp NULL DEFAULT NULL COMMENT 'Update Time',
  `active` enum('0','1') DEFAULT NULL COMMENT 'Session validity',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=169 DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `session`;');
    }
};
