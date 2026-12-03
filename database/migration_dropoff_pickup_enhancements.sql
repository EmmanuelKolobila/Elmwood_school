-- ========================================================
-- Elmwood International School Management System
-- Database Migration: Student Drop-off, Pickup, GPS Alerts,
-- Time Tracking, and Permanent Movement History Records
-- ========================================================

USE `elmwood_school`;

-- 1. Modify pickup_requests table status to support all 9 standard statuses
ALTER TABLE `pickup_requests` 
  MODIFY COLUMN `status` VARCHAR(50) NOT NULL DEFAULT 'Pickup Requested';

-- 2. Add historical snapshot columns & timestamp columns to pickup_requests
ALTER TABLE `pickup_requests` 
  ADD COLUMN IF NOT EXISTS `student_name_at_pickup` VARCHAR(150) NULL AFTER `notes`,
  ADD COLUMN IF NOT EXISTS `class_id_at_pickup` INT UNSIGNED NULL AFTER `student_name_at_pickup`,
  ADD COLUMN IF NOT EXISTS `class_name_at_pickup` VARCHAR(100) NULL AFTER `class_id_at_pickup`,
  ADD COLUMN IF NOT EXISTS `department_id_at_pickup` INT UNSIGNED NULL AFTER `class_name_at_pickup`,
  ADD COLUMN IF NOT EXISTS `department_name_at_pickup` VARCHAR(100) NULL AFTER `department_id_at_pickup`,
  ADD COLUMN IF NOT EXISTS `parent_name_at_pickup` VARCHAR(150) NULL AFTER `department_name_at_pickup`,
  ADD COLUMN IF NOT EXISTS `approx_distance_meters` DECIMAL(10,2) NULL AFTER `parent_name_at_pickup`,
  ADD COLUMN IF NOT EXISTS `requested_at` DATETIME NULL AFTER `approx_distance_meters`,
  ADD COLUMN IF NOT EXISTS `gps_started_at` DATETIME NULL AFTER `requested_at`,
  ADD COLUMN IF NOT EXISTS `approaching_at` DATETIME NULL AFTER `gps_started_at`,
  ADD COLUMN IF NOT EXISTS `arrived_at` DATETIME NULL AFTER `approaching_at`,
  ADD COLUMN IF NOT EXISTS `qr_scanned_at` DATETIME NULL AFTER `arrived_at`,
  ADD COLUMN IF NOT EXISTS `identity_verified_at` DATETIME NULL AFTER `qr_scanned_at`,
  ADD COLUMN IF NOT EXISTS `preparing_at` DATETIME NULL AFTER `identity_verified_at`,
  ADD COLUMN IF NOT EXISTS `handover_at` DATETIME NULL AFTER `preparing_at`,
  ADD COLUMN IF NOT EXISTS `completed_at` DATETIME NULL AFTER `handover_at`,
  ADD COLUMN IF NOT EXISTS `cancelled_at` DATETIME NULL AFTER `completed_at`,
  ADD COLUMN IF NOT EXISTS `cancellation_reason` TEXT NULL AFTER `cancelled_at`,
  ADD COLUMN IF NOT EXISTS `verified_by_user_id` INT UNSIGNED NULL AFTER `cancellation_reason`,
  ADD COLUMN IF NOT EXISTS `handover_by_user_id` INT UNSIGNED NULL AFTER `verified_by_user_id`;

-- 3. Create pickup_status_events table to permanently retain every status transition
CREATE TABLE IF NOT EXISTS `pickup_status_events` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `pickup_request_id` INT UNSIGNED NOT NULL,
  `status` VARCHAR(50) NOT NULL,
  `notes` TEXT NULL,
  `triggered_by_user_id` INT UNSIGNED NULL,
  `metadata` LONGTEXT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `idx_pse_request` (`pickup_request_id`),
  KEY `idx_pse_status` (`status`),
  CONSTRAINT `fk_pse_request` FOREIGN KEY (`pickup_request_id`) REFERENCES `pickup_requests` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Create student_drop_offs table for permanent morning arrival sign-ins
CREATE TABLE IF NOT EXISTS `student_drop_offs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `drop_off_code` VARCHAR(40) NOT NULL UNIQUE,
  `student_id` INT UNSIGNED NOT NULL,
  `student_name` VARCHAR(150) NOT NULL,
  `class_id` INT UNSIGNED NOT NULL,
  `class_name` VARCHAR(100) NOT NULL,
  `department_id` INT UNSIGNED NOT NULL,
  `department_name` VARCHAR(100) NOT NULL,
  `school_date` DATE NOT NULL,
  `sign_in_time` TIME NOT NULL,
  `signed_in_by_user_id` INT UNSIGNED NOT NULL,
  `signed_in_by_name` VARCHAR(150) NOT NULL,
  `signed_in_by_role` VARCHAR(50) NOT NULL,
  `sign_in_method` ENUM('Parent', 'Administrator', 'Teacher') NOT NULL,
  `remarks` TEXT DEFAULT NULL,
  `is_corrected` TINYINT(1) NOT NULL DEFAULT 0,
  `corrected_by_user_id` INT UNSIGNED DEFAULT NULL,
  `corrected_at` DATETIME DEFAULT NULL,
  `correction_reason` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_student_school_date` (`student_id`, `school_date`),
  KEY `idx_sdo_date` (`school_date`),
  KEY `idx_sdo_class` (`class_id`),
  KEY `idx_sdo_department` (`department_id`),
  KEY `idx_sdo_method` (`sign_in_method`),
  CONSTRAINT `fk_sdo_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_sdo_user` FOREIGN KEY (`signed_in_by_user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Create drop_off_audit_logs table to preserve original values when corrected by admin
CREATE TABLE IF NOT EXISTS `drop_off_audit_logs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `drop_off_id` INT UNSIGNED NOT NULL,
  `original_sign_in_time` TIME NOT NULL,
  `new_sign_in_time` TIME NOT NULL,
  `original_method` VARCHAR(50) NOT NULL,
  `new_method` VARCHAR(50) NOT NULL,
  `original_remarks` TEXT DEFAULT NULL,
  `new_remarks` TEXT DEFAULT NULL,
  `reason` TEXT NOT NULL,
  `corrected_by_user_id` INT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `idx_doal_dropoff` (`drop_off_id`),
  CONSTRAINT `fk_doal_dropoff` FOREIGN KEY (`drop_off_id`) REFERENCES `student_drop_offs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_doal_user` FOREIGN KEY (`corrected_by_user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
