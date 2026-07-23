<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `study_gurantor`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `study_gurantor`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `study_gurantor` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `study_leave_id` int DEFAULT NULL,
  `study_apply_id` int DEFAULT NULL,
  `staff_no` int DEFAULT NULL,
  `promo_id` int DEFAULT NULL,
  `approval` enum('0','1') DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `study_gurantor`;');
    }
};
