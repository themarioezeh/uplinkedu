-- Scholarship CMS Database Installation Script
-- Target: MySQL

-- Disable foreign key checks temporarily to allow dropping tables in any order
SET FOREIGN_KEY_CHECKS=0;

-- -----------------------------------------------------
-- Table `parents`
-- Stores information about the primary and secondary contacts (parents/guardians).
-- Each parent is uniquely identified by their primary_email.
-- -----------------------------------------------------
DROP TABLE IF EXISTS `parents`;

CREATE TABLE `parents` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `primary_contact_fn` VARCHAR(100) NOT NULL,
  `primary_contact_ln` VARCHAR(100) NOT NULL,
  `primary_email` VARCHAR(255) NOT NULL,
  `primary_contact_relationship` VARCHAR(50) NULL,
  `secondary_contact_fn` VARCHAR(100) NULL,
  `secondary_contact_ln` VARCHAR(100) NULL,
  `secondary_email` VARCHAR(255) NULL,
  `secondary_contact_relationship` VARCHAR(50) NULL,
  `mailing_street` VARCHAR(255) NULL,
  `mailing_city` VARCHAR(100) NULL,
  `mailing_state` VARCHAR(50) NULL,
  `mailing_zip` VARCHAR(20) NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `idx_primary_email_unique` (`primary_email` ASC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `scholars`
-- Stores information about each student (scholar), linked to a parent.
-- Includes their academic details and achievement flags.
-- -----------------------------------------------------
DROP TABLE IF EXISTS `scholars`;

CREATE TABLE `scholars` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `parent_id` INT NOT NULL,
  `school_name` VARCHAR(255) NOT NULL,
  `student_number` VARCHAR(50) NOT NULL,
  `scholar_fn` VARCHAR(100) NOT NULL,
  `scholar_ln` VARCHAR(100) NOT NULL,
  `grade_level` VARCHAR(10) NULL,
  `classof` INT NULL,
  `pid_hash` VARCHAR(128) NULL, -- Hashed student_number for secure URLs
  `total_earned_amount` DECIMAL(10,2) NULL DEFAULT 0.00,

  -- Achievement Flags (based on CSV columns)
  `g5_exhibition_project` BOOLEAN NULL DEFAULT FALSE,
  `g6_attendance_above_96` BOOLEAN NULL DEFAULT FALSE,
  `g6_attends_meet_teacher_night` BOOLEAN NULL DEFAULT FALSE,
  `g6_no_iss_oss` BOOLEAN NULL DEFAULT FALSE,
  `g6_meets_masters_read_staar` BOOLEAN NULL DEFAULT FALSE,
  `g6_meets_masters_math_staar` BOOLEAN NULL DEFAULT FALSE,
  `g6_participates_art_fair` BOOLEAN NULL DEFAULT FALSE,
  `g6_participates_science_fair` BOOLEAN NULL DEFAULT FALSE,
  `g7_attendance_above_96` BOOLEAN NULL DEFAULT FALSE,
  `g7_attends_learn_about_hs_nigh` BOOLEAN NULL DEFAULT FALSE,
  `g7_no_iss_oss` BOOLEAN NULL DEFAULT FALSE,
  `g7_meets_masters_read_staar` BOOLEAN NULL DEFAULT FALSE,
  `g7_meets_masters_math_staar` BOOLEAN NULL DEFAULT FALSE,
  `g7_participates_art_fair` BOOLEAN NULL DEFAULT FALSE,
  `g7_participates_science_fair` BOOLEAN NULL DEFAULT FALSE,
  `g8_attendance_above_96` BOOLEAN NULL DEFAULT FALSE,
  `g8_attends_learn_about_hs_nigh` BOOLEAN NULL DEFAULT FALSE,
  `g8_club_leader_play_sports` BOOLEAN NULL DEFAULT FALSE,
  `g8_no_iss_oss` BOOLEAN NULL DEFAULT FALSE,
  `g8_meets_masters_read_staar` BOOLEAN NULL DEFAULT FALSE,
  `g8_meets_masters_algebra1_eoc` BOOLEAN NULL DEFAULT FALSE,
  `g9_attendance_above_96` BOOLEAN NULL DEFAULT FALSE,
  `g9_attends_learn_about_dp_nigh` BOOLEAN NULL DEFAULT FALSE,
  `g9_club_leader_play_sports` BOOLEAN NULL DEFAULT FALSE,
  `g9_no_iss_oss` BOOLEAN NULL DEFAULT FALSE,
  `g9_meets_masters_english1_eoc` BOOLEAN NULL DEFAULT FALSE,
  `g9_meets_masters_biology_eoc` BOOLEAN NULL DEFAULT FALSE,
  `g9_gpa_3_5_or_higher` BOOLEAN NULL DEFAULT FALSE,
  `g9_meets_masters_algebra1_eoc` BOOLEAN NULL DEFAULT FALSE,
  `g10_personal_project` BOOLEAN NULL DEFAULT FALSE,
  `g10_attendance_above_96` BOOLEAN NULL DEFAULT FALSE,
  `g10_attends_learn_about_rtcc_n` BOOLEAN NULL DEFAULT FALSE,
  `g10_club_leader_play_sports` BOOLEAN NULL DEFAULT FALSE,
  `g10_no_iss_oss` BOOLEAN NULL DEFAULT FALSE,
  `g10_college_ready_tsia` BOOLEAN NULL DEFAULT FALSE,
  `g10_meets_masters_english2_eoc` BOOLEAN NULL DEFAULT FALSE,
  `g10_gpa_3_5_or_higher` BOOLEAN NULL DEFAULT FALSE,
  `g11_attendance_above_96` BOOLEAN NULL DEFAULT FALSE,
  `g11_attends_learn_about_rtcc_n` BOOLEAN NULL DEFAULT FALSE,
  `g11_club_leader_play_sports` BOOLEAN NULL DEFAULT FALSE,
  `g11_college_ready_tsia` BOOLEAN NULL DEFAULT FALSE,
  `g11_gpa_3_5_or_higher` BOOLEAN NULL DEFAULT FALSE,
  `g11_college_ready_act` BOOLEAN NULL DEFAULT FALSE,
  `g11_participates_sy_sum_intern` BOOLEAN NULL DEFAULT FALSE,
  `g12_extended_essay` BOOLEAN NULL DEFAULT FALSE,
  `g12_sit_2_dp_exams` BOOLEAN NULL DEFAULT FALSE,
  `g12_attendance_above_96` BOOLEAN NULL DEFAULT FALSE,
  `g12_club_leader_play_sports` BOOLEAN NULL DEFAULT FALSE,
  `g12_submit_3_college_apps` BOOLEAN NULL DEFAULT FALSE,
  `g12_submit_fafsa_tafsa` BOOLEAN NULL DEFAULT FALSE,
  `g12_college_ready_act_tsi` BOOLEAN NULL DEFAULT FALSE,
  `g12_college_ready_tsia` BOOLEAN NULL DEFAULT FALSE,
  `g12_gpa_3_5_or_higher` BOOLEAN NULL DEFAULT FALSE,

  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `idx_student_number_unique` (`student_number` ASC),
  UNIQUE INDEX `idx_pid_hash_unique` (`pid_hash` ASC),
  INDEX `idx_fk_scholars_parents` (`parent_id` ASC),
  CONSTRAINT `fk_scholars_parents`
    FOREIGN KEY (`parent_id`)
    REFERENCES `parents` (`id`)
    ON DELETE CASCADE -- If a parent is deleted, their associated scholars are also deleted.
    ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS=1;

-- ---
-- Optional: `schools` table if you want to normalize school names
-- ---
/*
DROP TABLE IF EXISTS `schools`;
CREATE TABLE `schools` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `idx_school_name_unique` (`name` ASC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- If using the `schools` table, you would modify the `scholars` table:
-- 1. Remove `school_name` VARCHAR(255) NOT NULL
-- 2. Add `school_id` INT NOT NULL
-- 3. Add a foreign key constraint for `school_id`:
--    INDEX `idx_fk_scholars_schools` (`school_id` ASC),
--    CONSTRAINT `fk_scholars_schools`
--      FOREIGN KEY (`school_id`)
--      REFERENCES `schools` (`id`)
--      ON DELETE RESTRICT -- Or SET NULL, depending on desired behavior
--      ON UPDATE NO ACTION
*/

-- ---
-- End of script
-- ---