-- =========================================================================
-- Elmwood International School Management System
-- Migration: Complete School Fees & Accounts Management System
-- Safe, Idempotent, Non-Destructive Schema Extension
-- =========================================================================

USE `elmwood_school`;

-- 0. Update default school currency to Ghana Cedis (GHS / GH₵)
UPDATE `system_settings` SET `setting_value` = 'GHS' WHERE `setting_key` = 'school_currency';
UPDATE `system_settings` SET `setting_value` = 'GH₵' WHERE `setting_key` = 'currency_symbol';

-- 1. Fee Definitions (Academic Fees & Additional Fees)
CREATE TABLE IF NOT EXISTS `fee_definitions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `fee_code` VARCHAR(40) NOT NULL,
  `fee_scope` ENUM('Academic','Additional') NOT NULL DEFAULT 'Academic',
  `fee_name` VARCHAR(150) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `academic_year_id` INT UNSIGNED NOT NULL,
  `term_id` INT UNSIGNED NOT NULL,
  `department_id` INT UNSIGNED DEFAULT NULL,
  `class_id` INT UNSIGNED DEFAULT NULL,
  `target_scope` ENUM('All Students','Department','Class','Selected Students','Individual') NOT NULL DEFAULT 'All Students',
  `fee_category` VARCHAR(60) NOT NULL DEFAULT 'Tuition Fees',
  `amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `payment_due_date` DATE NOT NULL,
  `payment_deadline` DATE NOT NULL,
  `payment_type` ENUM('One-Time','Termly','Annual','Instalment-Eligible') NOT NULL DEFAULT 'Termly',
  `allow_partial_payment` TINYINT(1) NOT NULL DEFAULT 1,
  `is_instalment_enabled` TINYINT(1) NOT NULL DEFAULT 0,
  `status` ENUM('Draft','Active','Inactive','Archived') NOT NULL DEFAULT 'Draft',
  `is_financially_finalised` TINYINT(1) NOT NULL DEFAULT 0,
  `legacy_fee_notice_id` INT UNSIGNED DEFAULT NULL,
  `created_by` INT UNSIGNED NOT NULL,
  `updated_by` INT UNSIGNED DEFAULT NULL,
  `activated_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_fee_code` (`fee_code`),
  KEY `idx_fd_year_term` (`academic_year_id`, `term_id`),
  KEY `idx_fd_scope_status` (`fee_scope`, `status`),
  KEY `idx_fd_dept` (`department_id`),
  KEY `idx_fd_class` (`class_id`),
  CONSTRAINT `fk_fd_year` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_fd_term` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_fd_dept` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_fd_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_fd_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Student Fee Obligations (Individual student fee assignments & per-fee balances)
CREATE TABLE IF NOT EXISTS `student_fee_obligations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_id` INT UNSIGNED NOT NULL,
  `fee_definition_id` INT UNSIGNED NOT NULL,
  `academic_year_id` INT UNSIGNED NOT NULL,
  `term_id` INT UNSIGNED NOT NULL,
  `class_id_at_assignment` INT UNSIGNED DEFAULT NULL,
  `department_id_at_assignment` INT UNSIGNED DEFAULT NULL,
  `fee_scope` ENUM('Academic','Additional') NOT NULL DEFAULT 'Academic',
  `assigned_amount` DECIMAL(12,2) NOT NULL,
  `paid_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `adjustment_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `balance` DECIMAL(12,2) NOT NULL,
  `due_date` DATE NOT NULL,
  `deadline` DATE NOT NULL,
  `status` ENUM('Not Paid','Partially Paid','Fully Paid','Overdue') NOT NULL DEFAULT 'Not Paid',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `assigned_by` INT UNSIGNED DEFAULT NULL,
  `assigned_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_student_fee_def` (`student_id`, `fee_definition_id`),
  KEY `idx_sfo_year_term_status` (`academic_year_id`, `term_id`, `status`),
  KEY `idx_sfo_student` (`student_id`, `academic_year_id`, `term_id`),
  KEY `idx_sfo_fee_def` (`fee_definition_id`),
  CONSTRAINT `fk_sfo_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_sfo_fee_def` FOREIGN KEY (`fee_definition_id`) REFERENCES `fee_definitions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_sfo_year` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_sfo_term` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Student Fee Account Summaries (Per-student, per-year, per-term calculated status)
CREATE TABLE IF NOT EXISTS `student_fee_account_summaries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_id` INT UNSIGNED NOT NULL,
  `academic_year_id` INT UNSIGNED NOT NULL,
  `term_id` INT UNSIGNED NOT NULL,
  `total_academic_due` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `total_additional_due` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `total_due` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `total_confirmed_paid` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `total_adjustments` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `total_refunded` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `outstanding_balance` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `overdue_balance` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `payment_status` ENUM('Fully Paid','Partially Paid','Not Paid','No Fees Assigned') NOT NULL DEFAULT 'Not Paid',
  `has_overdue` TINYINT(1) NOT NULL DEFAULT 0,
  `next_due_date` DATE DEFAULT NULL,
  `last_payment_at` DATETIME DEFAULT NULL,
  `recalculated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_student_year_term` (`student_id`, `academic_year_id`, `term_id`),
  KEY `idx_sfas_status` (`academic_year_id`, `term_id`, `payment_status`),
  KEY `idx_sfas_overdue` (`academic_year_id`, `term_id`, `has_overdue`),
  CONSTRAINT `fk_sfas_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_sfas_year` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_sfas_term` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Payment Transactions (Paystack Online, Bank Transfer, Cash, Other Approved Offline)
CREATE TABLE IF NOT EXISTS `payment_transactions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `transaction_ref` VARCHAR(80) NOT NULL,
  `receipt_number` VARCHAR(50) DEFAULT NULL,
  `student_id` INT UNSIGNED NOT NULL,
  `parent_id` INT UNSIGNED DEFAULT NULL,
  `initiated_by_user_id` INT UNSIGNED DEFAULT NULL,
  `academic_year_id` INT UNSIGNED NOT NULL,
  `term_id` INT UNSIGNED NOT NULL,
  `fee_definition_id` INT UNSIGNED DEFAULT NULL,
  `student_fee_obligation_id` INT UNSIGNED DEFAULT NULL,
  `instalment_id` INT UNSIGNED DEFAULT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `currency` VARCHAR(10) NOT NULL DEFAULT 'GHS',
  `refunded_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `payment_method` ENUM('Paystack Online Payment','Bank Transfer','Cash','Other Approved Offline Payment') NOT NULL,
  `payment_channel` VARCHAR(60) DEFAULT NULL,
  `payment_date` DATE NOT NULL,
  `payment_status` ENUM('Pending','Successful','Failed','Rejected','Refunded','Partially Refunded') NOT NULL DEFAULT 'Pending',
  `verification_status` ENUM('Pending','Verified','Rejected','Failed','N/A') NOT NULL DEFAULT 'Pending',
  `gateway_provider` VARCHAR(30) DEFAULT NULL,
  `gateway_reference` VARCHAR(120) DEFAULT NULL,
  `gateway_authorization_url` TEXT DEFAULT NULL,
  `gateway_response` LONGTEXT DEFAULT NULL,
  `webhook_verified` TINYINT(1) NOT NULL DEFAULT 0,
  `verified_by` INT UNSIGNED DEFAULT NULL,
  `verified_at` DATETIME DEFAULT NULL,
  `paid_at` DATETIME DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `legacy_fee_payment_id` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_tx_ref` (`transaction_ref`),
  UNIQUE KEY `uniq_tx_receipt` (`receipt_number`),
  KEY `idx_pt_student` (`student_id`, `payment_status`),
  KEY `idx_pt_year_term` (`academic_year_id`, `term_id`),
  KEY `idx_pt_status` (`payment_status`, `verification_status`),
  KEY `idx_pt_date` (`payment_date`),
  KEY `idx_pt_gateway_ref` (`gateway_reference`),
  CONSTRAINT `fk_pt_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_pt_parent` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_pt_year` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_pt_term` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_pt_fee_def` FOREIGN KEY (`fee_definition_id`) REFERENCES `fee_definitions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_pt_obligation` FOREIGN KEY (`student_fee_obligation_id`) REFERENCES `student_fee_obligations` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Payment Allocations (Maps verified transactions to specific student fee obligations)
CREATE TABLE IF NOT EXISTS `payment_allocations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `payment_transaction_id` INT UNSIGNED NOT NULL,
  `student_fee_obligation_id` INT UNSIGNED NOT NULL,
  `student_id` INT UNSIGNED NOT NULL,
  `allocated_amount` DECIMAL(12,2) NOT NULL,
  `status` ENUM('Active','Reversed','Reallocated') NOT NULL DEFAULT 'Active',
  `allocated_by` INT UNSIGNED DEFAULT NULL,
  `allocation_note` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pa_tx` (`payment_transaction_id`),
  KEY `idx_pa_obligation` (`student_fee_obligation_id`),
  KEY `idx_pa_student` (`student_id`),
  CONSTRAINT `fk_pa_tx` FOREIGN KEY (`payment_transaction_id`) REFERENCES `payment_transactions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_pa_obligation` FOREIGN KEY (`student_fee_obligation_id`) REFERENCES `student_fee_obligations` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_pa_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Offline Payment Submissions (Parent Proof-of-Payment Submissions Awaiting Verification)
CREATE TABLE IF NOT EXISTS `offline_payment_submissions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `submission_ref` VARCHAR(60) NOT NULL,
  `parent_id` INT UNSIGNED NOT NULL,
  `submitted_by_user_id` INT UNSIGNED NOT NULL,
  `student_id` INT UNSIGNED NOT NULL,
  `student_fee_obligation_id` INT UNSIGNED NOT NULL,
  `academic_year_id` INT UNSIGNED NOT NULL,
  `term_id` INT UNSIGNED NOT NULL,
  `amount_submitted` DECIMAL(12,2) NOT NULL,
  `payment_method` ENUM('Bank Transfer','Cash','Other Approved Offline Payment') NOT NULL,
  `payment_date` DATE NOT NULL,
  `transaction_reference` VARCHAR(100) NOT NULL,
  `bank_or_payment_details` VARCHAR(255) DEFAULT NULL,
  `remarks` TEXT DEFAULT NULL,
  `receipt_file_path` VARCHAR(255) NOT NULL,
  `receipt_original_name` VARCHAR(180) NOT NULL,
  `receipt_mime_type` VARCHAR(80) NOT NULL,
  `receipt_file_size` INT UNSIGNED NOT NULL,
  `status` ENUM('Pending Verification','More Information Requested','Approved','Rejected') NOT NULL DEFAULT 'Pending Verification',
  `admin_notes` TEXT DEFAULT NULL,
  `rejection_reason` TEXT DEFAULT NULL,
  `reviewed_by` INT UNSIGNED DEFAULT NULL,
  `reviewed_at` DATETIME DEFAULT NULL,
  `approved_transaction_id` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_sub_ref` (`submission_ref`),
  KEY `idx_ops_status` (`status`),
  KEY `idx_ops_parent` (`parent_id`),
  KEY `idx_ops_student` (`student_id`),
  KEY `idx_ops_tx_ref` (`transaction_reference`),
  CONSTRAINT `fk_ops_parent` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_ops_user` FOREIGN KEY (`submitted_by_user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_ops_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_ops_obligation` FOREIGN KEY (`student_fee_obligation_id`) REFERENCES `student_fee_obligations` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_ops_approved_tx` FOREIGN KEY (`approved_transaction_id`) REFERENCES `payment_transactions` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Instalment Schedules & Per-Student Instalment Records
CREATE TABLE IF NOT EXISTS `fee_instalments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `fee_definition_id` INT UNSIGNED NOT NULL,
  `instalment_number` INT NOT NULL,
  `title` VARCHAR(100) NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `due_date` DATE NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_by` INT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_fee_inst_num` (`fee_definition_id`, `instalment_number`),
  KEY `idx_fi_due` (`due_date`),
  CONSTRAINT `fk_fi_fee_def` FOREIGN KEY (`fee_definition_id`) REFERENCES `fee_definitions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_fi_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `student_instalment_records` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_fee_obligation_id` INT UNSIGNED NOT NULL,
  `fee_instalment_id` INT UNSIGNED NOT NULL,
  `student_id` INT UNSIGNED NOT NULL,
  `amount_due` DECIMAL(12,2) NOT NULL,
  `amount_paid` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `balance` DECIMAL(12,2) NOT NULL,
  `due_date` DATE NOT NULL,
  `status` ENUM('Pending','Partially Paid','Paid','Overdue') NOT NULL DEFAULT 'Pending',
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_obl_inst` (`student_fee_obligation_id`, `fee_instalment_id`),
  KEY `idx_sir_student` (`student_id`, `status`),
  CONSTRAINT `fk_sir_obl` FOREIGN KEY (`student_fee_obligation_id`) REFERENCES `student_fee_obligations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_sir_inst` FOREIGN KEY (`fee_instalment_id`) REFERENCES `fee_instalments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_sir_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Fee Notices & Reminders (Integrated with System Notifications)
CREATE TABLE IF NOT EXISTS `finance_notices` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `notice_ref` VARCHAR(50) NOT NULL,
  `notice_category` ENUM('New Academic Fee','New Additional Fee','Examination Fee','Fee Change','Upcoming Deadline','Outstanding Balance','Instalment Deadline','Payment Confirmation','Payment Rejection','Payment Reminder') NOT NULL DEFAULT 'Payment Reminder',
  `title` VARCHAR(180) NOT NULL,
  `message` TEXT NOT NULL,
  `fee_definition_id` INT UNSIGNED DEFAULT NULL,
  `fee_name` VARCHAR(150) DEFAULT NULL,
  `amount` DECIMAL(12,2) DEFAULT NULL,
  `due_date` DATE DEFAULT NULL,
  `academic_year_id` INT UNSIGNED DEFAULT NULL,
  `term_id` INT UNSIGNED DEFAULT NULL,
  `target_type` ENUM('All Parents','Selected Students','Department','Class','Outstanding Balances','Overdue Payments','Individual') NOT NULL DEFAULT 'All Parents',
  `target_id` INT UNSIGNED DEFAULT NULL,
  `sent_by` INT UNSIGNED NOT NULL,
  `sent_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_fn_ref` (`notice_ref`),
  KEY `idx_fn_year_term` (`academic_year_id`, `term_id`),
  CONSTRAINT `fk_fn_fee_def` FOREIGN KEY (`fee_definition_id`) REFERENCES `fee_definitions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_fn_sender` FOREIGN KEY (`sent_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `finance_notice_recipients` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `finance_notice_id` INT UNSIGNED NOT NULL,
  `parent_id` INT UNSIGNED DEFAULT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `student_id` INT UNSIGNED DEFAULT NULL,
  `notification_id` INT UNSIGNED DEFAULT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `read_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_fnr_notice_user_student` (`finance_notice_id`, `user_id`, `student_id`),
  KEY `idx_fnr_user_read` (`user_id`, `is_read`),
  CONSTRAINT `fk_fnr_notice` FOREIGN KEY (`finance_notice_id`) REFERENCES `finance_notices` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_fnr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_fnr_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Income & Expenses (Strictly separate from Student Fee Balances)
CREATE TABLE IF NOT EXISTS `school_income_records` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `income_ref` VARCHAR(50) NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `category` VARCHAR(80) NOT NULL,
  `source_type` ENUM('Fee Collection','Additional Fee Collection','Other Approved Income') NOT NULL DEFAULT 'Other Approved Income',
  `amount` DECIMAL(12,2) NOT NULL,
  `income_date` DATE NOT NULL,
  `payment_method` VARCHAR(60) NOT NULL,
  `reference_number` VARCHAR(100) DEFAULT NULL,
  `related_transaction_id` INT UNSIGNED DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `recorded_by` INT UNSIGNED NOT NULL,
  `updated_by` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_income_ref` (`income_ref`),
  UNIQUE KEY `uniq_income_tx` (`related_transaction_id`),
  KEY `idx_sir_date` (`income_date`),
  CONSTRAINT `fk_sir_tx` FOREIGN KEY (`related_transaction_id`) REFERENCES `payment_transactions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_sir_user` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `school_expense_records` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `expense_ref` VARCHAR(50) NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `category` VARCHAR(80) NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `expense_date` DATE NOT NULL,
  `payment_method` VARCHAR(60) NOT NULL,
  `vendor_or_recipient` VARCHAR(150) NOT NULL,
  `reference_number` VARCHAR(100) DEFAULT NULL,
  `supporting_doc_path` VARCHAR(255) DEFAULT NULL,
  `supporting_doc_name` VARCHAR(180) DEFAULT NULL,
  `supporting_doc_mime` VARCHAR(80) DEFAULT NULL,
  `recorded_by` INT UNSIGNED NOT NULL,
  `updated_by` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_expense_ref` (`expense_ref`),
  KEY `idx_ser_date` (`expense_date`),
  CONSTRAINT `fk_ser_user` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Bank & Paystack Reconciliation
CREATE TABLE IF NOT EXISTS `bank_statement_uploads` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `batch_ref` VARCHAR(50) NOT NULL,
  `filename` VARCHAR(180) NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `uploaded_by` INT UNSIGNED NOT NULL,
  `row_count` INT NOT NULL DEFAULT 0,
  `matched_count` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_bsu_ref` (`batch_ref`),
  CONSTRAINT `fk_bsu_user` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payment_reconciliations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `payment_transaction_id` INT UNSIGNED DEFAULT NULL,
  `statement_upload_id` INT UNSIGNED DEFAULT NULL,
  `external_reference` VARCHAR(120) DEFAULT NULL,
  `external_amount` DECIMAL(12,2) DEFAULT NULL,
  `external_date` DATE DEFAULT NULL,
  `source_channel` ENUM('Paystack','Bank Statement','Bank Transfer','Cash Desk') NOT NULL DEFAULT 'Paystack',
  `reconciliation_status` ENUM('Matched','Unmatched','Pending','Discrepancy') NOT NULL DEFAULT 'Pending',
  `discrepancy_notes` TEXT DEFAULT NULL,
  `reconciled_by` INT UNSIGNED DEFAULT NULL,
  `reconciled_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pr_tx` (`payment_transaction_id`),
  KEY `idx_pr_status` (`reconciliation_status`),
  KEY `idx_pr_ext_ref` (`external_reference`),
  CONSTRAINT `fk_pr_tx` FOREIGN KEY (`payment_transaction_id`) REFERENCES `payment_transactions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_pr_bsu` FOREIGN KEY (`statement_upload_id`) REFERENCES `bank_statement_uploads` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Refunds & Financial Adjustments (Never delete original transactions)
CREATE TABLE IF NOT EXISTS `fee_refunds` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `refund_ref` VARCHAR(50) NOT NULL,
  `student_id` INT UNSIGNED NOT NULL,
  `payment_transaction_id` INT UNSIGNED NOT NULL,
  `student_fee_obligation_id` INT UNSIGNED DEFAULT NULL,
  `academic_year_id` INT UNSIGNED NOT NULL,
  `term_id` INT UNSIGNED NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `refund_method` ENUM('Paystack Refund','Bank Transfer','Cash','Other Approved Refund') NOT NULL DEFAULT 'Bank Transfer',
  `reason` TEXT NOT NULL,
  `gateway_refund_ref` VARCHAR(120) DEFAULT NULL,
  `status` ENUM('Pending','Completed','Failed') NOT NULL DEFAULT 'Pending',
  `processed_by` INT UNSIGNED NOT NULL,
  `processed_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_refund_ref` (`refund_ref`),
  KEY `idx_fr_student` (`student_id`),
  KEY `idx_fr_tx` (`payment_transaction_id`),
  CONSTRAINT `fk_fr_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_fr_tx` FOREIGN KEY (`payment_transaction_id`) REFERENCES `payment_transactions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_fr_user` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `financial_adjustments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `adjustment_ref` VARCHAR(50) NOT NULL,
  `student_id` INT UNSIGNED NOT NULL,
  `student_fee_obligation_id` INT UNSIGNED DEFAULT NULL,
  `payment_transaction_id` INT UNSIGNED DEFAULT NULL,
  `target_obligation_id` INT UNSIGNED DEFAULT NULL,
  `academic_year_id` INT UNSIGNED NOT NULL,
  `term_id` INT UNSIGNED NOT NULL,
  `adjustment_type` ENUM('Credit Adjustment','Debit Correction','Allocation Transfer','Offline Correction') NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `reason` TEXT NOT NULL,
  `old_snapshot` LONGTEXT DEFAULT NULL,
  `new_snapshot` LONGTEXT DEFAULT NULL,
  `authorised_by` INT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_adj_ref` (`adjustment_ref`),
  KEY `idx_fa_student` (`student_id`),
  CONSTRAINT `fk_fa_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_fa_user` FOREIGN KEY (`authorised_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Paystack Webhook Idempotency Log
CREATE TABLE IF NOT EXISTS `paystack_webhook_events` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `event_type` VARCHAR(80) NOT NULL,
  `reference` VARCHAR(120) DEFAULT NULL,
  `event_hash` CHAR(64) NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `signature_valid` TINYINT(1) NOT NULL DEFAULT 0,
  `processed` TINYINT(1) NOT NULL DEFAULT 0,
  `process_result` VARCHAR(255) DEFAULT NULL,
  `received_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `processed_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_event_hash` (`event_hash`),
  KEY `idx_pwe_ref` (`reference`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Financial Audit Logs
CREATE TABLE IF NOT EXISTS `financial_audit_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `role_key` VARCHAR(40) DEFAULT NULL,
  `action` VARCHAR(80) NOT NULL,
  `entity_type` VARCHAR(60) NOT NULL,
  `entity_id` VARCHAR(60) DEFAULT NULL,
  `student_id` INT UNSIGNED DEFAULT NULL,
  `previous_value` LONGTEXT DEFAULT NULL,
  `new_value` LONGTEXT DEFAULT NULL,
  `reason` TEXT DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_fal_entity` (`entity_type`, `entity_id`),
  KEY `idx_fal_student` (`student_id`),
  KEY `idx_fal_date` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================================
-- Safe Non-Destructive Backfill from Legacy Tables (If Not Already Migrated)
-- =========================================================================

-- Backfill legacy fee_notices into fee_definitions
INSERT IGNORE INTO `fee_definitions` (
  `fee_code`, `fee_scope`, `fee_name`, `description`, `academic_year_id`, `term_id`,
  `department_id`, `class_id`, `target_scope`, `fee_category`, `amount`,
  `payment_due_date`, `payment_deadline`, `payment_type`, `allow_partial_payment`,
  `is_instalment_enabled`, `status`, `is_financially_finalised`, `legacy_fee_notice_id`,
  `created_by`, `activated_at`, `created_at`
)
SELECT
  fn.notice_number,
  'Academic',
  fn.title,
  fn.description,
  fn.academic_year_id,
  fn.term_id,
  NULL,
  CASE WHEN fn.target_type = 'Class' THEN fn.target_id ELSE NULL END,
  CASE
    WHEN fn.target_type = 'Class' THEN 'Class'
    WHEN fn.target_type = 'Individual' THEN 'Individual'
    ELSE 'All Students'
  END,
  'Tuition Fees',
  fn.amount,
  fn.due_date,
  fn.due_date,
  'Termly',
  1,
  0,
  IF(fn.is_active = 1, 'Active', 'Inactive'),
  1,
  fn.id,
  fn.created_by,
  fn.created_at,
  fn.created_at
FROM `fee_notices` fn
WHERE NOT EXISTS (
  SELECT 1 FROM `fee_definitions` fd WHERE fd.legacy_fee_notice_id = fn.id
);

-- Backfill legacy student_fee_records into student_fee_obligations
INSERT IGNORE INTO `student_fee_obligations` (
  `student_id`, `fee_definition_id`, `academic_year_id`, `term_id`,
  `class_id_at_assignment`, `department_id_at_assignment`, `fee_scope`,
  `assigned_amount`, `paid_amount`, `adjustment_amount`, `balance`,
  `due_date`, `deadline`, `status`, `is_active`, `assigned_at`
)
SELECT
  sfr.student_id,
  fd.id,
  fn.academic_year_id,
  fn.term_id,
  s.current_class_id,
  s.department_id,
  'Academic',
  sfr.total_due,
  sfr.paid_amount,
  0.00,
  sfr.balance,
  fn.due_date,
  fn.due_date,
  CASE
    WHEN sfr.balance <= 0.00 THEN 'Fully Paid'
    WHEN fn.due_date < CURDATE() AND sfr.balance > 0.00 THEN 'Overdue'
    WHEN sfr.paid_amount > 0.00 THEN 'Partially Paid'
    ELSE 'Not Paid'
  END,
  1,
  sfr.created_at
FROM `student_fee_records` sfr
JOIN `fee_notices` fn ON fn.id = sfr.fee_notice_id
JOIN `fee_definitions` fd ON fd.legacy_fee_notice_id = fn.id
JOIN `students` s ON s.id = sfr.student_id;

-- Backfill legacy fee_payments into payment_transactions
INSERT IGNORE INTO `payment_transactions` (
  `transaction_ref`, `receipt_number`, `student_id`, `parent_id`, `initiated_by_user_id`,
  `academic_year_id`, `term_id`, `fee_definition_id`, `student_fee_obligation_id`,
  `amount`, `currency`, `payment_method`, `payment_channel`, `payment_date`,
  `payment_status`, `verification_status`, `gateway_provider`, `gateway_reference`,
  `verified_by`, `verified_at`, `paid_at`, `notes`, `legacy_fee_payment_id`, `created_at`
)
SELECT
  CONCAT('LEGACY-', fp.receipt_number),
  fp.receipt_number,
  fp.student_id,
  (SELECT sp.parent_id FROM `student_parents` sp WHERE sp.student_id = fp.student_id ORDER BY sp.is_primary DESC LIMIT 1),
  fp.recorded_by,
  fn.academic_year_id,
  fn.term_id,
  fd.id,
  sfo.id,
  fp.amount_paid,
  'GHS',
  CASE
    WHEN fp.payment_method_note LIKE '%Cash%' THEN 'Cash'
    WHEN fp.payment_method_note LIKE '%Bank%' OR fp.payment_method_note LIKE '%Wire%' OR fp.payment_method_note LIKE '%Cheque%' THEN 'Bank Transfer'
    ELSE 'Other Approved Offline Payment'
  END,
  fp.payment_method_note,
  fp.payment_date,
  'Successful',
  'Verified',
  'manual',
  fp.reference_number,
  fp.recorded_by,
  fp.created_at,
  fp.created_at,
  fp.notes,
  fp.id,
  fp.created_at
FROM `fee_payments` fp
JOIN `student_fee_records` sfr ON sfr.id = fp.student_fee_record_id
JOIN `fee_notices` fn ON fn.id = sfr.fee_notice_id
JOIN `fee_definitions` fd ON fd.legacy_fee_notice_id = fn.id
JOIN `student_fee_obligations` sfo ON sfo.student_id = fp.student_id AND sfo.fee_definition_id = fd.id
WHERE NOT EXISTS (
  SELECT 1 FROM `payment_transactions` pt WHERE pt.legacy_fee_payment_id = fp.id
);

-- Backfill payment_allocations for backfilled legacy transactions
INSERT IGNORE INTO `payment_allocations` (
  `payment_transaction_id`, `student_fee_obligation_id`, `student_id`,
  `allocated_amount`, `status`, `allocated_by`, `allocation_note`, `created_at`
)
SELECT
  pt.id,
  pt.student_fee_obligation_id,
  pt.student_id,
  pt.amount,
  'Active',
  pt.verified_by,
  'Backfilled from legacy fee_payments record',
  pt.created_at
FROM `payment_transactions` pt
WHERE pt.legacy_fee_payment_id IS NOT NULL
  AND pt.student_fee_obligation_id IS NOT NULL
  AND NOT EXISTS (
    SELECT 1 FROM `payment_allocations` pa WHERE pa.payment_transaction_id = pt.id
  );

-- Backfill school_income_records for backfilled legacy transactions
INSERT IGNORE INTO `school_income_records` (
  `income_ref`, `title`, `category`, `source_type`, `amount`, `income_date`,
  `payment_method`, `reference_number`, `related_transaction_id`, `notes`, `recorded_by`, `created_at`
)
SELECT
  CONCAT('INC-', pt.receipt_number),
  CONCAT('Fee Payment - ', fd.fee_name),
  fd.fee_category,
  IF(fd.fee_scope = 'Additional', 'Additional Fee Collection', 'Fee Collection'),
  pt.amount,
  pt.payment_date,
  pt.payment_method,
  pt.transaction_ref,
  pt.id,
  pt.notes,
  COALESCE(pt.verified_by, 1),
  pt.created_at
FROM `payment_transactions` pt
JOIN `fee_definitions` fd ON fd.id = pt.fee_definition_id
WHERE pt.payment_status = 'Successful'
  AND NOT EXISTS (
    SELECT 1 FROM `school_income_records` sir WHERE sir.related_transaction_id = pt.id
  );
