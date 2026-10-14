-- ==============================================================================
-- DATABASE KYC VERIFICATION PATCH
-- Application: Heritage Crown Credit Union / Online Banking
-- Purpose: Safely adds KYC verification tables and user columns without 
--          affecting, modifying, or deleting any existing user records or data.
-- ==============================================================================

-- 1. Create dedicated KYC Applications table for audit trail and history
CREATE TABLE IF NOT EXISTS `kyc_applications` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `full_name` VARCHAR(255) NOT NULL,
  `ssn` VARCHAR(100) NOT NULL,
  `id_type` VARCHAR(100) NOT NULL DEFAULT 'National ID / Driver License',
  `id_front` TEXT NOT NULL,
  `id_back` TEXT DEFAULT NULL,
  `selfie_image` TEXT NOT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'pending' COMMENT 'pending, approved, rejected',
  `admin_remark` TEXT DEFAULT NULL,
  `submitted_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `reviewed_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_kyc_user_id` (`user_id`),
  KEY `idx_kyc_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Safely add KYC tracking columns to existing `users` table
--    Uses conditional checks via stored procedure to ensure columns are only 
--    added if they do not already exist, preserving 100% of existing data.
DELIMITER $$

DROP PROCEDURE IF EXISTS `SafeAddKycColumns`$$

CREATE PROCEDURE `SafeAddKycColumns`()
BEGIN
    -- Check and add kyc_status column
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.COLUMNS 
        WHERE TABLE_SCHEMA = DATABASE() 
        AND TABLE_NAME = 'users' 
        AND COLUMN_NAME = 'kyc_status'
    ) THEN
        ALTER TABLE `users` ADD COLUMN `kyc_status` VARCHAR(30) NOT NULL DEFAULT 'unsubmitted';
    END IF;

    -- Check and add kyc_notes column (for admin rejection feedback / notes)
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.COLUMNS 
        WHERE TABLE_SCHEMA = DATABASE() 
        AND TABLE_NAME = 'users' 
        AND COLUMN_NAME = 'kyc_notes'
    ) THEN
        ALTER TABLE `users` ADD COLUMN `kyc_notes` TEXT DEFAULT NULL;
    END IF;

    -- Check and add kyc_submitted_at column
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.COLUMNS 
        WHERE TABLE_SCHEMA = DATABASE() 
        AND TABLE_NAME = 'users' 
        AND COLUMN_NAME = 'kyc_submitted_at'
    ) THEN
        ALTER TABLE `users` ADD COLUMN `kyc_submitted_at` DATETIME DEFAULT NULL;
    END IF;

    -- Check and add kyc_reviewed_at column
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.COLUMNS 
        WHERE TABLE_SCHEMA = DATABASE() 
        AND TABLE_NAME = 'users' 
        AND COLUMN_NAME = 'kyc_reviewed_at'
    ) THEN
        ALTER TABLE `users` ADD COLUMN `kyc_reviewed_at` DATETIME DEFAULT NULL;
    END IF;
END$$

DELIMITER ;

-- Execute the safe column addition
CALL `SafeAddKycColumns`();

-- Clean up the temporary procedure
DROP PROCEDURE IF EXISTS `SafeAddKycColumns`;

-- ==============================================================================
-- END OF KYC PATCH
-- ==============================================================================
