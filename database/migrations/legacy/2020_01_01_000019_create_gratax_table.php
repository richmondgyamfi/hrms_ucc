<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `gratax`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `gratax`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `gratax` (
  `EmployeeNumber` varchar(255) DEFAULT NULL,
  `TheYear` varchar(255) DEFAULT NULL,
  `TheMonth` varchar(255) DEFAULT NULL,
  `BasicSalary` varchar(255) DEFAULT NULL,
  `TaxableAllowance` varchar(255) DEFAULT NULL,
  `NonTaxableAllowance` varchar(255) DEFAULT NULL,
  `gross` varchar(255) DEFAULT NULL,
  `TaxRelief` varchar(255) DEFAULT NULL,
  `ssr` varchar(255) DEFAULT NULL,
  `Taxable_Emol` varchar(255) DEFAULT NULL,
  `IRSTax` varchar(255) DEFAULT NULL,
  `EmployeeName` varchar(255) DEFAULT NULL,
  `SSN` varchar(255) DEFAULT NULL,
  `JobTitle` varchar(255) DEFAULT NULL,
  `id` int NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`id`),
  KEY `graindex` (`EmployeeNumber`,`TheMonth`,`TheYear`)
) ENGINE=InnoDB AUTO_INCREMENT=456266 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `gratax`;');
    }
};
