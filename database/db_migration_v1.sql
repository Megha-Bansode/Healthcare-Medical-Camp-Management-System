-- =======================================================================
-- SwasthyaSetu HMCMS — Database Integrity & Performance Migration
-- Version: db_migration_v1.0
-- Date: 2026-07-25
-- Author: Database Integrity Audit
--
-- SAFETY RULES APPLIED:
--   - No tables are dropped
--   - No columns are removed
--   - No primary keys are altered
--   - No production data is deleted
--   - All changes are backward-compatible
--   - Every ALTER uses IF NOT EXISTS / IF EXISTS guards where possible
--   - FKs are added only after verifying no orphan data exists
-- =======================================================================

USE `hmcms_db`;

-- -----------------------------------------------------------------------
-- ISSUE DB-01 [CRITICAL]: User id=6 has role='superadmin' (no hyphen).
-- The entire auth system (check_auth, login_api, session) uses 'super-admin'.
-- This user can never log in. Fix: normalize the role value.
-- Risk: LOW — only corrects an invalid role string to the canonical form.
-- -----------------------------------------------------------------------
UPDATE `users`
SET `role` = 'super-admin'
WHERE `role` = 'superadmin';

-- Verify: show any remaining non-canonical roles
-- SELECT id, username, role FROM users WHERE role NOT IN ('super-admin','camp-admin','doctor','health-worker','citizen');


-- -----------------------------------------------------------------------
-- ISSUE DB-02 [HIGH]: Missing index on users.role
-- Every login and every check_auth() normalizes and checks role.
-- Without an index, all role-based queries do full table scans.
-- -----------------------------------------------------------------------
-- Check if index already exists before adding (safe guard)
SET @db_idx_users_role = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = 'hmcms_db'
      AND TABLE_NAME   = 'users'
      AND INDEX_NAME   = 'idx_users_role'
);
SET @sql_users_role = IF(@db_idx_users_role = 0,
    'ALTER TABLE `users` ADD INDEX `idx_users_role` (`role`)',
    'SELECT "idx_users_role already exists" AS info'
);
PREPARE stmt FROM @sql_users_role;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


-- -----------------------------------------------------------------------
-- ISSUE DB-03 [HIGH]: Missing index on users.status
-- Every activated-user filter, inactive-account check on login, and
-- user list filter queries use WHERE status='Active'.
-- -----------------------------------------------------------------------
SET @db_idx_users_status = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = 'hmcms_db'
      AND TABLE_NAME   = 'users'
      AND INDEX_NAME   = 'idx_users_status'
);
SET @sql_users_status = IF(@db_idx_users_status = 0,
    'ALTER TABLE `users` ADD INDEX `idx_users_status` (`status`)',
    'SELECT "idx_users_status already exists" AS info'
);
PREPARE stmt FROM @sql_users_status;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


-- -----------------------------------------------------------------------
-- ISSUE DB-04 [MEDIUM]: activity_logs has no user_id column.
-- Cannot trace which user performed which action.
-- Add user_id as nullable INT (backward-compatible — existing rows get NULL).
-- -----------------------------------------------------------------------
SET @col_activity_user_id = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = 'hmcms_db'
      AND TABLE_NAME   = 'activity_logs'
      AND COLUMN_NAME  = 'user_id'
);
SET @sql_activity_user_id = IF(@col_activity_user_id = 0,
    'ALTER TABLE `activity_logs` ADD COLUMN `user_id` INT DEFAULT NULL AFTER `id`',
    'SELECT "activity_logs.user_id already exists" AS info'
);
PREPARE stmt FROM @sql_activity_user_id;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add index on activity_logs.created_at for latest-activity queries
SET @db_idx_activity_created = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = 'hmcms_db'
      AND TABLE_NAME   = 'activity_logs'
      AND INDEX_NAME   = 'idx_activity_created_at'
);
SET @sql_activity_created = IF(@db_idx_activity_created = 0,
    'ALTER TABLE `activity_logs` ADD INDEX `idx_activity_created_at` (`created_at`)',
    'SELECT "idx_activity_created_at already exists" AS info'
);
PREPARE stmt FROM @sql_activity_created;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add index on activity_logs.action_type for filtering by event type
SET @db_idx_activity_type = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = 'hmcms_db'
      AND TABLE_NAME   = 'activity_logs'
      AND INDEX_NAME   = 'idx_activity_action_type'
);
SET @sql_activity_type = IF(@db_idx_activity_type = 0,
    'ALTER TABLE `activity_logs` ADD INDEX `idx_activity_action_type` (`action_type`)',
    'SELECT "idx_activity_action_type already exists" AS info'
);
PREPARE stmt FROM @sql_activity_type;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


-- -----------------------------------------------------------------------
-- ISSUE DB-05 [HIGH]: camp_worker_assignments.camp_id — no FK to camps.
-- Orphaned worker assignments can exist if a camp is deleted.
-- Verified: 0 orphan records exist. Safe to add FK.
-- ON DELETE CASCADE: if a camp is deleted, its worker assignments go too.
-- ON UPDATE CASCADE: if camp.id changes (unlikely but safe), FK follows.
-- -----------------------------------------------------------------------
SET @db_fk_worker_camp = (
    SELECT COUNT(*)
    FROM information_schema.TABLE_CONSTRAINTS
    WHERE TABLE_SCHEMA   = 'hmcms_db'
      AND TABLE_NAME     = 'camp_worker_assignments'
      AND CONSTRAINT_NAME = 'fk_worker_assignment_camp'
      AND CONSTRAINT_TYPE = 'FOREIGN KEY'
);
SET @sql_fk_worker_camp = IF(@db_fk_worker_camp = 0,
    'ALTER TABLE `camp_worker_assignments` ADD CONSTRAINT `fk_worker_assignment_camp` FOREIGN KEY (`camp_id`) REFERENCES `camps` (`id`) ON DELETE CASCADE ON UPDATE CASCADE',
    'SELECT "fk_worker_assignment_camp already exists" AS info'
);
PREPARE stmt FROM @sql_fk_worker_camp;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- FK: camp_worker_assignments.user_id → users.id
-- ON DELETE CASCADE: if a user is deleted, their camp assignments are removed.
SET @db_fk_worker_user = (
    SELECT COUNT(*)
    FROM information_schema.TABLE_CONSTRAINTS
    WHERE TABLE_SCHEMA   = 'hmcms_db'
      AND TABLE_NAME     = 'camp_worker_assignments'
      AND CONSTRAINT_NAME = 'fk_worker_assignment_user'
      AND CONSTRAINT_TYPE = 'FOREIGN KEY'
);
SET @sql_fk_worker_user = IF(@db_fk_worker_user = 0,
    'ALTER TABLE `camp_worker_assignments` ADD CONSTRAINT `fk_worker_assignment_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE',
    'SELECT "fk_worker_assignment_user already exists" AS info'
);
PREPARE stmt FROM @sql_fk_worker_user;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


-- -----------------------------------------------------------------------
-- ISSUE DB-06 [HIGH]: camp_notifications.camp_id — no FK to camps.
-- Verified: 0 orphan notification records exist. Safe to add FK.
-- ON DELETE SET NULL: if a camp is deleted, notification is kept but
-- camp_id is nulled (notifications may have system-wide relevance).
-- -----------------------------------------------------------------------
SET @db_fk_notif_camp = (
    SELECT COUNT(*)
    FROM information_schema.TABLE_CONSTRAINTS
    WHERE TABLE_SCHEMA   = 'hmcms_db'
      AND TABLE_NAME     = 'camp_notifications'
      AND CONSTRAINT_NAME = 'fk_notification_camp'
      AND CONSTRAINT_TYPE = 'FOREIGN KEY'
);
SET @sql_fk_notif_camp = IF(@db_fk_notif_camp = 0,
    'ALTER TABLE `camp_notifications` ADD CONSTRAINT `fk_notification_camp` FOREIGN KEY (`camp_id`) REFERENCES `camps` (`id`) ON DELETE SET NULL ON UPDATE CASCADE',
    'SELECT "fk_notification_camp already exists" AS info'
);
PREPARE stmt FROM @sql_fk_notif_camp;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- FK: camp_notifications.created_by → users.id
-- ON DELETE SET NULL: keep notification history if creator's account is removed.
SET @db_fk_notif_user = (
    SELECT COUNT(*)
    FROM information_schema.TABLE_CONSTRAINTS
    WHERE TABLE_SCHEMA   = 'hmcms_db'
      AND TABLE_NAME     = 'camp_notifications'
      AND CONSTRAINT_NAME = 'fk_notification_created_by'
      AND CONSTRAINT_TYPE = 'FOREIGN KEY'
);
SET @sql_fk_notif_user = IF(@db_fk_notif_user = 0,
    'ALTER TABLE `camp_notifications` ADD CONSTRAINT `fk_notification_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE',
    'SELECT "fk_notification_created_by already exists" AS info'
);
PREPARE stmt FROM @sql_fk_notif_user;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


-- -----------------------------------------------------------------------
-- ISSUE DB-07 [HIGH]: citizen_camp_registrations.camp_id — no FK to camps.
-- citizen_camp_registrations.user_id — no FK to users.
-- Verified: 0 records in this table. Safe to add FKs.
-- -----------------------------------------------------------------------
SET @db_fk_citizen_camp = (
    SELECT COUNT(*)
    FROM information_schema.TABLE_CONSTRAINTS
    WHERE TABLE_SCHEMA   = 'hmcms_db'
      AND TABLE_NAME     = 'citizen_camp_registrations'
      AND CONSTRAINT_NAME = 'fk_citizen_reg_camp'
      AND CONSTRAINT_TYPE = 'FOREIGN KEY'
);
SET @sql_fk_citizen_camp = IF(@db_fk_citizen_camp = 0,
    'ALTER TABLE `citizen_camp_registrations` ADD CONSTRAINT `fk_citizen_reg_camp` FOREIGN KEY (`camp_id`) REFERENCES `camps` (`id`) ON DELETE CASCADE ON UPDATE CASCADE',
    'SELECT "fk_citizen_reg_camp already exists" AS info'
);
PREPARE stmt FROM @sql_fk_citizen_camp;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @db_fk_citizen_user = (
    SELECT COUNT(*)
    FROM information_schema.TABLE_CONSTRAINTS
    WHERE TABLE_SCHEMA   = 'hmcms_db'
      AND TABLE_NAME     = 'citizen_camp_registrations'
      AND CONSTRAINT_NAME = 'fk_citizen_reg_user'
      AND CONSTRAINT_TYPE = 'FOREIGN KEY'
);
SET @sql_fk_citizen_user = IF(@db_fk_citizen_user = 0,
    'ALTER TABLE `citizen_camp_registrations` ADD CONSTRAINT `fk_citizen_reg_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE',
    'SELECT "fk_citizen_reg_user already exists" AS info'
);
PREPARE stmt FROM @sql_fk_citizen_user;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


-- -----------------------------------------------------------------------
-- ISSUE DB-08 [MEDIUM]: camp_assistance_tasks.worker_id — no FK to users.
-- -----------------------------------------------------------------------
SET @db_fk_task_worker = (
    SELECT COUNT(*)
    FROM information_schema.TABLE_CONSTRAINTS
    WHERE TABLE_SCHEMA   = 'hmcms_db'
      AND TABLE_NAME     = 'camp_assistance_tasks'
      AND CONSTRAINT_NAME = 'fk_task_worker'
      AND CONSTRAINT_TYPE = 'FOREIGN KEY'
);
SET @sql_fk_task_worker = IF(@db_fk_task_worker = 0,
    'ALTER TABLE `camp_assistance_tasks` ADD CONSTRAINT `fk_task_worker` FOREIGN KEY (`worker_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE',
    'SELECT "fk_task_worker already exists" AS info'
);
PREPARE stmt FROM @sql_fk_task_worker;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


-- -----------------------------------------------------------------------
-- ISSUE DB-09 [MEDIUM]: medicines table has no index on status or category.
-- The inventory module filters by both on every page load.
-- -----------------------------------------------------------------------
SET @db_idx_med_status = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = 'hmcms_db'
      AND TABLE_NAME   = 'medicines'
      AND INDEX_NAME   = 'idx_medicines_status'
);
SET @sql_med_status = IF(@db_idx_med_status = 0,
    'ALTER TABLE `medicines` ADD INDEX `idx_medicines_status` (`status`)',
    'SELECT "idx_medicines_status already exists" AS info'
);
PREPARE stmt FROM @sql_med_status;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @db_idx_med_cat = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = 'hmcms_db'
      AND TABLE_NAME   = 'medicines'
      AND INDEX_NAME   = 'idx_medicines_category'
);
SET @sql_med_cat = IF(@db_idx_med_cat = 0,
    'ALTER TABLE `medicines` ADD INDEX `idx_medicines_category` (`category`)',
    'SELECT "idx_medicines_category already exists" AS info'
);
PREPARE stmt FROM @sql_med_cat;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Composite index for expiry monitoring queries (expiry_date + status)
SET @db_idx_med_exp = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = 'hmcms_db'
      AND TABLE_NAME   = 'medicines'
      AND INDEX_NAME   = 'idx_medicines_expiry_status'
);
SET @sql_med_exp = IF(@db_idx_med_exp = 0,
    'ALTER TABLE `medicines` ADD INDEX `idx_medicines_expiry_status` (`expiry_date`, `status`)',
    'SELECT "idx_medicines_expiry_status already exists" AS info'
);
PREPARE stmt FROM @sql_med_exp;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


-- -----------------------------------------------------------------------
-- ISSUE DB-10 [MEDIUM]: camps table has no index on status or start_date.
-- Monitoring module filters camps by status and date on every page load.
-- -----------------------------------------------------------------------
SET @db_idx_camp_status = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = 'hmcms_db'
      AND TABLE_NAME   = 'camps'
      AND INDEX_NAME   = 'idx_camps_status'
);
SET @sql_camp_status = IF(@db_idx_camp_status = 0,
    'ALTER TABLE `camps` ADD INDEX `idx_camps_status` (`status`)',
    'SELECT "idx_camps_status already exists" AS info'
);
PREPARE stmt FROM @sql_camp_status;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Composite index: status + start_date (used by upcoming/past camp filters)
SET @db_idx_camp_date = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = 'hmcms_db'
      AND TABLE_NAME   = 'camps'
      AND INDEX_NAME   = 'idx_camps_status_dates'
);
SET @sql_camp_date = IF(@db_idx_camp_date = 0,
    'ALTER TABLE `camps` ADD INDEX `idx_camps_status_dates` (`status`, `start_date`, `end_date`)',
    'SELECT "idx_camps_status_dates already exists" AS info'
);
PREPARE stmt FROM @sql_camp_date;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


-- -----------------------------------------------------------------------
-- ISSUE DB-11 [MEDIUM]: password_resets has no index on email.
-- Token-by-email lookups (reset form validation) do full table scans.
-- -----------------------------------------------------------------------
SET @db_idx_pr_email = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = 'hmcms_db'
      AND TABLE_NAME   = 'password_resets'
      AND INDEX_NAME   = 'idx_password_resets_email'
);
SET @sql_pr_email = IF(@db_idx_pr_email = 0,
    'ALTER TABLE `password_resets` ADD INDEX `idx_password_resets_email` (`email`)',
    'SELECT "idx_password_resets_email already exists" AS info'
);
PREPARE stmt FROM @sql_pr_email;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add index on expires_at for cleaning up expired tokens
SET @db_idx_pr_expires = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = 'hmcms_db'
      AND TABLE_NAME   = 'password_resets'
      AND INDEX_NAME   = 'idx_password_resets_expires'
);
SET @sql_pr_expires = IF(@db_idx_pr_expires = 0,
    'ALTER TABLE `password_resets` ADD INDEX `idx_password_resets_expires` (`expires_at`)',
    'SELECT "idx_password_resets_expires already exists" AS info'
);
PREPARE stmt FROM @sql_pr_expires;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


-- -----------------------------------------------------------------------
-- ISSUE DB-12 [LOW]: clinical_patients has no index on verification_status
-- or attendance_status — health worker verification/attendance pages filter
-- by these columns on every page load.
-- -----------------------------------------------------------------------
SET @db_idx_cp_ver = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = 'hmcms_db'
      AND TABLE_NAME   = 'clinical_patients'
      AND INDEX_NAME   = 'idx_clinical_patient_verification'
);
SET @sql_cp_ver = IF(@db_idx_cp_ver = 0,
    'ALTER TABLE `clinical_patients` ADD INDEX `idx_clinical_patient_verification` (`verification_status`)',
    'SELECT "idx_clinical_patient_verification already exists" AS info'
);
PREPARE stmt FROM @sql_cp_ver;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @db_idx_cp_att = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = 'hmcms_db'
      AND TABLE_NAME   = 'clinical_patients'
      AND INDEX_NAME   = 'idx_clinical_patient_attendance'
);
SET @sql_cp_att = IF(@db_idx_cp_att = 0,
    'ALTER TABLE `clinical_patients` ADD INDEX `idx_clinical_patient_attendance` (`attendance_status`)',
    'SELECT "idx_clinical_patient_attendance already exists" AS info'
);
PREPARE stmt FROM @sql_cp_att;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


-- -----------------------------------------------------------------------
-- ISSUE DB-13 [MEDIUM]: clinical_diagnoses has no standalone index on
-- doctor_id. The FK index from platform_schema exists but the composite
-- idx_clinical_diagnoses_patient_visit is (patient_id, visit_date).
-- Doctor performance analytics query filters by doctor_id alone.
-- -----------------------------------------------------------------------
SET @db_idx_cd_doctor = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = 'hmcms_db'
      AND TABLE_NAME   = 'clinical_diagnoses'
      AND INDEX_NAME   = 'idx_clinical_diagnoses_doctor_visit'
);
SET @sql_cd_doctor = IF(@db_idx_cd_doctor = 0,
    'ALTER TABLE `clinical_diagnoses` ADD INDEX `idx_clinical_diagnoses_doctor_visit` (`doctor_id`, `visit_date`)',
    'SELECT "idx_clinical_diagnoses_doctor_visit already exists" AS info'
);
PREPARE stmt FROM @sql_cd_doctor;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


-- -----------------------------------------------------------------------
-- ISSUE DB-14 [LOW]: users table has no index on created_at.
-- user_list.php orders by created_at DESC — this triggers a filesort.
-- -----------------------------------------------------------------------
SET @db_idx_users_created = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = 'hmcms_db'
      AND TABLE_NAME   = 'users'
      AND INDEX_NAME   = 'idx_users_created_at'
);
SET @sql_users_created = IF(@db_idx_users_created = 0,
    'ALTER TABLE `users` ADD INDEX `idx_users_created_at` (`created_at` DESC)',
    'SELECT "idx_users_created_at already exists" AS info'
);
PREPARE stmt FROM @sql_users_created;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


-- -----------------------------------------------------------------------
-- ISSUE DB-15 [LOW]: settings table has no index on setting_key beyond
-- the UNIQUE constraint (which implicitly creates an index — already OK).
-- No action needed.

-- ISSUE DB-16 [LOW]: centers.status has no index. User list + dashboard
-- filters by status frequently.
-- -----------------------------------------------------------------------
SET @db_idx_centers_status = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = 'hmcms_db'
      AND TABLE_NAME   = 'centers'
      AND INDEX_NAME   = 'idx_centers_status'
);
SET @sql_centers_status = IF(@db_idx_centers_status = 0,
    'ALTER TABLE `centers` ADD INDEX `idx_centers_status` (`status`)',
    'SELECT "idx_centers_status already exists" AS info'
);
PREPARE stmt FROM @sql_centers_status;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


-- -----------------------------------------------------------------------
-- VERIFICATION QUERIES
-- Run these after applying the migration to confirm all changes.
-- -----------------------------------------------------------------------

-- 1. Confirm no bad roles remain
SELECT 'bad_roles' AS check_name, COUNT(*) AS count
FROM `users`
WHERE `role` NOT IN ('super-admin','camp-admin','doctor','health-worker','citizen');

-- 2. Confirm all FK constraints
SELECT TABLE_NAME, CONSTRAINT_NAME
FROM information_schema.TABLE_CONSTRAINTS
WHERE TABLE_SCHEMA = 'hmcms_db'
  AND CONSTRAINT_TYPE = 'FOREIGN KEY'
ORDER BY TABLE_NAME;

-- 3. Confirm all new indexes
SELECT TABLE_NAME, INDEX_NAME, COLUMN_NAME
FROM information_schema.STATISTICS
WHERE TABLE_SCHEMA = 'hmcms_db'
  AND INDEX_NAME LIKE 'idx_%'
ORDER BY TABLE_NAME, INDEX_NAME;

-- 4. Confirm activity_logs has user_id column
SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = 'hmcms_db'
  AND TABLE_NAME   = 'activity_logs'
  AND COLUMN_NAME  = 'user_id';

-- END OF MIGRATION
