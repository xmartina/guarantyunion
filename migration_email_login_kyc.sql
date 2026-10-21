-- =============================================================================
-- Heritage Crown Credit Union — Database Migration Script
-- Version: 2026-10-21
-- Description: Supports email-based login and KYC email notifications.
--
-- SAFE TO RUN ON EXISTING DATA:
--   - No existing columns are dropped or altered.
--   - No existing rows are modified.
--   - Uses IF NOT EXISTS / IGNORE so re-running is safe.
-- =============================================================================

-- Ensure we are on the correct database
USE `zentroca_heritagecrowncu`;

-- ─────────────────────────────────────────────────────────────────────────────
-- 1. Add index on `users`.`acct_email` for fast email-based login lookups.
--    The column already exists; we only need to index it if not yet indexed.
-- ─────────────────────────────────────────────────────────────────────────────

DROP PROCEDURE IF EXISTS `sp_add_email_index`;

DELIMITER //
CREATE PROCEDURE `sp_add_email_index`()
BEGIN
    IF NOT EXISTS (
        SELECT 1
        FROM   information_schema.STATISTICS
        WHERE  table_schema = DATABASE()
          AND  table_name   = 'users'
          AND  index_name   = 'idx_users_acct_email'
    ) THEN
        ALTER TABLE `users`
            ADD INDEX `idx_users_acct_email` (`acct_email`);
    END IF;
END //
DELIMITER ;

CALL `sp_add_email_index`();
DROP PROCEDURE IF EXISTS `sp_add_email_index`;


-- ─────────────────────────────────────────────────────────────────────────────
-- 2. Ensure KYC-related columns exist on `users` table.
-- ─────────────────────────────────────────────────────────────────────────────

DROP PROCEDURE IF EXISTS `sp_ensure_kyc_columns`;

DELIMITER //
CREATE PROCEDURE `sp_ensure_kyc_columns`()
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.COLUMNS
        WHERE table_schema = DATABASE() AND table_name = 'users' AND column_name = 'kyc_status'
    ) THEN
        ALTER TABLE `users` ADD COLUMN `kyc_status` VARCHAR(30) NOT NULL DEFAULT 'unsubmitted';
    END IF;

    IF NOT EXISTS (
        SELECT 1 FROM information_schema.COLUMNS
        WHERE table_schema = DATABASE() AND table_name = 'users' AND column_name = 'kyc_notes'
    ) THEN
        ALTER TABLE `users` ADD COLUMN `kyc_notes` TEXT DEFAULT NULL;
    END IF;

    IF NOT EXISTS (
        SELECT 1 FROM information_schema.COLUMNS
        WHERE table_schema = DATABASE() AND table_name = 'users' AND column_name = 'kyc_submitted_at'
    ) THEN
        ALTER TABLE `users` ADD COLUMN `kyc_submitted_at` DATETIME DEFAULT NULL;
    END IF;

    IF NOT EXISTS (
        SELECT 1 FROM information_schema.COLUMNS
        WHERE table_schema = DATABASE() AND table_name = 'users' AND column_name = 'kyc_reviewed_at'
    ) THEN
        ALTER TABLE `users` ADD COLUMN `kyc_reviewed_at` DATETIME DEFAULT NULL;
    END IF;
END //
DELIMITER ;

CALL `sp_ensure_kyc_columns`();
DROP PROCEDURE IF EXISTS `sp_ensure_kyc_columns`;


-- ─────────────────────────────────────────────────────────────────────────────
-- 3. Ensure kyc_applications table exists
-- ─────────────────────────────────────────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `kyc_applications` (
    `id`            INT(11)      NOT NULL AUTO_INCREMENT,
    `user_id`       INT(11)      NOT NULL,
    `full_name`     VARCHAR(255) NOT NULL,
    `ssn`           VARCHAR(100) NOT NULL,
    `id_type`       VARCHAR(100) NOT NULL DEFAULT 'National ID / Driver License',
    `id_front`      TEXT         NOT NULL,
    `id_back`       TEXT         DEFAULT NULL,
    `selfie_image`  TEXT         NOT NULL,
    `status`        VARCHAR(30)  NOT NULL DEFAULT 'pending',
    `admin_remark`  TEXT         DEFAULT NULL,
    `submitted_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `reviewed_at`   DATETIME     DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_kyc_user_id` (`user_id`),
    KEY `idx_kyc_status`  (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================================================
-- END OF MIGRATION
-- =============================================================================
