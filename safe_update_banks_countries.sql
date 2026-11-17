-- ============================================================================
--  SAFE UPDATE: Bank & Country Management
--  Database: zentroca_heritagecrowncu
--
--  This file is 100% NON-DESTRUCTIVE:
--    * It only ADDS a new column and a new table.
--    * It NEVER deletes, truncates or overwrites existing rows.
--    * Existing bank rows are simply tagged with the default country
--      "United States of America" (they are all US banks), so current
--      behaviour on the site is preserved.
--
--  Safe to run more than once (idempotent). Run it once with phpMyAdmin / CLI.
-- ============================================================================

-- ---------------------------------------------------------------------------
-- 1) Add a `country` column to `list_banks`
--    Guarded with information_schema so it works on both MySQL and MariaDB
--    and does not error if the column already exists.
-- ---------------------------------------------------------------------------
SET @col_exists := (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME   = 'list_banks'
      AND COLUMN_NAME  = 'country'
);

SET @ddl := IF(
    @col_exists = 0,
    'ALTER TABLE `list_banks` ADD COLUMN `country` VARCHAR(225) NOT NULL DEFAULT ''United States of America'' AFTER `bank_name`',
    'SELECT ''column list_banks.country already exists'' AS info'
);

PREPARE stmt FROM @ddl;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Tag any legacy rows that somehow have an empty country (adds data, never removes)
UPDATE `list_banks` SET `country` = 'United States of America' WHERE `country` = '' OR `country` IS NULL;

-- ---------------------------------------------------------------------------
-- 2) New table `countries` — countries the admin allows users to sign up with
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `countries` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `country_name` varchar(225) NOT NULL,
    `status` enum('active','inactive') NOT NULL DEFAULT 'active',
    `created_at` datetime NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_country_name` (`country_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- ---------------------------------------------------------------------------
-- 3) Seed the countries table with the countries currently offered at signup.
--    INSERT IGNORE => existing rows are never touched, duplicates are skipped.
--    (United States of America is intentionally listed first & kept active.)
-- ---------------------------------------------------------------------------
INSERT IGNORE INTO `countries` (`country_name`, `status`) VALUES
('United States of America', 'active'),
('United Kingdom', 'active'),
('Canada', 'active'),
('Australia', 'active'),
('Germany', 'active'),
('France', 'active'),
('Switzerland', 'active'),
('Singapore', 'active'),
('United Arab Emirates', 'active'),
('Japan', 'active'),
('China', 'active'),
('India', 'active'),
('Brazil', 'active'),
('South Africa', 'active'),
('Other', 'active');

-- ============================================================================
--  DONE. After running this file the admin panel ("Banks List" and
--  "Signup Countries" under Settings) is fully functional.
-- ============================================================================
