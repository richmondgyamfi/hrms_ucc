<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `user`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `user`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `user` (
  `id` int NOT NULL AUTO_INCREMENT COMMENT 'Identification',
  `role` varchar(255) DEFAULT NULL COMMENT 'User Roles [ 1 = Super Admin , 2 = Administrator, 3 = Registrar, 4 = Dep. Registrar, 5 = Head of Unit , 6 = Moderator, 7 = Staff ]',
  `roles` varchar(255) DEFAULT NULL COMMENT 'All Privileges Assigned to User',
  `staff_no` int NOT NULL,
  `username` varchar(100) DEFAULT NULL COMMENT 'Username',
  `password` varchar(150) DEFAULT NULL COMMENT 'Password',
  `active` enum('0','1') NOT NULL DEFAULT '1' COMMENT 'Active status',
  `hq_access` tinyint DEFAULT '0',
  `hq_password` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=100799 DEFAULT CHARSET=latin1 COMMENT='User Accounts';
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `user`;');
    }
};
