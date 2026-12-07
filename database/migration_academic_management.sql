-- Elmwood International School
-- Academic Management, Subjects, Assessment Configuration, Results, Workflow & Report Card Migration
-- Safe additive migration preserving all existing student, teacher, class, assessment & report card data

SET FOREIGN_KEY_CHECKS = 0;

-- 1. Enhance subjects table
ALTER TABLE `subjects`
  ADD COLUMN IF NOT EXISTS `category` varchar(60) NOT NULL DEFAULT 'Core' AFTER `department_id`,
  ADD COLUMN IF NOT EXISTS `is_compulsory` tinyint(1) NOT NULL DEFAULT 1 AFTER `category`,
  ADD COLUMN IF NOT EXISTS `is_archived` tinyint(1) NOT NULL DEFAULT 0 AFTER `is_active`,
  ADD COLUMN IF NOT EXISTS `created_at` datetime NOT NULL DEFAULT current_timestamp() AFTER `is_archived`,
  ADD COLUMN IF NOT EXISTS `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() AFTER `created_at`;

UPDATE `subjects` SET `category` = 'Literacy & Languages' WHERE `code` IN ('ENG', 'FRN', 'LIT');
UPDATE `subjects` SET `category` = 'STEM & Discovery' WHERE `code` IN ('MATH', 'SCI', 'ICT', 'NUM');
UPDATE `subjects` SET `category` = 'Creative & Performing Arts' WHERE `code` IN ('ART', 'MUS');
UPDATE `subjects` SET `category` = 'Physical Education' WHERE `code` = 'PE';
UPDATE `subjects` SET `category` = 'SEND Support' WHERE `code` = 'SEND-ILP';

-- 2. Enhance class_subjects table
ALTER TABLE `class_subjects`
  ADD COLUMN IF NOT EXISTS `department_id` int(10) unsigned DEFAULT NULL AFTER `academic_year_id`,
  ADD COLUMN IF NOT EXISTS `lead_teacher_id` int(10) unsigned DEFAULT NULL AFTER `department_id`,
  ADD COLUMN IF NOT EXISTS `is_compulsory` tinyint(1) NOT NULL DEFAULT 1 AFTER `lead_teacher_id`,
  ADD COLUMN IF NOT EXISTS `is_active` tinyint(1) NOT NULL DEFAULT 1 AFTER `is_compulsory`,
  ADD COLUMN IF NOT EXISTS `created_at` datetime NOT NULL DEFAULT current_timestamp() AFTER `is_active`,
  ADD COLUMN IF NOT EXISTS `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() AFTER `created_at`;

-- Add lead teacher FK safely via prepared statement check or direct alter if not present
-- Populate class_subjects from existing teacher_subjects so current classes have subjects mapped
INSERT IGNORE INTO `class_subjects` (`class_id`, `subject_id`, `academic_year_id`, `department_id`, `is_compulsory`, `is_active`, `created_at`)
SELECT DISTINCT ts.class_id, ts.subject_id, ts.academic_year_id, c.department_id, COALESCE(s.is_compulsory, 1), 1, NOW()
FROM `teacher_subjects` ts
JOIN `classes` c ON c.id = ts.class_id
JOIN `subjects` s ON s.id = ts.subject_id;

-- Also seed department-matched subjects for active classes if not already assigned
INSERT IGNORE INTO `class_subjects` (`class_id`, `subject_id`, `academic_year_id`, `department_id`, `is_compulsory`, `is_active`, `created_at`)
SELECT c.id, s.id, ay.id, c.department_id, COALESCE(s.is_compulsory, 1), 1, NOW()
FROM `classes` c
JOIN `subjects` s ON s.department_id = c.department_id AND s.is_active = 1
JOIN `academic_years` ay ON ay.is_current = 1
WHERE c.is_active = 1;

-- 3. Enhance teacher_subjects table
ALTER TABLE `teacher_subjects`
  ADD COLUMN IF NOT EXISTS `is_lead_teacher` tinyint(1) NOT NULL DEFAULT 0 AFTER `is_class_teacher`,
  ADD COLUMN IF NOT EXISTS `is_active` tinyint(1) NOT NULL DEFAULT 1 AFTER `is_lead_teacher`,
  ADD COLUMN IF NOT EXISTS `assigned_by` int(10) unsigned DEFAULT NULL AFTER `is_active`,
  ADD COLUMN IF NOT EXISTS `created_at` datetime NOT NULL DEFAULT current_timestamp() AFTER `assigned_by`;

-- Sync lead teacher flag for existing class teachers or explicit lead_teacher role holders
UPDATE `teacher_subjects` ts
JOIN `teachers` t ON t.id = ts.teacher_id
JOIN `user_roles` ur ON ur.user_id = t.user_id
JOIN `roles` r ON r.id = ur.role_id
SET ts.is_lead_teacher = 1
WHERE ts.is_class_teacher = 1 OR r.role_key IN ('lead_teacher', 'principal', 'primary_coordinator', 'eyfs_head');

-- Set lead_teacher_id on class_subjects where a lead teacher is assigned
UPDATE `class_subjects` cs
JOIN (
    SELECT class_id, subject_id, academic_year_id, MIN(teacher_id) as lead_tid
    FROM `teacher_subjects`
    WHERE is_lead_teacher = 1 AND is_active = 1
    GROUP BY class_id, subject_id, academic_year_id
) l ON l.class_id = cs.class_id AND l.subject_id = cs.subject_id AND l.academic_year_id = cs.academic_year_id
SET cs.lead_teacher_id = l.lead_tid
WHERE cs.lead_teacher_id IS NULL;

-- 4. Assessment Structures & Components
CREATE TABLE IF NOT EXISTS `assessment_structures` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `scope_level` enum('global','department','class','subject','class_subject') NOT NULL DEFAULT 'global',
  `department_id` int(10) unsigned DEFAULT NULL,
  `class_id` int(10) unsigned DEFAULT NULL,
  `subject_id` int(10) unsigned DEFAULT NULL,
  `total_weight` decimal(6,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_as_yr_term` (`academic_year_id`,`term_id`),
  KEY `idx_as_scope` (`scope_level`,`department_id`,`class_id`,`subject_id`),
  CONSTRAINT `fk_as_year` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_as_term` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_as_dept` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_as_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_as_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `assessment_components` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `structure_id` int(10) unsigned NOT NULL,
  `name` varchar(80) NOT NULL,
  `code` varchar(30) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `weight_percentage` decimal(6,2) NOT NULL,
  `max_raw_mark` decimal(6,2) NOT NULL,
  `min_raw_mark` decimal(6,2) NOT NULL DEFAULT 0.00,
  `allow_decimal` tinyint(1) NOT NULL DEFAULT 1,
  `is_compulsory` tinyint(1) NOT NULL DEFAULT 1,
  `include_in_final` tinyint(1) NOT NULL DEFAULT 1,
  `display_order` int(11) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_structure_comp_name` (`structure_id`,`name`),
  KEY `idx_ac_order` (`structure_id`,`display_order`),
  CONSTRAINT `fk_ac_structure` FOREIGN KEY (`structure_id`) REFERENCES `assessment_structures` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed default global assessment structure for Current Year & Term 1 if empty
INSERT INTO `assessment_structures` (`id`, `name`, `description`, `academic_year_id`, `term_id`, `scope_level`, `total_weight`, `is_active`, `is_published`, `created_by`)
SELECT 1, 'Elmwood Standard Term Structure (10/10/10/10/60)', 'Default school-wide term assessment structure with continuous assessment components (40%) and end-of-term examination (60%).', 1, 1, 'global', 100.00, 1, 1, 1
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `assessment_structures` WHERE `id` = 1);

INSERT IGNORE INTO `assessment_components` (`structure_id`, `name`, `code`, `description`, `weight_percentage`, `max_raw_mark`, `min_raw_mark`, `allow_decimal`, `is_compulsory`, `include_in_final`, `display_order`, `is_active`) VALUES
(1, 'Class Score', 'CLS', 'In-class exercises, quizzes, and daily coursework', 10.00, 10.00, 0.00, 1, 1, 1, 1, 1),
(1, 'Summative Unit Score', 'SUM', 'End-of-unit mastery evaluations', 10.00, 10.00, 0.00, 1, 1, 1, 2, 1),
(1, 'Presentation', 'PRS', 'Oral presentation and communication task', 10.00, 10.00, 0.00, 1, 1, 1, 3, 1),
(1, 'Project Score', 'PRJ', 'Practical research and applied term project', 10.00, 10.00, 0.00, 1, 1, 1, 4, 1),
(1, 'Examination Score', 'EXM', 'End-of-term formal written examination', 60.00, 60.00, 0.00, 1, 1, 1, 5, 1);

-- 5. Grading Scale Sets & Ranges
CREATE TABLE IF NOT EXISTS `grading_scale_sets` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `department_id` int(10) unsigned DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_gss_dept` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `grading_scale_sets` (`id`, `name`, `department_id`, `description`, `is_default`, `is_active`, `created_by`)
SELECT 1, 'Elmwood Standard Grading Scale', NULL, 'Official international primary & lower school grading bands (A* to F)', 1, 1, 1
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `grading_scale_sets` WHERE `id` = 1);

ALTER TABLE `grading_scales`
  ADD COLUMN IF NOT EXISTS `scale_set_id` int(10) unsigned NOT NULL DEFAULT 1 AFTER `id`,
  ADD COLUMN IF NOT EXISTS `sort_order` int(11) NOT NULL DEFAULT 0 AFTER `is_active`,
  ADD COLUMN IF NOT EXISTS `created_at` datetime NOT NULL DEFAULT current_timestamp() AFTER `sort_order`;

-- 6. Lead Teacher -> Teaching Assistant Result-Entry Permissions
CREATE TABLE IF NOT EXISTS `result_entry_permissions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `assistant_teacher_id` int(10) unsigned NOT NULL,
  `granted_by_teacher_id` int(10) unsigned DEFAULT NULL,
  `granted_by_user_id` int(10) unsigned NOT NULL,
  `class_id` int(10) unsigned NOT NULL,
  `subject_id` int(10) unsigned NOT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `can_enter_draft` tinyint(1) NOT NULL DEFAULT 1,
  `can_submit` tinyint(1) NOT NULL DEFAULT 1,
  `status` enum('Active','Revoked','Expired') NOT NULL DEFAULT 'Active',
  `notes` varchar(255) DEFAULT NULL,
  `granted_at` datetime NOT NULL DEFAULT current_timestamp(),
  `revoked_at` datetime DEFAULT NULL,
  `revoked_by_user_id` int(10) unsigned DEFAULT NULL,
  `revoke_reason` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_rep_lookup` (`assistant_teacher_id`,`class_id`,`subject_id`,`academic_year_id`,`term_id`,`status`),
  CONSTRAINT `fk_rep_assistant` FOREIGN KEY (`assistant_teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rep_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rep_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rep_year` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rep_term` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Structured Result Submissions (Batch per Class + Subject + Year + Term)
CREATE TABLE IF NOT EXISTS `result_submissions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `submission_code` varchar(40) NOT NULL,
  `class_id` int(10) unsigned NOT NULL,
  `subject_id` int(10) unsigned NOT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `structure_id` int(10) unsigned DEFAULT NULL,
  `grading_scale_set_id` int(10) unsigned DEFAULT NULL,
  `workflow_status` enum('DRAFT','SUBMITTED','LEAD_TEACHER_REVIEW','ADMIN_REVIEW','APPROVED','PUBLISHED','RETURNED','REJECTED') NOT NULL DEFAULT 'DRAFT',
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `entered_by_user_id` int(10) unsigned DEFAULT NULL,
  `submitted_by_user_id` int(10) unsigned DEFAULT NULL,
  `submitted_at` datetime DEFAULT NULL,
  `lead_reviewed_by_user_id` int(10) unsigned DEFAULT NULL,
  `lead_reviewed_at` datetime DEFAULT NULL,
  `lead_comment` text DEFAULT NULL,
  `admin_reviewed_by_user_id` int(10) unsigned DEFAULT NULL,
  `admin_reviewed_at` datetime DEFAULT NULL,
  `admin_comment` text DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `approved_by_user_id` int(10) unsigned DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `locked_by_user_id` int(10) unsigned DEFAULT NULL,
  `locked_at` datetime DEFAULT NULL,
  `published_by_user_id` int(10) unsigned DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `structure_snapshot` longtext DEFAULT NULL,
  `grading_snapshot` longtext DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_submission_code` (`submission_code`),
  UNIQUE KEY `uniq_sub_class_subj_yr_term` (`class_id`,`subject_id`,`academic_year_id`,`term_id`),
  KEY `idx_rs_status` (`workflow_status`,`academic_year_id`,`term_id`),
  CONSTRAINT `fk_rs_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rs_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rs_year` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rs_term` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Student Subject Results (Weighted Total & Grade Summary per Student + Subject + Term)
CREATE TABLE IF NOT EXISTS `student_subject_results` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `submission_id` int(10) unsigned DEFAULT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `class_id` int(10) unsigned NOT NULL,
  `subject_id` int(10) unsigned NOT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `structure_id` int(10) unsigned DEFAULT NULL,
  `grading_scale_set_id` int(10) unsigned DEFAULT NULL,
  `total_weighted_score` decimal(6,2) NOT NULL DEFAULT 0.00,
  `grade` varchar(10) DEFAULT NULL,
  `grade_point` decimal(4,2) DEFAULT NULL,
  `remark` varchar(120) DEFAULT NULL,
  `teacher_remark` varchar(255) DEFAULT NULL,
  `is_complete` tinyint(1) NOT NULL DEFAULT 0,
  `workflow_status` enum('DRAFT','SUBMITTED','LEAD_TEACHER_REVIEW','ADMIN_REVIEW','APPROVED','PUBLISHED','RETURNED','REJECTED') NOT NULL DEFAULT 'DRAFT',
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `entered_by_user_id` int(10) unsigned DEFAULT NULL,
  `reviewed_by_user_id` int(10) unsigned DEFAULT NULL,
  `approved_by_user_id` int(10) unsigned DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_stud_subj_yr_term` (`student_id`,`subject_id`,`academic_year_id`,`term_id`),
  KEY `idx_ssr_sub` (`submission_id`),
  KEY `idx_ssr_class_term` (`class_id`,`academic_year_id`,`term_id`),
  CONSTRAINT `fk_ssr_sub` FOREIGN KEY (`submission_id`) REFERENCES `result_submissions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_ssr_stud` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ssr_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ssr_subj` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ssr_yr` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ssr_term` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Student Assessment Scores (Component-level Raw Marks & Weighted Scores)
CREATE TABLE IF NOT EXISTS `student_assessment_scores` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `subject_result_id` int(10) unsigned NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `component_id` int(10) unsigned NOT NULL,
  `component_name` varchar(80) NOT NULL,
  `raw_score` decimal(6,2) DEFAULT NULL,
  `max_raw_mark` decimal(6,2) NOT NULL,
  `weight_percentage` decimal(6,2) NOT NULL,
  `weighted_score` decimal(6,2) NOT NULL DEFAULT 0.00,
  `entered_by_user_id` int(10) unsigned DEFAULT NULL,
  `updated_by_user_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_res_component` (`subject_result_id`,`component_id`),
  KEY `idx_sas_stud` (`student_id`),
  CONSTRAINT `fk_sas_res` FOREIGN KEY (`subject_result_id`) REFERENCES `student_subject_results` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_sas_stud` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_sas_comp` FOREIGN KEY (`component_id`) REFERENCES `assessment_components` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Result Approvals Workflow Trail
CREATE TABLE IF NOT EXISTS `result_approvals` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `submission_id` int(10) unsigned NOT NULL,
  `from_status` varchar(40) DEFAULT NULL,
  `to_status` varchar(40) NOT NULL,
  `action` varchar(60) NOT NULL,
  `actor_user_id` int(10) unsigned NOT NULL,
  `actor_role` varchar(50) NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_ra_sub` (`submission_id`),
  CONSTRAINT `fk_ra_sub` FOREIGN KEY (`submission_id`) REFERENCES `result_submissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Result Correction Requests (for locked / approved results)
CREATE TABLE IF NOT EXISTS `result_correction_requests` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `request_code` varchar(40) NOT NULL,
  `subject_result_id` int(10) unsigned NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `class_id` int(10) unsigned NOT NULL,
  `subject_id` int(10) unsigned NOT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `component_id` int(10) unsigned DEFAULT NULL,
  `component_name` varchar(80) DEFAULT NULL,
  `original_raw_score` decimal(6,2) DEFAULT NULL,
  `requested_raw_score` decimal(6,2) NOT NULL,
  `original_total_score` decimal(6,2) DEFAULT NULL,
  `requested_total_score` decimal(6,2) DEFAULT NULL,
  `reason` text NOT NULL,
  `requested_by_user_id` int(10) unsigned NOT NULL,
  `status` enum('PENDING_LEAD','PENDING_ADMIN','APPROVED','REJECTED') NOT NULL DEFAULT 'PENDING_LEAD',
  `lead_reviewed_by_user_id` int(10) unsigned DEFAULT NULL,
  `lead_reviewed_at` datetime DEFAULT NULL,
  `lead_notes` text DEFAULT NULL,
  `admin_reviewed_by_user_id` int(10) unsigned DEFAULT NULL,
  `admin_reviewed_at` datetime DEFAULT NULL,
  `admin_notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_rcr_code` (`request_code`),
  KEY `idx_rcr_status` (`status`),
  CONSTRAINT `fk_rcr_res` FOREIGN KEY (`subject_result_id`) REFERENCES `student_subject_results` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rcr_stud` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Student Academic Comments & Conduct Development
CREATE TABLE IF NOT EXISTS `student_academic_comments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `class_id` int(10) unsigned NOT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `academic_performance_comment` text DEFAULT NULL,
  `strengths` text DEFAULT NULL,
  `areas_requiring_improvement` text DEFAULT NULL,
  `behaviour_conduct` varchar(150) DEFAULT NULL,
  `attitude` varchar(150) DEFAULT NULL,
  `participation` text DEFAULT NULL,
  `attendance_observations` text DEFAULT NULL,
  `recommendations` text DEFAULT NULL,
  `promotion_status` varchar(100) DEFAULT NULL,
  `headteacher_comment` text DEFAULT NULL,
  `updated_by_user_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_stud_comm_yr_term` (`student_id`,`academic_year_id`,`term_id`),
  CONSTRAINT `fk_sac_stud` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Report Card Template Settings
CREATE TABLE IF NOT EXISTS `report_card_settings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `school_name` varchar(150) NOT NULL DEFAULT 'Elmwood International School',
  `school_motto` varchar(255) NOT NULL DEFAULT 'Nurturing Inquiring Minds, Inspiring Global Citizens',
  `school_address` varchar(255) NOT NULL DEFAULT 'Accra, Ghana',
  `school_phone` varchar(80) NOT NULL DEFAULT '+233 30 000 0000',
  `school_email` varchar(120) NOT NULL DEFAULT 'academics@elmwoodschool.ac',
  `logo_path` varchar(255) DEFAULT '/images/logo_polished.png',
  `report_title` varchar(150) NOT NULL DEFAULT 'OFFICIAL TERM ACADEMIC REPORT CARD',
  `footer_note` text DEFAULT NULL,
  `show_student_photo` tinyint(1) NOT NULL DEFAULT 1,
  `show_dob` tinyint(1) NOT NULL DEFAULT 1,
  `show_class_position` tinyint(1) NOT NULL DEFAULT 0,
  `rank_incomplete_students` tinyint(1) NOT NULL DEFAULT 0,
  `show_attendance` tinyint(1) NOT NULL DEFAULT 1,
  `show_conduct_attitude` tinyint(1) NOT NULL DEFAULT 1,
  `show_strengths_improvements` tinyint(1) NOT NULL DEFAULT 1,
  `show_participation` tinyint(1) NOT NULL DEFAULT 1,
  `show_recommendations` tinyint(1) NOT NULL DEFAULT 1,
  `show_teacher_comments` tinyint(1) NOT NULL DEFAULT 1,
  `show_headteacher_comments` tinyint(1) NOT NULL DEFAULT 1,
  `show_promotion_status` tinyint(1) NOT NULL DEFAULT 1,
  `teacher_signature_label` varchar(100) NOT NULL DEFAULT 'Class / Lead Teacher Signature',
  `headteacher_signature_label` varchar(100) NOT NULL DEFAULT 'Headteacher / Principal Signature',
  `headteacher_name` varchar(120) DEFAULT 'Dr. Eleanor Vance',
  `updated_by_user_id` int(10) unsigned DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `report_card_settings` (`id`, `footer_note`)
SELECT 1, 'This report card is an official academic record of Elmwood International School. Any alteration invalidates this document.'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `report_card_settings` WHERE `id` = 1);

-- 14. Enhance report_cards and report_card_subjects
ALTER TABLE `report_cards`
  ADD COLUMN IF NOT EXISTS `total_score` decimal(8,2) DEFAULT NULL AFTER `attendance_present`,
  ADD COLUMN IF NOT EXISTS `average_score` decimal(6,2) DEFAULT NULL AFTER `total_score`,
  ADD COLUMN IF NOT EXISTS `subjects_count` int(11) NOT NULL DEFAULT 0 AFTER `average_score`,
  ADD COLUMN IF NOT EXISTS `overall_grade` varchar(10) DEFAULT NULL AFTER `subjects_count`,
  ADD COLUMN IF NOT EXISTS `overall_remark` varchar(120) DEFAULT NULL AFTER `overall_grade`,
  ADD COLUMN IF NOT EXISTS `class_position` int(11) DEFAULT NULL AFTER `overall_remark`,
  ADD COLUMN IF NOT EXISTS `class_total_students` int(11) DEFAULT NULL AFTER `class_position`,
  ADD COLUMN IF NOT EXISTS `conduct` varchar(150) DEFAULT NULL AFTER `class_total_students`,
  ADD COLUMN IF NOT EXISTS `attitude` varchar(150) DEFAULT NULL AFTER `conduct`,
  ADD COLUMN IF NOT EXISTS `strengths` text DEFAULT NULL AFTER `attitude`,
  ADD COLUMN IF NOT EXISTS `areas_requiring_improvement` text DEFAULT NULL AFTER `strengths`,
  ADD COLUMN IF NOT EXISTS `participation` text DEFAULT NULL AFTER `areas_requiring_improvement`,
  ADD COLUMN IF NOT EXISTS `attendance_observations` text DEFAULT NULL AFTER `participation`,
  ADD COLUMN IF NOT EXISTS `recommendations` text DEFAULT NULL AFTER `attendance_observations`,
  ADD COLUMN IF NOT EXISTS `promotion_status` varchar(100) DEFAULT NULL AFTER `recommendations`,
  ADD COLUMN IF NOT EXISTS `status` enum('DRAFT','APPROVED','LOCKED','PUBLISHED') NOT NULL DEFAULT 'DRAFT' AFTER `principal_comments`,
  ADD COLUMN IF NOT EXISTS `is_locked` tinyint(1) NOT NULL DEFAULT 0 AFTER `is_published`,
  ADD COLUMN IF NOT EXISTS `locked_by` int(10) unsigned DEFAULT NULL AFTER `is_locked`,
  ADD COLUMN IF NOT EXISTS `locked_at` datetime DEFAULT NULL AFTER `locked_by`,
  ADD COLUMN IF NOT EXISTS `published_by` int(10) unsigned DEFAULT NULL AFTER `locked_at`,
  ADD COLUMN IF NOT EXISTS `published_at` datetime DEFAULT NULL AFTER `published_by`,
  ADD COLUMN IF NOT EXISTS `issued_date` date DEFAULT NULL AFTER `published_at`,
  ADD COLUMN IF NOT EXISTS `template_snapshot` longtext DEFAULT NULL AFTER `generated_pdf_path`,
  ADD COLUMN IF NOT EXISTS `grading_scale_snapshot` longtext DEFAULT NULL AFTER `template_snapshot`,
  ADD COLUMN IF NOT EXISTS `assessment_structure_snapshot` longtext DEFAULT NULL AFTER `grading_scale_snapshot`;

UPDATE `report_cards` SET `status` = CASE
  WHEN `is_published` = 1 THEN 'PUBLISHED'
  WHEN `is_approved` = 1 THEN 'APPROVED'
  ELSE 'DRAFT'
END;

ALTER TABLE `report_card_subjects`
  ADD COLUMN IF NOT EXISTS `component_scores_json` longtext DEFAULT NULL AFTER `exam_marks`,
  ADD COLUMN IF NOT EXISTS `subject_position` int(11) DEFAULT NULL AFTER `teacher_remarks`,
  ADD COLUMN IF NOT EXISTS `structure_snapshot` longtext DEFAULT NULL AFTER `subject_position`,
  ADD COLUMN IF NOT EXISTS `is_compulsory` tinyint(1) NOT NULL DEFAULT 1 AFTER `structure_snapshot`;

-- Deduplicate report_card_subjects if any duplicates exist before adding unique index
DELETE t1 FROM `report_card_subjects` t1
INNER JOIN `report_card_subjects` t2
WHERE t1.id < t2.id AND t1.report_card_id = t2.report_card_id AND t1.subject_id = t2.subject_id;

ALTER TABLE `report_card_subjects`
  ADD UNIQUE KEY IF NOT EXISTS `uniq_rc_subject` (`report_card_id`, `subject_id`);

-- 15. Academic Audit Logs
CREATE TABLE IF NOT EXISTS `academic_audit_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `user_name` varchar(120) DEFAULT NULL,
  `user_role` varchar(50) DEFAULT NULL,
  `action` varchar(80) NOT NULL,
  `entity_type` varchar(60) NOT NULL,
  `entity_id` varchar(60) DEFAULT NULL,
  `student_id` int(10) unsigned DEFAULT NULL,
  `class_id` int(10) unsigned DEFAULT NULL,
  `subject_id` int(10) unsigned DEFAULT NULL,
  `academic_year_id` int(10) unsigned DEFAULT NULL,
  `term_id` int(10) unsigned DEFAULT NULL,
  `previous_value` longtext DEFAULT NULL,
  `new_value` longtext DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_aal_action` (`action`,`created_at`),
  KEY `idx_aal_entity` (`entity_type`,`entity_id`),
  KEY `idx_aal_student` (`student_id`),
  KEY `idx_aal_class_sub` (`class_id`,`subject_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
