<?php
/**
 * KYC Helper Functions
 * Heritage Crown Credit Union - Identity Verification System
 */

if (!defined('KYC_UPLOAD_DIR')) {
    define('KYC_UPLOAD_DIR', dirname(__DIR__) . '/assets/idcard/');
}

/**
 * Self-healing DB check: Ensures required table and columns exist
 * without needing manual SQL import if not yet run.
 */
function ensureKycSchema($conn) {
    static $checked = false;
    if ($checked) return;
    $checked = true;

    try {
        // Create kyc_applications table if it doesn't exist
        $conn->exec("CREATE TABLE IF NOT EXISTS `kyc_applications` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `user_id` INT(11) NOT NULL,
            `full_name` VARCHAR(255) NOT NULL,
            `ssn` VARCHAR(100) NOT NULL,
            `id_type` VARCHAR(100) NOT NULL DEFAULT 'National ID / Driver License',
            `id_front` TEXT NOT NULL,
            `id_back` TEXT DEFAULT NULL,
            `selfie_image` TEXT NOT NULL,
            `status` VARCHAR(30) NOT NULL DEFAULT 'pending',
            `admin_remark` TEXT DEFAULT NULL,
            `submitted_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `reviewed_at` DATETIME DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `idx_kyc_user_id` (`user_id`),
            KEY `idx_kyc_status` (`status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // Safely check and add columns to users table
        $columnsStmt = $conn->query("SHOW COLUMNS FROM `users` LIKE 'kyc_status'");
        if ($columnsStmt && $columnsStmt->rowCount() === 0) {
            $conn->exec("ALTER TABLE `users` ADD COLUMN `kyc_status` VARCHAR(30) NOT NULL DEFAULT 'unsubmitted'");
        }

        $notesStmt = $conn->query("SHOW COLUMNS FROM `users` LIKE 'kyc_notes'");
        if ($notesStmt && $notesStmt->rowCount() === 0) {
            $conn->exec("ALTER TABLE `users` ADD COLUMN `kyc_notes` TEXT DEFAULT NULL");
        }

        $subStmt = $conn->query("SHOW COLUMNS FROM `users` LIKE 'kyc_submitted_at'");
        if ($subStmt && $subStmt->rowCount() === 0) {
            $conn->exec("ALTER TABLE `users` ADD COLUMN `kyc_submitted_at` DATETIME DEFAULT NULL");
        }

        $revStmt = $conn->query("SHOW COLUMNS FROM `users` LIKE 'kyc_reviewed_at'");
        if ($revStmt && $revStmt->rowCount() === 0) {
            $conn->exec("ALTER TABLE `users` ADD COLUMN `kyc_reviewed_at` DATETIME DEFAULT NULL");
        }
    } catch (Exception $e) {
        error_log("KYC Schema check notice: " . $e->getMessage());
    }
}

/**
 * Save an uploaded file or base64 canvas snapshot to KYC directory
 *
 * @param array|string $source $_FILES['field'] array OR base64 data string
 * @param string $prefix file prefix e.g. 'front', 'back', 'selfie'
 * @param int|string $userId user identifier
 * @return string|false Saved filename on success, false on failure
 */
function saveKycImage($source, $prefix, $userId) {
    $dir = KYC_UPLOAD_DIR;
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }

    $cleanUserId = preg_replace('/[^0-9]/', '', (string)$userId);
    if (empty($cleanUserId)) $cleanUserId = 'usr';
    $timestamp = time() . '_' . mt_rand(1000, 9999);

    // Case 1: Base64 data URL string from live camera snapshot
    if (is_string($source) && preg_match('/^data:image\/(png|jpeg|jpg|webp);base64,/', $source, $matches)) {
        $ext = ($matches[1] === 'jpeg') ? 'jpg' : $matches[1];
        $base64Data = substr($source, strpos($source, ',') + 1);
        $decoded = base64_decode($base64Data);
        if ($decoded === false) {
            return false;
        }

        $fileName = "kyc_{$prefix}_{$cleanUserId}_{$timestamp}.{$ext}";
        $filePath = $dir . $fileName;
        if (file_put_contents($filePath, $decoded) !== false) {
            return $fileName;
        }
        return false;
    }

    // Case 2: Standard $_FILES upload array
    if (is_array($source) && isset($source['tmp_name']) && !empty($source['tmp_name']) && $source['error'] === UPLOAD_ERR_OK) {
        $origExt = strtolower(pathinfo($source['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];
        if (!in_array($origExt, $allowed, true)) {
            return false;
        }
        $ext = ($origExt === 'jpeg') ? 'jpg' : $origExt;
        $fileName = "kyc_{$prefix}_{$cleanUserId}_{$timestamp}.{$ext}";
        $filePath = $dir . $fileName;

        if (move_uploaded_file($source['tmp_name'], $filePath)) {
            return $fileName;
        }
    }

    return false;
}

/**
 * Return styled badge HTML for KYC Status
 */
function renderKycBadge($status) {
    $status = strtolower((string)$status);
    switch ($status) {
        case 'approved':
            return '<span class="kyc-badge kyc-badge-approved"><i class="fas fa-shield-check"></i> Approved</span>';
        case 'pending':
            return '<span class="kyc-badge kyc-badge-pending"><i class="fas fa-clock"></i> In Review</span>';
        case 'rejected':
            return '<span class="kyc-badge kyc-badge-rejected"><i class="fas fa-times-circle"></i> Rejected</span>';
        case 'unsubmitted':
        default:
            return '<span class="kyc-badge kyc-badge-unsubmitted"><i class="fas fa-exclamation-circle"></i> Unverified</span>';
    }
}
