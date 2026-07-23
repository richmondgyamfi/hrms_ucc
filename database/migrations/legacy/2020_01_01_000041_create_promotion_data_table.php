<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Legacy table `promotion_data`, reproduced verbatim from the production dump.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `promotion_data`;');
        DB::unprepared(<<<'LEGACYDDL'
CREATE TABLE `promotion_data` (
  `id` int NOT NULL AUTO_INCREMENT,
  `promo_id` int DEFAULT NULL,
  `apply_type` tinyint DEFAULT NULL,
  `promo_comments` varchar(50) DEFAULT NULL,
  `dept` varchar(100) DEFAULT NULL,
  `college` varchar(100) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `tel` varchar(20) DEFAULT NULL,
  `present_rank` varchar(150) DEFAULT NULL,
  `pr_edate` varchar(20) DEFAULT NULL,
  `present_rank_ifany` varchar(150) DEFAULT NULL,
  `pp_edate` varchar(20) DEFAULT NULL,
  `first_degree_details` text,
  `pg_degree_details` text,
  `prizes_grant_award` text,
  `previous_post_duties` text,
  `teaching_duties_experience` text,
  `conference_seminars_etc` text,
  `publications_for_previous_promotion` text,
  `new_publication_submitted` text,
  `professional_membership_bodies` text,
  `other_relevant_info` text,
  `sub_date` varchar(20) DEFAULT NULL,
  `fullname` varchar(150) DEFAULT NULL,
  `staff_no` varchar(10) DEFAULT NULL,
  `paper_title` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `signature` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `app_letter` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `app_cv` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `papers` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `status` tinyint DEFAULT '0',
  `area_specialization` text,
  `research_major_projects` text,
  `other_qualification` text,
  `stud_appraisal` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=246 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
LEGACYDDL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE IF EXISTS `promotion_data`;');
    }
};
