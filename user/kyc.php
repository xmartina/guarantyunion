<?php
$pageName = "Identity Verification (KYC)";
include_once("layouts/header.php");
require_once("../include/kycHelper.php");

// Ensure DB schema is up to date safely
ensureKycSchema($conn);

// Fetch current user KYC details
$user_id = $row['id'];
$kyc_status = strtolower($row['kyc_status'] ?? 'unsubmitted');
$kyc_notes = $row['kyc_notes'] ?? '';

// Fetch latest application record if any
$appStmt = $conn->prepare("SELECT * FROM kyc_applications WHERE user_id = :uid ORDER BY id DESC LIMIT 1");
$appStmt->execute([':uid' => $user_id]);
$latestApp = $appStmt->fetch(PDO::FETCH_ASSOC);

// Handle KYC Submission
$submitSuccess = false;
$submitError = '';

if (isset($_POST['submit_kyc'])) {
    $fullName = trim($_POST['full_name'] ?? '');
    $ssn = trim($_POST['ssn'] ?? '');
    $idType = trim($_POST['id_type'] ?? 'National ID / Driver License');

    // Front ID: file or camera base64
    $frontSource = !empty($_POST['id_front_data']) ? $_POST['id_front_data'] : ($_FILES['id_front_file'] ?? null);
    // Back ID: file or camera base64
    $backSource = !empty($_POST['id_back_data']) ? $_POST['id_back_data'] : ($_FILES['id_back_file'] ?? null);
    // Selfie / Passport photo: file or camera base64
    $selfieSource = !empty($_POST['selfie_data']) ? $_POST['selfie_data'] : ($_FILES['selfie_file'] ?? null);

    if (empty($fullName)) {
        $submitError = "Please provide your legal full name as shown on your government ID.";
    } elseif (empty($ssn)) {
        $submitError = "Please enter your Social Security Number (SSN) or National Tax ID.";
    } else {
        $savedFront = saveKycImage($frontSource, 'front', $user_id);
        $savedBack = saveKycImage($backSource, 'back', $user_id);
        $savedSelfie = saveKycImage($selfieSource, 'selfie', $user_id);

        // If user already had an existing ID front/back in re-submission, fall back if not re-uploaded
        if (!$savedFront && !empty($row['frontID']) && $row['frontID'] !== 'null') {
            $savedFront = $row['frontID'];
        }
        if (!$savedBack && !empty($row['backID']) && $row['backID'] !== 'null') {
            $savedBack = $row['backID'];
        }
        if (!$savedSelfie && !empty($row['image']) && $row['image'] !== 'null') {
            $savedSelfie = $row['image'];
        }

        if (!$savedFront) {
            $submitError = "Please upload or capture a clear photo of the FRONT of your ID card.";
        } elseif (!$savedSelfie) {
            $submitError = "Please capture or upload a live passport selfie photo.";
        } else {
            // Save to database
            try {
                // Update users table
                $uSql = "UPDATE users SET 
                    kyc_status = 'pending',
                    ssn = :ssn,
                    frontID = :front,
                    backID = :back,
                    image = :selfie,
                    kyc_notes = NULL,
                    kyc_submitted_at = NOW()
                    WHERE id = :uid";
                $uStmt = $conn->prepare($uSql);
                $uStmt->execute([
                    ':ssn' => $ssn,
                    ':front' => $savedFront,
                    ':back' => $savedBack ? $savedBack : 'null',
                    ':selfie' => $savedSelfie,
                    ':uid' => $user_id
                ]);

                // Insert into kyc_applications
                $appSql = "INSERT INTO kyc_applications 
                    (user_id, full_name, ssn, id_type, id_front, id_back, selfie_image, status, submitted_at)
                    VALUES (:uid, :full_name, :ssn, :id_type, :front, :back, :selfie, 'pending', NOW())";
                $insApp = $conn->prepare($appSql);
                $insApp->execute([
                    ':uid' => $user_id,
                    ':full_name' => $fullName,
                    ':ssn' => $ssn,
                    ':id_type' => $idType,
                    ':front' => $savedFront,
                    ':back' => $savedBack ? $savedBack : '',
                    ':selfie' => $savedSelfie
                ]);

                // Notify admin via email if mailer configured
                try {
                    $adminSubj = "[NEW KYC SUBMISSION] - " . ($pageTitle ?? WEB_TITLE);
                    $adminMsg = "<p>A new Identity Verification (KYC) application has been submitted by <strong>{$fullName}</strong> (Acct: {$row['acct_no']}).</p><p><a href='" . WEB_URL . "/admin/kyc.php'>Click here to review in Admin Panel</a></p>";
                    if (isset($email_message) && is_object($email_message)) {
                        $email_message->send_mail(WEB_EMAIL, $adminMsg, $adminSubj);
                    }
                } catch (Exception $emEx) {
                    error_log("KYC admin email notice: " . $emEx->getMessage());
                }

                // Notify user that their KYC documents have been received
                try {
                    $userKycSubj = "[KYC RECEIVED] Identity Verification Submitted — " . ($pageTitle ?? WEB_TITLE);
                    $userKycMsg = "<p>Dear <strong>" . htmlspecialchars($fullName) . "</strong>,</p>"
                        . "<p>Thank you for submitting your Identity Verification (KYC) documents to <strong>" . WEB_TITLE . "</strong>.</p>"
                        . "<p>Your documents have been successfully received and are currently <strong>under review</strong> by our compliance team. You will be notified by email once the review is complete — typically within 1–3 business days.</p>"
                        . "<p><strong>What you submitted:</strong><br>"
                        . "Document Type: " . htmlspecialchars($idType) . "<br>"
                        . "Legal Name on ID: " . htmlspecialchars($fullName) . "</p>"
                        . "<p>If you have any questions, please contact our support team.</p>"
                        . "<p><a href='" . WEB_URL . "/user/kyc.php' style='background:#104042;color:#fff;padding:10px 20px;text-decoration:none;border-radius:6px;display:inline-block;'>View Verification Status</a></p>";
                    if (isset($email_message) && is_object($email_message) && !empty($row['acct_email'])) {
                        $email_message->send_mail($row['acct_email'], $userKycMsg, $userKycSubj);
                    }
                } catch (Exception $emEx) {
                    error_log("KYC user confirmation email notice: " . $emEx->getMessage());
                }

                $submitSuccess = true;
                $kyc_status = 'pending';
                // Refresh latest record
                $appStmt->execute([':uid' => $user_id]);
                $latestApp = $appStmt->fetch(PDO::FETCH_ASSOC);
            } catch (Exception $dbEx) {
                $submitError = "Database error: " . $dbEx->getMessage();
            }
        }
    }
}
?>

<style>
/* ==========================================================================
   KYC IDENTITY VERIFICATION DESIGN SYSTEM
   ========================================================================== */
.kyc-page-container {
    padding: 24px 20px 80px;
    max-width: 1040px;
    margin: 0 auto;
}

/* Page Header Card */
.kyc-hero-card {
    background: linear-gradient(135deg, var(--primary) 0%, #08282a 100%);
    border-radius: var(--radius-xl);
    padding: 32px 36px;
    color: #ffffff;
    position: relative;
    overflow: hidden;
    margin-bottom: 28px;
    box-shadow: 0 16px 36px -10px rgba(16, 64, 66, 0.28);
    border: 1px solid rgba(175, 255, 26, 0.15);
}

.kyc-hero-card::before {
    content: '';
    position: absolute;
    top: -80px;
    right: -60px;
    width: 260px;
    height: 260px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(175, 255, 26, 0.18) 0%, transparent 70%);
    filter: blur(30px);
    pointer-events: none;
}

.kyc-hero-content {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.kyc-hero-title h1 {
    font-size: 26px;
    font-weight: 800;
    color: #ffffff;
    margin: 0 0 8px;
    letter-spacing: -0.5px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.kyc-hero-title h1 i {
    color: var(--accent);
}

.kyc-hero-title p {
    color: rgba(255, 255, 255, 0.75);
    font-size: 14px;
    margin: 0;
    max-width: 600px;
    line-height: 1.5;
}

.kyc-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border-radius: 100px;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.3px;
    text-transform: uppercase;
}

.kyc-badge-approved {
    background: rgba(16, 185, 129, 0.18);
    color: #34d399;
    border: 1px solid rgba(52, 211, 153, 0.4);
}

.kyc-badge-pending {
    background: rgba(245, 158, 11, 0.18);
    color: #fbbf24;
    border: 1px solid rgba(251, 191, 36, 0.4);
}

.kyc-badge-rejected {
    background: rgba(239, 68, 68, 0.18);
    color: #f87171;
    border: 1px solid rgba(248, 113, 113, 0.4);
}

.kyc-badge-unsubmitted {
    background: rgba(255, 255, 255, 0.12);
    color: #e2e8f0;
    border: 1px solid rgba(255, 255, 255, 0.25);
}

/* Status Cards */
.kyc-status-card {
    background: var(--bg-card);
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-subtle);
    padding: 32px;
    margin-bottom: 28px;
    box-shadow: var(--shadow-sm);
    text-align: center;
}

.kyc-status-icon-wrap {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    margin: 0 auto 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 34px;
}

.status-icon-approved {
    background: rgba(16, 185, 129, 0.12);
    color: var(--success);
    border: 2px solid var(--success);
}

.status-icon-pending {
    background: rgba(245, 158, 11, 0.12);
    color: var(--warning);
    border: 2px solid var(--warning);
    animation: pulseSlow 2s infinite;
}

.status-icon-rejected {
    background: rgba(239, 68, 68, 0.12);
    color: var(--danger);
    border: 2px solid var(--danger);
}

@keyframes pulseSlow {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.05); opacity: 0.85; }
}

.kyc-status-card h2 {
    font-size: 22px;
    font-weight: 800;
    color: var(--primary);
    margin-bottom: 10px;
}

.kyc-status-card p {
    color: var(--text-secondary);
    font-size: 14px;
    max-width: 580px;
    margin: 0 auto 24px;
    line-height: 1.6;
}

/* Timeline Tracker */
.kyc-timeline {
    display: flex;
    align-items: center;
    justify-content: center;
    max-width: 600px;
    margin: 30px auto;
    position: relative;
}

.timeline-step {
    flex: 1;
    text-align: center;
    position: relative;
    z-index: 2;
}

.timeline-circle {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: #e2e8f0;
    color: #64748b;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px;
    font-weight: 700;
    font-size: 14px;
    transition: all 0.3s ease;
}

.timeline-step.completed .timeline-circle {
    background: var(--success);
    color: #ffffff;
}

.timeline-step.current .timeline-circle {
    background: var(--warning);
    color: #ffffff;
    box-shadow: 0 0 16px rgba(245, 158, 11, 0.45);
}

.timeline-label {
    font-size: 12px;
    font-weight: 700;
    color: var(--text-primary);
}

.timeline-sub {
    font-size: 11px;
    color: var(--text-muted);
}

.timeline-line {
    position: absolute;
    top: 21px;
    left: 15%;
    width: 70%;
    height: 3px;
    background: #e2e8f0;
    z-index: 1;
}

.timeline-line-fill {
    height: 100%;
    background: var(--success);
    transition: width 0.4s ease;
}

/* KYC Form Card */
.kyc-form-card {
    background: var(--bg-card);
    border-radius: var(--radius-xl);
    border: 1px solid var(--border-subtle);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    margin-bottom: 30px;
}

.form-section-header {
    background: var(--bg-card-alt);
    padding: 20px 30px;
    border-bottom: 1px solid var(--border-subtle);
    display: flex;
    align-items: center;
    gap: 12px;
}

.form-section-header .step-badge {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--primary);
    color: var(--accent);
    font-weight: 800;
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.form-section-header h3 {
    margin: 0;
    font-size: 17px;
    font-weight: 800;
    color: var(--primary);
}

.form-section-body {
    padding: 28px 30px;
}

.form-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

@media (max-width: 768px) {
    .form-grid-2 {
        grid-template-columns: 1fr;
    }
}

.kyc-field {
    margin-bottom: 22px;
}

.kyc-field label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 8px;
}

.kyc-input-wrap {
    position: relative;
}

.kyc-input-wrap i.input-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-muted);
    font-size: 15px;
}

.kyc-input {
    width: 100%;
    height: 50px;
    background: var(--bg-card-alt);
    border: 1.5px solid var(--border-subtle);
    border-radius: var(--radius-md);
    padding: 0 16px 0 46px;
    font-size: 15px;
    font-family: inherit;
    color: var(--text-primary);
    transition: all 0.25s ease;
}

.kyc-input:focus {
    outline: none;
    border-color: var(--primary);
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(16, 64, 66, 0.08);
}

/* Document Capture Cards */
.capture-box {
    background: var(--bg-card-alt);
    border: 2px dashed rgba(16, 64, 66, 0.18);
    border-radius: var(--radius-lg);
    padding: 24px;
    text-align: center;
    position: relative;
    transition: all 0.25s ease;
}

.capture-box:hover {
    border-color: var(--primary);
    background: rgba(16, 64, 66, 0.02);
}

.capture-box.has-preview {
    border-style: solid;
    border-color: var(--success);
    background: #ffffff;
}

.capture-title {
    font-size: 15px;
    font-weight: 800;
    color: var(--primary);
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.capture-sub {
    font-size: 12px;
    color: var(--text-secondary);
    margin-bottom: 16px;
}

.capture-preview-area {
    min-height: 180px;
    max-height: 240px;
    border-radius: var(--radius-md);
    overflow: hidden;
    position: relative;
    background: #091c1d;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 16px;
}

.preview-img {
    max-width: 100%;
    max-height: 240px;
    object-fit: contain;
    border-radius: var(--radius-md);
    display: block;
}

.preview-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    color: rgba(255, 255, 255, 0.45);
    padding: 20px;
}

.preview-placeholder i {
    font-size: 42px;
    margin-bottom: 10px;
    color: var(--accent);
    opacity: 0.8;
}

.capture-actions {
    display: flex;
    gap: 10px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-capture-camera {
    background: var(--primary);
    color: #ffffff;
    border: none;
    padding: 10px 18px;
    border-radius: var(--radius-sm);
    font-weight: 700;
    font-size: 13px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s;
}

.btn-capture-camera:hover {
    background: var(--primary-light);
    transform: translateY(-1px);
}

.btn-capture-upload {
    background: #ffffff;
    color: var(--primary);
    border: 1.5px solid var(--border-normal);
    padding: 10px 18px;
    border-radius: var(--radius-sm);
    font-weight: 700;
    font-size: 13px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s;
}

.btn-capture-upload:hover {
    border-color: var(--primary);
    background: var(--bg-card-alt);
}

/* ==========================================================================
   INTERACTIVE LIVE CAMERA MODAL & REALISTIC SCANNER HUD
   ========================================================================== */
.camera-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(5, 17, 18, 0.95);
    backdrop-filter: blur(12px);
    z-index: 99999;
    align-items: center;
    justify-content: center;
    padding: 16px;
}

.camera-modal.active {
    display: flex;
}

.camera-modal-container {
    background: #0a1f20;
    border: 1px solid rgba(175, 255, 26, 0.25);
    border-radius: var(--radius-xl);
    width: 100%;
    max-width: 680px;
    overflow: hidden;
    position: relative;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.6);
}

.camera-modal-header {
    padding: 18px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    color: #ffffff;
}

.camera-modal-header h4 {
    margin: 0;
    font-size: 16px;
    font-weight: 800;
    display: flex;
    align-items: center;
    gap: 8px;
}

.camera-modal-header h4 i {
    color: var(--accent);
}

.btn-camera-close {
    background: transparent;
    border: none;
    color: rgba(255, 255, 255, 0.6);
    font-size: 20px;
    cursor: pointer;
    padding: 6px;
    line-height: 1;
    transition: color 0.2s;
}

.btn-camera-close:hover {
    color: #ffffff;
}

/* Live Video Viewport */
.camera-viewport {
    position: relative;
    width: 100%;
    height: 400px;
    background: #000000;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

#cameraVideo {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transform: scaleX(1); /* Updated via JS for selfie mirror */
}

/* Realistic HUD Frame Overlays */
.hud-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* ID Card Rectangle Frame */
.hud-frame-id {
    width: 80%;
    height: 65%;
    border: 2px solid rgba(175, 255, 26, 0.6);
    border-radius: 14px;
    position: relative;
    box-shadow: 0 0 0 1000px rgba(0, 0, 0, 0.55);
}

/* Corner guidelines */
.hud-frame-id::before,
.hud-frame-id::after {
    content: '';
    position: absolute;
    width: 24px;
    height: 24px;
    border-color: var(--accent);
    border-style: solid;
}

.hud-frame-id::before {
    top: -2px; left: -2px;
    border-width: 4px 0 0 4px;
    border-top-left-radius: 12px;
}

.hud-frame-id::after {
    bottom: -2px; right: -2px;
    border-width: 0 4px 4px 0;
    border-bottom-right-radius: 12px;
}

/* Scanning Laser Line */
.hud-scanner-beam {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 2px;
    background: linear-gradient(90deg, transparent 0%, var(--accent) 50%, transparent 100%);
    box-shadow: 0 0 10px var(--accent);
    animation: scanAnimation 2.2s ease-in-out infinite alternate;
}

@keyframes scanAnimation {
    0% { top: 5%; opacity: 0.3; }
    50% { opacity: 1; }
    100% { top: 95%; opacity: 0.3; }
}

/* Selfie Biometric Oval Frame */
.hud-frame-selfie {
    width: 240px;
    height: 320px;
    border: 2.5px dashed var(--accent);
    border-radius: 50% 50% 48% 48% / 60% 60% 40% 40%;
    box-shadow: 0 0 0 1000px rgba(0, 0, 0, 0.6);
    position: relative;
}

.hud-instruction-badge {
    position: absolute;
    bottom: 20px;
    background: rgba(0, 0, 0, 0.75);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 8px 18px;
    border-radius: 100px;
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
}

.hud-instruction-badge i {
    color: var(--accent);
}

/* Flash Visual Effect */
.camera-flash-overlay {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: #ffffff;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.15s ease-out;
    z-index: 10;
}

.camera-flash-overlay.flashing {
    opacity: 0.95;
}

/* Camera Modal Controls */
.camera-modal-controls {
    padding: 20px 24px;
    background: #071718;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.btn-snap-trigger {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: var(--accent);
    border: 4px solid #ffffff;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    color: var(--primary);
    box-shadow: 0 0 20px rgba(175, 255, 26, 0.5);
    transition: all 0.2s;
    margin: 0 auto;
}

.btn-snap-trigger:hover {
    transform: scale(1.08);
}

.btn-camera-flip {
    background: rgba(255, 255, 255, 0.1);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 16px;
    transition: all 0.2s;
}

.btn-camera-flip:hover {
    background: rgba(255, 255, 255, 0.2);
}

/* Submit Actions */
.kyc-submit-bar {
    padding: 24px 30px;
    background: var(--bg-card-alt);
    border-top: 1px solid var(--border-subtle);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
}

.compliance-check {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    font-size: 13px;
    color: var(--text-secondary);
    max-width: 600px;
    cursor: pointer;
}

.compliance-check input {
    margin-top: 3px;
    accent-color: var(--primary);
}

.btn-submit-kyc {
    background: var(--primary);
    color: #ffffff;
    border: none;
    padding: 14px 32px;
    border-radius: var(--radius-md);
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: all 0.25s;
    box-shadow: 0 4px 18px rgba(16, 64, 66, 0.25);
}

.btn-submit-kyc:hover {
    background: var(--primary-light);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(16, 64, 66, 0.35);
}

/* Submitted Documents Summary in Approved / Pending Views */
.submitted-docs-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-top: 24px;
    text-align: left;
}

@media (max-width: 768px) {
    .submitted-docs-grid {
        grid-template-columns: 1fr;
    }
}

.doc-thumb-card {
    background: var(--bg-card-alt);
    border: 1px solid var(--border-subtle);
    border-radius: var(--radius-md);
    overflow: hidden;
}

.doc-thumb-header {
    padding: 10px 14px;
    font-size: 12px;
    font-weight: 700;
    color: var(--primary);
    background: rgba(16, 64, 66, 0.05);
    border-bottom: 1px solid var(--border-subtle);
    display: flex;
    justify-content: space-between;
}

.doc-thumb-img {
    width: 100%;
    height: 140px;
    object-fit: cover;
    display: block;
    background: #0a1f20;
}
</style>

<div class="main-content">
    <div class="kyc-page-container">

        <!-- Page Hero Banner -->
        <div class="kyc-hero-card">
            <div class="kyc-hero-content">
                <div class="kyc-hero-title">
                    <h1><i class="fas fa-id-card-clip"></i> Identity Verification (KYC)</h1>
                    <p>Federal Banking Compliance requires identity verification for full financial account access, domestic routing, and international wire transfers.</p>
                </div>
                <div class="kyc-hero-status">
                    <?= renderKycBadge($kyc_status) ?>
                </div>
            </div>
        </div>

        <?php if (!empty($submitError)): ?>
            <div class="alert alert-danger" style="background:#fee2e2; border:1px solid #ef4444; color:#991b1b; padding:16px 20px; border-radius:12px; margin-bottom:24px; display:flex; align-items:center; gap:12px;">
                <i class="fas fa-exclamation-triangle" style="font-size:20px;"></i>
                <div>
                    <strong>Verification Error: </strong> <?= htmlspecialchars($submitError) ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($submitSuccess): ?>
            <div class="alert alert-success" style="background:#d1fae5; border:1px solid #10b981; color:#065f46; padding:16px 20px; border-radius:12px; margin-bottom:24px; display:flex; align-items:center; gap:12px;">
                <i class="fas fa-check-circle" style="font-size:22px;"></i>
                <div>
                    <strong>Application Received! </strong> Your KYC identity verification documents have been successfully uploaded and queued for compliance review.
                </div>
            </div>
        <?php endif; ?>

        <!-- ====================================================================
             VIEW 1: APPROVED STATE
             ==================================================================== -->
        <?php if ($kyc_status === 'approved'): ?>
            <div class="kyc-status-card">
                <div class="kyc-status-icon-wrap status-icon-approved">
                    <i class="fas fa-shield-check"></i>
                </div>
                <h2>Identity Fully Verified &amp; Approved</h2>
                <p>Congratulations, your account has successfully passed Federal Identity Verification. You now have unrestricted access to all banking capabilities including online deposits, domestic transfers, and global wire transfers.</p>
                
                <div style="display:inline-flex; align-items:center; gap:20px; background:var(--bg-card-alt); padding:12px 24px; border-radius:100px; border:1px solid var(--border-subtle); margin-bottom:28px;">
                    <span style="font-size:13px; color:var(--text-secondary);"><i class="fas fa-fingerprint text-success"></i> Biometrics: <strong>Verified</strong></span>
                    <span style="color:var(--border-normal);">|</span>
                    <span style="font-size:13px; color:var(--text-secondary);"><i class="fas fa-user-shield text-success"></i> Tier: <strong>Full Transaction Tier</strong></span>
                </div>

                <div style="display:flex; justify-content:center; gap:14px; flex-wrap:wrap;">
                    <a href="domestic-transfer.php" class="btn-submit-kyc" style="text-decoration:none;">
                        <i class="fas fa-arrow-right-arrow-left"></i> Domestic Transfer
                    </a>
                    <a href="wire-transfer.php" class="btn-submit-kyc" style="background:var(--primary-dark); text-decoration:none;">
                        <i class="fas fa-globe"></i> International Wire
                    </a>
                    <a href="dashboard.php" class="btn-capture-upload" style="text-decoration:none; padding:14px 24px;">
                        <i class="fas fa-th-large"></i> Dashboard
                    </a>
                </div>
            </div>

        <!-- ====================================================================
             VIEW 2: PENDING REVIEW STATE
             ==================================================================== -->
        <?php elseif ($kyc_status === 'pending'): ?>
            <div class="kyc-status-card">
                <div class="kyc-status-icon-wrap status-icon-pending">
                    <i class="fas fa-clock"></i>
                </div>
                <h2>Identity Verification Under Review</h2>
                <p>Your documents have been submitted to our compliance desk. Identity verifications are usually processed within <strong>1–2 business hours</strong>. You will receive an alert once your verification is finalized.</p>

                <!-- Process Timeline Tracker -->
                <div class="kyc-timeline">
                    <div class="timeline-line">
                        <div class="timeline-line-fill" style="width: 50%;"></div>
                    </div>
                    <div class="timeline-step completed">
                        <div class="timeline-circle"><i class="fas fa-check"></i></div>
                        <div class="timeline-label">Submitted</div>
                        <div class="timeline-sub"><?= date('M d, Y', strtotime($latestApp['submitted_at'] ?? $row['kyc_submitted_at'] ?? 'now')) ?></div>
                    </div>
                    <div class="timeline-step current">
                        <div class="timeline-circle"><i class="fas fa-magnifying-glass"></i></div>
                        <div class="timeline-label">In Review</div>
                        <div class="timeline-sub">Compliance Desk</div>
                    </div>
                    <div class="timeline-step">
                        <div class="timeline-circle"><i class="fas fa-shield"></i></div>
                        <div class="timeline-label">Approved</div>
                        <div class="timeline-sub">Full Transfer Access</div>
                    </div>
                </div>

                <!-- Submitted Documents Preview -->
                <h4 style="font-size:15px; font-weight:800; color:var(--primary); margin-top:30px; text-align:left;">
                    <i class="fas fa-folder-open" style="color:var(--accent);"></i> Submitted Verification Documents
                </h4>
                <div class="submitted-docs-grid">
                    <?php if(!empty($latestApp['id_front']) || !empty($row['frontID'])): 
                        $fImg = !empty($latestApp['id_front']) ? $latestApp['id_front'] : $row['frontID'];
                    ?>
                    <div class="doc-thumb-card">
                        <div class="doc-thumb-header">
                            <span>ID Card (Front)</span>
                            <span class="text-success"><i class="fas fa-check"></i> Uploaded</span>
                        </div>
                        <img src="../assets/idcard/<?= htmlspecialchars($fImg) ?>" alt="ID Front" class="doc-thumb-img" onerror="this.src='../assets/img/card-placeholder.png'">
                    </div>
                    <?php endif; ?>

                    <?php if(!empty($latestApp['id_back']) || (!empty($row['backID']) && $row['backID'] !== 'null')): 
                        $bImg = !empty($latestApp['id_back']) ? $latestApp['id_back'] : $row['backID'];
                    ?>
                    <div class="doc-thumb-card">
                        <div class="doc-thumb-header">
                            <span>ID Card (Back)</span>
                            <span class="text-success"><i class="fas fa-check"></i> Uploaded</span>
                        </div>
                        <img src="../assets/idcard/<?= htmlspecialchars($bImg) ?>" alt="ID Back" class="doc-thumb-img" onerror="this.src='../assets/img/card-placeholder.png'">
                    </div>
                    <?php endif; ?>

                    <?php if(!empty($latestApp['selfie_image']) || !empty($row['image'])): 
                        $sImg = !empty($latestApp['selfie_image']) ? $latestApp['selfie_image'] : $row['image'];
                    ?>
                    <div class="doc-thumb-card">
                        <div class="doc-thumb-header">
                            <span>Passport Selfie Photo</span>
                            <span class="text-success"><i class="fas fa-check"></i> Uploaded</span>
                        </div>
                        <img src="<?= (file_exists("../assets/idcard/" . $sImg)) ? "../assets/idcard/" . htmlspecialchars($sImg) : "../assets/profile/" . htmlspecialchars($sImg) ?>" alt="Selfie" class="doc-thumb-img">
                    </div>
                    <?php endif; ?>
                </div>

                <div style="margin-top:28px;">
                    <button type="button" onclick="location.href='dashboard.php'" class="btn-submit-kyc" style="background:var(--primary); text-decoration:none;">
                        <i class="fas fa-arrow-left"></i> Return to Dashboard
                    </button>
                </div>
            </div>

        <!-- ====================================================================
             VIEW 3: REJECTED / RE-SUBMIT / UNSUBMITTED FORM
             ==================================================================== -->
        <?php else: ?>

            <?php if ($kyc_status === 'rejected'): ?>
                <div class="kyc-status-card" style="border-color:rgba(239, 68, 68, 0.3); background:#fffaf0;">
                    <div class="kyc-status-icon-wrap status-icon-rejected">
                        <i class="fas fa-circle-exclamation"></i>
                    </div>
                    <h2>Verification Action Required</h2>
                    <p>Your previous verification submission could not be verified by compliance. Please review the officer's note below and re-submit clear documents.</p>
                    
                    <div style="background:#fff; border-left:4px solid var(--danger); padding:16px 20px; border-radius:8px; text-align:left; max-width:620px; margin:0 auto 20px; box-shadow:var(--shadow-xs);">
                        <strong style="color:var(--danger); font-size:13px; text-transform:uppercase; letter-spacing:0.5px;">Officer Remark:</strong>
                        <div style="color:var(--text-primary); font-size:14px; margin-top:4px;">
                            <?= !empty($kyc_notes) ? htmlspecialchars($kyc_notes) : "Documents were unclear, cropped, or did not match registered account details. Please re-upload clear photos." ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Identity Verification Form -->
            <form action="" method="POST" enctype="multipart/form-data" id="kycForm">

                <!-- Hidden inputs to store Base64 Live Camera captures -->
                <input type="hidden" name="id_front_data" id="id_front_data">
                <input type="hidden" name="id_back_data" id="id_back_data">
                <input type="hidden" name="selfie_data" id="selfie_data">

                <!-- STEP 1: Personal Identification -->
                <div class="kyc-form-card">
                    <div class="form-section-header">
                        <span class="step-badge">1</span>
                        <div>
                            <h3>Personal Identification Details</h3>
                            <span style="font-size:12px; color:var(--text-muted);">Ensure details match your official government identity documents exactly.</span>
                        </div>
                    </div>

                    <div class="form-section-body">
                        <div class="form-grid-2">
                            <!-- Full Legal Name -->
                            <div class="kyc-field">
                                <label for="full_name">Legal Full Name (First &amp; Last Name) <span class="text-danger">*</span></label>
                                <div class="kyc-input-wrap">
                                    <i class="fas fa-user input-icon"></i>
                                    <input type="text" name="full_name" id="full_name" class="kyc-input" required 
                                           placeholder="e.g. John Michael Doe" 
                                           value="<?= htmlspecialchars($_POST['full_name'] ?? $fullName) ?>">
                                </div>
                            </div>

                            <!-- SSN / Tax ID -->
                            <div class="kyc-field">
                                <label for="ssn">Social Security Number (SSN) / National Tax ID <span class="text-danger">*</span></label>
                                <div class="kyc-input-wrap">
                                    <i class="fas fa-lock input-icon"></i>
                                    <input type="text" name="ssn" id="ssn" class="kyc-input" required 
                                           placeholder="XXX-XX-XXXX" 
                                           maxlength="14"
                                           value="<?= htmlspecialchars($_POST['ssn'] ?? ($row['ssn'] !== '0' && $row['ssn'] !== 'null' ? $row['ssn'] : '')) ?>">
                                </div>
                                <span style="font-size:11px; color:var(--text-muted); margin-top:4px; display:block;">
                                    <i class="fas fa-shield-alt text-success"></i> 256-bit encrypted &amp; stored in compliance with GLBA privacy regulations.
                                </span>
                            </div>

                            <!-- Document Type -->
                            <div class="kyc-field">
                                <label for="id_type">Document Type <span class="text-danger">*</span></label>
                                <div class="kyc-input-wrap">
                                    <i class="fas fa-id-badge input-icon"></i>
                                    <select name="id_type" id="id_type" class="kyc-input" required style="cursor:pointer;">
                                        <option value="Driver License">Driver's License (State / National)</option>
                                        <option value="National ID Card" selected>Government Issued National ID Card</option>
                                        <option value="International Passport">International Passport</option>
                                        <option value="State ID">Official State / Residence Identification Card</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Date of Birth (Read-only reference) -->
                            <div class="kyc-field">
                                <label>Date of Birth (On Record)</label>
                                <div class="kyc-input-wrap">
                                    <i class="fas fa-calendar-day input-icon"></i>
                                    <input type="text" class="kyc-input" readonly 
                                           value="<?= !empty($row['acct_dob']) && $row['acct_dob'] !== '0' ? htmlspecialchars($row['acct_dob']) : 'On File' ?>" 
                                           style="background:#f1f5f9; cursor:not-allowed;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STEP 2: Government ID Front & Back -->
                <div class="kyc-form-card">
                    <div class="form-section-header">
                        <span class="step-badge">2</span>
                        <div>
                            <h3>Government ID Document Capture</h3>
                            <span style="font-size:12px; color:var(--text-muted);">Capture using your smartphone/webcam or upload clear photos of your ID document.</span>
                        </div>
                    </div>

                    <div class="form-section-body">
                        <div class="form-grid-2">
                            <!-- ID Card Front -->
                            <div class="capture-box" id="box_front">
                                <div class="capture-title">
                                    <i class="fas fa-id-card"></i> ID Card &mdash; Front Side
                                    <span class="text-danger">*</span>
                                </div>
                                <div class="capture-sub">Ensure all four corners are visible without glare or blur.</div>

                                <div class="capture-preview-area" id="preview_area_front">
                                    <div class="preview-placeholder">
                                        <i class="fas fa-camera"></i>
                                        <span>No front document selected</span>
                                    </div>
                                    <img src="" alt="ID Front Preview" class="preview-img" id="img_preview_front" style="display:none;">
                                </div>

                                <div class="capture-actions">
                                    <button type="button" class="btn-capture-camera" onclick="openCameraModal('front', 'id')">
                                        <i class="fas fa-camera"></i> Live Snap
                                    </button>
                                    <label class="btn-capture-upload">
                                        <i class="fas fa-cloud-arrow-up"></i> Upload Photo
                                        <input type="file" name="id_front_file" id="file_front" accept="image/*" style="display:none;" onchange="handleFileSelected(this, 'front')">
                                    </label>
                                </div>
                            </div>

                            <!-- ID Card Back -->
                            <div class="capture-box" id="box_back">
                                <div class="capture-title">
                                    <i class="fas fa-id-card"></i> ID Card &mdash; Back Side
                                    <span class="text-danger">*</span>
                                </div>
                                <div class="capture-sub">Capture barcode and signature strip on the reverse side.</div>

                                <div class="capture-preview-area" id="preview_area_back">
                                    <div class="preview-placeholder">
                                        <i class="fas fa-camera"></i>
                                        <span>No back document selected</span>
                                    </div>
                                    <img src="" alt="ID Back Preview" class="preview-img" id="img_preview_back" style="display:none;">
                                </div>

                                <div class="capture-actions">
                                    <button type="button" class="btn-capture-camera" onclick="openCameraModal('back', 'id')">
                                        <i class="fas fa-camera"></i> Live Snap
                                    </button>
                                    <label class="btn-capture-upload">
                                        <i class="fas fa-cloud-arrow-up"></i> Upload Photo
                                        <input type="file" name="id_back_file" id="file_back" accept="image/*" style="display:none;" onchange="handleFileSelected(this, 'back')">
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STEP 3: Live Selfie / Passport Biometric Photo -->
                <div class="kyc-form-card">
                    <div class="form-section-header">
                        <span class="step-badge">3</span>
                        <div>
                            <h3>Biometric Passport Selfie Photo</h3>
                            <span style="font-size:12px; color:var(--text-muted);">Take a live snapshot or upload a recent color passport-style headshot.</span>
                        </div>
                    </div>

                    <div class="form-section-body">
                        <div style="max-width:540px; margin:0 auto;">
                            <div class="capture-box" id="box_selfie">
                                <div class="capture-title">
                                    <i class="fas fa-face-smile"></i> Live Passport Photo / Selfie
                                    <span class="text-danger">*</span>
                                </div>
                                <div class="capture-sub">Look straight at the camera. Neutral expression, no sunglasses or hats.</div>

                                <div class="capture-preview-area" id="preview_area_selfie" style="height:260px;">
                                    <div class="preview-placeholder">
                                        <i class="fas fa-user-circle"></i>
                                        <span>No selfie captured yet</span>
                                    </div>
                                    <img src="" alt="Selfie Preview" class="preview-img" id="img_preview_selfie" style="display:none;">
                                </div>

                                <div class="capture-actions">
                                    <button type="button" class="btn-capture-camera" onclick="openCameraModal('selfie', 'selfie')" style="background:var(--primary); padding:12px 24px;">
                                        <i class="fas fa-camera"></i> Live Face Snap
                                    </button>
                                    <label class="btn-capture-upload" style="padding:12px 24px;">
                                        <i class="fas fa-upload"></i> Upload Photo
                                        <input type="file" name="selfie_file" id="file_selfie" accept="image/*" capture="user" style="display:none;" onchange="handleFileSelected(this, 'selfie')">
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STEP 4: Legal Attestation & Submission -->
                <div class="kyc-form-card">
                    <div class="kyc-submit-bar">
                        <label class="compliance-check">
                            <input type="checkbox" id="compliance_agree" required>
                            <span>
                                I certify under penalty of perjury that the identification details and photos submitted above are authentic, valid, and belong to me. I authorize <?= htmlspecialchars($pageTitle ?? WEB_TITLE) ?> to verify these credentials in compliance with federal anti-money laundering (AML) and customer identification program (CIP) statutes.
                            </span>
                        </label>

                        <button type="submit" name="submit_kyc" class="btn-submit-kyc" id="btnSubmitKyc">
                            <span>Submit for Compliance Review</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

            </form>

        <?php endif; ?>

    </div>
</div>

<!-- ==========================================================================
     INTERACTIVE LIVE CAMERA POPUP WITH SCANNER HUD
     ========================================================================== -->
<div class="camera-modal" id="cameraModal">
    <div class="camera-modal-container">
        <div class="camera-modal-header">
            <h4 id="cameraModalTitle"><i class="fas fa-camera"></i> Camera Viewport</h4>
            <button type="button" class="btn-camera-close" onclick="closeCameraModal()" aria-label="Close">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="camera-viewport">
            <video id="cameraVideo" autoplay playsinline muted></video>
            
            <!-- White Flash Overlay for realistic snap effect -->
            <div class="camera-flash-overlay" id="cameraFlash"></div>

            <!-- Dynamic HUD Overlay -->
            <div class="hud-overlay">
                <!-- ID Card Frame Overlay -->
                <div class="hud-frame-id" id="hudFrameId" style="display:none;">
                    <div class="hud-scanner-beam"></div>
                </div>

                <!-- Selfie Oval Frame Overlay -->
                <div class="hud-frame-selfie" id="hudFrameSelfie" style="display:none;"></div>

                <div class="hud-instruction-badge" id="hudBadge">
                    <i class="fas fa-crosshairs"></i>
                    <span id="hudBadgeText">Align document inside the frame</span>
                </div>
            </div>
        </div>

        <div class="camera-modal-controls">
            <!-- Camera Flip / Switch on Mobile -->
            <button type="button" class="btn-camera-flip" onclick="toggleCameraFacing()" title="Flip Camera" id="btnFlipCam">
                <i class="fas fa-camera-rotate"></i>
            </button>

            <!-- Snap Capture Trigger Button -->
            <button type="button" class="btn-snap-trigger" onclick="takeSnapshot()" title="Capture Photo">
                <i class="fas fa-camera"></i>
            </button>

            <!-- Cancel Button -->
            <button type="button" class="btn-capture-upload" onclick="closeCameraModal()" style="border:none; background:rgba(255,255,255,0.1); color:#fff;">
                Cancel
            </button>
        </div>
    </div>
</div>

<!-- Hidden Canvas for frame snapshot decoding -->
<canvas id="cameraCanvas" style="display:none;"></canvas>

<script>
// ==========================================================================
// CAMERA & DOCUMENT CAPTURE ENGINE
// ==========================================================================
let currentTargetField = null; // 'front', 'back', or 'selfie'
let currentTargetType = 'id';   // 'id' or 'selfie'
let activeMediaStream = null;
let currentFacingMode = 'environment'; // 'user' or 'environment'

// SSN Auto-Formatting (XXX-XX-XXXX)
const ssnInput = document.getElementById('ssn');
if (ssnInput) {
    ssnInput.addEventListener('input', function(e) {
        let val = e.target.value.replace(/\D/g, '');
        if (val.length > 9) val = val.substring(0, 9);
        let formatted = '';
        if (val.length > 5) {
            formatted = val.substring(0, 3) + '-' + val.substring(3, 5) + '-' + val.substring(5);
        } else if (val.length > 3) {
            formatted = val.substring(0, 3) + '-' + val.substring(3);
        } else {
            formatted = val;
        }
        e.target.value = formatted;
    });
}

// Open Camera Modal
async function openCameraModal(targetField, targetType) {
    currentTargetField = targetField;
    currentTargetType = targetType;

    const modal = document.getElementById('cameraModal');
    const title = document.getElementById('cameraModalTitle');
    const hudId = document.getElementById('hudFrameId');
    const hudSelfie = document.getElementById('hudFrameSelfie');
    const hudText = document.getElementById('hudBadgeText');
    const video = document.getElementById('cameraVideo');

    if (targetType === 'selfie') {
        currentFacingMode = 'user';
        title.innerHTML = '<i class="fas fa-user-circle"></i> Biometric Selfie Capture';
        hudId.style.display = 'none';
        hudSelfie.style.display = 'block';
        hudText.textContent = 'Fit your face within the oval and look straight';
        video.style.transform = 'scaleX(-1)'; // Mirror selfie
    } else {
        currentFacingMode = 'environment';
        title.innerHTML = `<i class="fas fa-id-card"></i> ID Card ${targetField === 'front' ? 'Front' : 'Back'} Capture`;
        hudId.style.display = 'block';
        hudSelfie.style.display = 'none';
        hudText.textContent = `Center ID card ${targetField.toUpperCase()} within guidelines`;
        video.style.transform = 'scaleX(1)';
    }

    modal.classList.add('active');
    await startCameraStream();
}

// Start Video Stream
async function startCameraStream() {
    stopCameraStream();
    const video = document.getElementById('cameraVideo');

    try {
        const constraints = {
            video: {
                facingMode: { ideal: currentFacingMode },
                width: { ideal: 1920 },
                height: { ideal: 1080 }
            },
            audio: false
        };
        activeMediaStream = await navigator.mediaDevices.getUserMedia(constraints);
        video.srcObject = activeMediaStream;
        await video.play();
    } catch (err) {
        console.warn("Camera access failed or denied:", err);
        alert("Camera access was denied or is not supported on this browser. You can still use the 'Upload Photo' option directly.");
        closeCameraModal();
    }
}

// Stop Video Stream
function stopCameraStream() {
    if (activeMediaStream) {
        activeMediaStream.getTracks().forEach(track => track.stop());
        activeMediaStream = null;
    }
}

// Close Camera Modal
function closeCameraModal() {
    stopCameraStream();
    document.getElementById('cameraModal').classList.remove('active');
}

// Flip Camera (Mobile Front / Back)
async function toggleCameraFacing() {
    currentFacingMode = (currentFacingMode === 'user') ? 'environment' : 'user';
    const video = document.getElementById('cameraVideo');
    video.style.transform = (currentFacingMode === 'user') ? 'scaleX(-1)' : 'scaleX(1)';
    await startCameraStream();
}

// Take Live Snapshot
function takeSnapshot() {
    const video = document.getElementById('cameraVideo');
    const canvas = document.getElementById('cameraCanvas');
    const flash = document.getElementById('cameraFlash');

    if (!video || !video.videoWidth) return;

    // Visual Flash Animation
    flash.classList.add('flashing');
    setTimeout(() => flash.classList.remove('flashing'), 180);

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    const ctx = canvas.getContext('2d');

    // If mirroring user selfie
    if (currentFacingMode === 'user') {
        ctx.translate(canvas.width, 0);
        ctx.scale(-1, 1);
    }
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

    const base64Data = canvas.toDataURL('image/jpeg', 0.92);

    // Save into hidden form input
    const hiddenInput = document.getElementById(`${currentTargetField === 'front' ? 'id_front_data' : (currentTargetField === 'back' ? 'id_back_data' : 'selfie_data')}`);
    if (hiddenInput) {
        hiddenInput.value = base64Data;
    }

    // Update Box Preview
    const imgPreview = document.getElementById(`img_preview_${currentTargetField}`);
    const placeholder = document.querySelector(`#preview_area_${currentTargetField} .preview-placeholder`);
    const box = document.getElementById(`box_${currentTargetField}`);

    if (imgPreview) {
        imgPreview.src = base64Data;
        imgPreview.style.display = 'block';
    }
    if (placeholder) {
        placeholder.style.display = 'none';
    }
    if (box) {
        box.classList.add('has-preview');
    }

    closeCameraModal();
}

// Handle File Selection (Upload Alternative)
function handleFileSelected(input, targetField) {
    if (!input.files || !input.files[0]) return;

    const file = input.files[0];
    const reader = new FileReader();

    reader.onload = function(e) {
        const imgPreview = document.getElementById(`img_preview_${targetField}`);
        const placeholder = document.querySelector(`#preview_area_${targetField} .preview-placeholder`);
        const box = document.getElementById(`box_${targetField}`);

        if (imgPreview) {
            imgPreview.src = e.target.result;
            imgPreview.style.display = 'block';
        }
        if (placeholder) {
            placeholder.style.display = 'none';
        }
        if (box) {
            box.classList.add('has-preview');
        }

        // Clear any camera base64 data to prioritize file upload
        const hiddenInput = document.getElementById(`${targetField === 'front' ? 'id_front_data' : (targetField === 'back' ? 'id_back_data' : 'selfie_data')}`);
        if (hiddenInput) {
            hiddenInput.value = '';
        }
    };

    reader.readAsDataURL(file);
}

// Loading state on form submit
const kycForm = document.getElementById('kycForm');
const btnSubmitKyc = document.getElementById('btnSubmitKyc');
if (kycForm && btnSubmitKyc) {
    kycForm.addEventListener('submit', function() {
        btnSubmitKyc.innerHTML = '<span>Encrypting &amp; Submitting...</span> <i class="fas fa-circle-notch fa-spin"></i>';
        btnSubmitKyc.style.opacity = '0.85';
        btnSubmitKyc.style.pointerEvents = 'none';
    });
}
</script>

<?php
include_once("layouts/footer.php");
?>
