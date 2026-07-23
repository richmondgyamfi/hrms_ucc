<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `user_roles`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `user_roles`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `user_roles` (
  `role` varchar(2) NOT NULL COMMENT 'Roles ID',
  `desc` varchar(255) DEFAULT NULL COMMENT 'Role Description',
  PRIMARY KEY (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COMMENT='User Privileges and Roles';
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `user_roles`;');
    }
};
