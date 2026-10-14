<?php
include_once("./layout/header.php");
require_once("../include/kycHelper.php");
ensureKycSchema($conn);

$app_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($app_id <= 0) {
    header("Location: ./kyc.php");
    exit;
}

// Fetch application with user details
$sql = "SELECT k.*, u.firstname, u.lastname, u.acct_no, u.acct_email, u.acct_phone, u.country, u.state, u.acct_balance, u.acct_type, u.acct_status, u.image as user_avatar, u.createdAt as user_created 
        FROM kyc_applications k 
        LEFT JOIN users u ON k.user_id = u.id 
        WHERE k.id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $app_id]);
$app = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$app) {
    header("Location: ./kyc.php");
    exit;
}

$user_id = $app['user_id'];
$userFullName = trim(($app['firstname'] ?? '') . ' ' . ($app['lastname'] ?? ''));
if (empty($userFullName)) $userFullName = $app['full_name'];

// Handle Action Submissions
if (isset($_POST['action_approve'])) {
    // Update Application
    $conn->prepare("UPDATE kyc_applications SET status = 'approved', reviewed_at = NOW(), admin_remark = NULL WHERE id = {$app_id}")->execute();

    // Update User Record
    $conn->prepare("UPDATE users SET 
        kyc_status = 'approved', 
        acct_status = 'active', 
        kyc_reviewed_at = NOW(),
        kyc_notes = NULL,
        ssn = :ssn,
        frontID = :front,
        backID = :back
        WHERE id = :uid")->execute([
            ':ssn' => $app['ssn'],
            ':front' => $app['id_front'],
            ':back' => $app['id_back'],
            ':uid' => $user_id
        ]);

    // Send confirmation email
    try {
        if (!empty($app['acct_email'])) {
            $subj = "[APPROVED] Identity Verification Approved - " . ($pageTitle ?? WEB_TITLE);
            $msgBody = "<p>Dear " . htmlspecialchars($userFullName) . ",</p>"
                . "<p>Your <strong>Identity Verification (KYC)</strong> has been officially approved by our compliance desk.</p>"
                . "<p>Your account now has unrestricted capabilities for <strong>Domestic Transfers, Wire Transfers, and Withdrawals</strong>.</p>"
                . "<p><a href='" . WEB_URL . "/user/dashboard.php' style='background:#104042;color:#fff;padding:10px 20px;text-decoration:none;border-radius:6px;display:inline-block;'>Open Dashboard</a></p>";
            if (isset($email_message) && is_object($email_message)) {
                $email_message->send_mail($app['acct_email'], $msgBody, $subj);
            }
        }
    } catch (Exception $e) {
        error_log("KYC Approval email error: " . $e->getMessage());
    }

    toast_alert("success", "KYC Verification has been APPROVED! Account is now active with full transfer privileges.", "Approved!");
    // Refresh page data
    $stmt->execute([':id' => $app_id]);
    $app = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (isset($_POST['action_reject'])) {
    $reason = trim($_POST['admin_remark'] ?? 'Submitted identity documents could not be verified. Please provide clear, legible copies.');

    // Update Application
    $conn->prepare("UPDATE kyc_applications SET status = 'rejected', admin_remark = :remark, reviewed_at = NOW() WHERE id = {$app_id}")
        ->execute([':remark' => $reason]);

    // Update User Record
    $conn->prepare("UPDATE users SET kyc_status = 'rejected', kyc_notes = :remark, kyc_reviewed_at = NOW() WHERE id = :uid")
        ->execute([':remark' => $reason, ':uid' => $user_id]);

    // Send rejection email
    try {
        if (!empty($app['acct_email'])) {
            $subj = "[ACTION REQUIRED] Identity Verification Update - " . ($pageTitle ?? WEB_TITLE);
            $msgBody = "<p>Dear " . htmlspecialchars($userFullName) . ",</p>"
                . "<p>Our compliance team reviewed your Identity Verification (KYC) documents and requires updated information.</p>"
                . "<p><strong>Officer Feedback:</strong> " . htmlspecialchars($reason) . "</p>"
                . "<p>Please log in to your portal and re-submit your identity documents to unlock transfer privileges.</p>"
                . "<p><a href='" . WEB_URL . "/user/kyc.php' style='background:#104042;color:#fff;padding:10px 20px;text-decoration:none;border-radius:6px;display:inline-block;'>Re-submit Verification Documents</a></p>";
            if (isset($email_message) && is_object($email_message)) {
                $email_message->send_mail($app['acct_email'], $msgBody, $subj);
            }
        }
    } catch (Exception $e) {
        error_log("KYC Rejection email error: " . $e->getMessage());
    }

    toast_alert("success", "KYC Application has been rejected and customer has been notified.", "Updated");
    // Refresh page data
    $stmt->execute([':id' => $app_id]);
    $app = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<div id="content" class="main-content">
    <div class="layout-px-spacing">

        <div class="page-header d-flex justify-content-between align-items-center">
            <div class="page-title">
                <h3>KYC Verification Dossier &mdash; #<?= $app['id'] ?></h3>
            </div>
            <a href="./kyc.php" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to KYC List
            </a>
        </div>

        <div class="row layout-top-spacing">
            <!-- Left Column: User Summary & Controls -->
            <div class="col-xl-4 col-lg-5 col-md-12 col-sm-12 layout-spacing">
                <!-- User Profile Card -->
                <div class="widget-content widget-content-area br-6 mb-4" style="background:#fff; border-radius:12px; padding:24px; box-shadow:0 4px 16px rgba(0,0,0,0.06);">
                    <div class="text-center mb-4">
                        <?php 
                        $selfieSrc = "";
                        if (!empty($app['selfie_image']) && $app['selfie_image'] !== 'null') {
                            $selfieSrc = file_exists("../assets/idcard/" . $app['selfie_image']) ? "../assets/idcard/" . $app['selfie_image'] : "../assets/profile/" . $app['selfie_image'];
                        } elseif (!empty($app['user_avatar']) && $app['user_avatar'] !== 'null') {
                            $selfieSrc = "../assets/profile/" . $app['user_avatar'];
                        }
                        ?>
                        <?php if(!empty($selfieSrc)): ?>
                            <img src="<?= htmlspecialchars($selfieSrc) ?>" alt="Avatar" style="width:100px; height:100px; border-radius:50%; object-fit:cover; border:3px solid #104042; box-shadow:0 4px 12px rgba(16,64,66,0.2);">
                        <?php else: ?>
                            <div style="width:100px; height:100px; border-radius:50%; background:#104042; color:#afff1a; display:inline-flex; align-items:center; justify-content:center; font-size:32px; font-weight:800;">
                                <?= strtoupper(substr($userFullName, 0, 2)) ?>
                            </div>
                        <?php endif; ?>
                        
                        <h4 class="mt-3 mb-1" style="font-weight:800; color:#104042;"><?= htmlspecialchars($userFullName) ?></h4>
                        <span class="badge badge-dark"><?= htmlspecialchars($app['acct_type'] ?? 'Premier Client') ?></span>
                    </div>

                    <ul class="list-group list-group-flush" style="font-size:13.5px;">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Account Number:</span>
                            <strong><a href="./view_users.php?id=<?= $user_id ?>" style="color:#104042;"><?= htmlspecialchars($app['acct_no'] ?? 'N/A') ?></a></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Email Address:</span>
                            <strong><?= htmlspecialchars($app['acct_email'] ?? 'N/A') ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Phone Number:</span>
                            <strong><?= htmlspecialchars($app['acct_phone'] ?? 'N/A') ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Location:</span>
                            <strong><?= htmlspecialchars(($app['state'] ?? '') . ', ' . ($app['country'] ?? '')) ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Account Balance:</span>
                            <strong class="text-success">$<?= number_format($app['acct_balance'] ?? 0, 2) ?></strong>
                        </li>
                    </ul>
                </div>

                <!-- Verification Status & Actions -->
                <div class="widget-content widget-content-area br-6" style="background:#fff; border-radius:12px; padding:24px; box-shadow:0 4px 16px rgba(0,0,0,0.06);">
                    <h5 style="font-weight:800; color:#104042; margin-bottom:16px;">Review Decision</h5>

                    <div class="mb-3">
                        <span class="text-muted d-block mb-1" style="font-size:12px; text-transform:uppercase; font-weight:700;">Current Status:</span>
                        <?php if($app['status'] === 'approved'): ?>
                            <span class="badge badge-success p-2 d-block text-center" style="font-size:14px;"><i class="fas fa-check-circle"></i> Approved by Compliance</span>
                        <?php elseif($app['status'] === 'rejected'): ?>
                            <span class="badge badge-danger p-2 d-block text-center" style="font-size:14px;"><i class="fas fa-times-circle"></i> Verification Rejected</span>
                        <?php else: ?>
                            <span class="badge badge-warning p-2 d-block text-center" style="font-size:14px;"><i class="fas fa-clock"></i> Pending Review</span>
                        <?php endif; ?>
                    </div>

                    <?php if(!empty($app['admin_remark'])): ?>
                        <div class="alert alert-danger p-3 mb-3" style="font-size:13px;">
                            <strong>Current Feedback Remark:</strong><br>
                            <?= htmlspecialchars($app['admin_remark']) ?>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3" style="font-size:12px; color:#64748b;">
                        <div>Submitted: <strong><?= date('M d, Y h:i A', strtotime($app['submitted_at'])) ?></strong></div>
                        <?php if(!empty($app['reviewed_at'])): ?>
                            <div>Reviewed: <strong><?= date('M d, Y h:i A', strtotime($app['reviewed_at'])) ?></strong></div>
                        <?php endif; ?>
                    </div>

                    <!-- Approve Form -->
                    <form method="POST" class="mb-2" onsubmit="return confirm('Confirm approval of this verification? This unlocks transfer capabilities on the account.');">
                        <button type="submit" name="action_approve" class="btn btn-success btn-block" style="padding:12px; font-weight:700;">
                            <i class="fas fa-check-circle"></i> Approve Verification
                        </button>
                    </form>

                    <!-- Reject Button / Collapse -->
                    <button class="btn btn-danger btn-block" type="button" data-toggle="collapse" data-target="#rejectCollapse" aria-expanded="false" style="padding:12px; font-weight:700;">
                        <i class="fas fa-times-circle"></i> Reject with Reason
                    </button>

                    <div class="collapse mt-3" id="rejectCollapse">
                        <form method="POST" class="p-3" style="background:#f8fafc; border-radius:8px; border:1px solid #e2e8f0;">
                            <div class="form-group mb-2">
                                <label for="admin_remark" style="font-size:12px; font-weight:700;">Reason (Visible to Client):</label>
                                <textarea name="admin_remark" id="admin_remark" rows="3" class="form-control" required placeholder="e.g. ID Front photo is blurry or ID is expired. Please re-upload."></textarea>
                            </div>
                            <button type="submit" name="action_reject" class="btn btn-danger btn-sm btn-block">
                                Confirm Rejection
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column: Document Dossier Inspection -->
            <div class="col-xl-8 col-lg-7 col-md-12 col-sm-12 layout-spacing">
                <!-- Identification Data Panel -->
                <div class="widget-content widget-content-area br-6 mb-4" style="background:#fff; border-radius:12px; padding:24px; box-shadow:0 4px 16px rgba(0,0,0,0.06);">
                    <h5 style="font-weight:800; color:#104042; margin-bottom:18px;">
                        <i class="fas fa-id-card" style="color:#afff1a;"></i> Identity Credentials
                    </h5>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="text-muted d-block mb-1" style="font-size:12px; font-weight:700; text-transform:uppercase;">Legal Name on ID</label>
                            <div style="font-size:16px; font-weight:800; color:#104042;"><?= htmlspecialchars($app['full_name']) ?></div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="text-muted d-block mb-1" style="font-size:12px; font-weight:700; text-transform:uppercase;">Social Security / Tax ID</label>
                            <div style="font-size:16px; font-weight:800; color:#104042; font-family:monospace;">
                                <?= htmlspecialchars($app['ssn']) ?>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="text-muted d-block mb-1" style="font-size:12px; font-weight:700; text-transform:uppercase;">Document Type</label>
                            <span class="badge badge-info" style="font-size:13px;"><?= htmlspecialchars($app['id_type']) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Document Images Gallery -->
                <div class="widget-content widget-content-area br-6" style="background:#fff; border-radius:12px; padding:24px; box-shadow:0 4px 16px rgba(0,0,0,0.06);">
                    <h5 style="font-weight:800; color:#104042; margin-bottom:20px;">
                        <i class="fas fa-images" style="color:#afff1a;"></i> Captured Identity Documents
                    </h5>

                    <!-- Front ID Card -->
                    <div class="card mb-4" style="border:1px solid #e2e8f0; border-radius:12px; overflow:hidden;">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center py-2 px-3">
                            <strong style="color:#104042;"><i class="fas fa-id-card"></i> Government ID &mdash; Front Side</strong>
                            <?php if(!empty($app['id_front']) && $app['id_front'] !== 'null'): ?>
                                <a href="../assets/idcard/<?= htmlspecialchars($app['id_front']) ?>" download class="btn btn-outline-primary btn-sm py-1">
                                    <i class="fas fa-download"></i> Download Full Image
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="card-body p-3 text-center" style="background:#091d1e;">
                            <?php if(!empty($app['id_front']) && $app['id_front'] !== 'null'): ?>
                                <img src="../assets/idcard/<?= htmlspecialchars($app['id_front']) ?>" alt="ID Front" style="max-width:100%; max-height:420px; border-radius:8px; box-shadow:0 8px 24px rgba(0,0,0,0.4);" class="img-fluid">
                            <?php else: ?>
                                <p class="text-muted m-0">No front document uploaded</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Back ID Card -->
                    <div class="card mb-4" style="border:1px solid #e2e8f0; border-radius:12px; overflow:hidden;">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center py-2 px-3">
                            <strong style="color:#104042;"><i class="fas fa-id-card"></i> Government ID &mdash; Back Side (Barcode &amp; Security Strips)</strong>
                            <?php if(!empty($app['id_back']) && $app['id_back'] !== 'null'): ?>
                                <a href="../assets/idcard/<?= htmlspecialchars($app['id_back']) ?>" download class="btn btn-outline-primary btn-sm py-1">
                                    <i class="fas fa-download"></i> Download Full Image
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="card-body p-3 text-center" style="background:#091d1e;">
                            <?php if(!empty($app['id_back']) && $app['id_back'] !== 'null'): ?>
                                <img src="../assets/idcard/<?= htmlspecialchars($app['id_back']) ?>" alt="ID Back" style="max-width:100%; max-height:420px; border-radius:8px; box-shadow:0 8px 24px rgba(0,0,0,0.4);" class="img-fluid">
                            <?php else: ?>
                                <p class="text-white-50 m-0">No reverse side uploaded (Not applicable for passports)</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Biometric Selfie / Passport Photo -->
                    <div class="card mb-2" style="border:1px solid #e2e8f0; border-radius:12px; overflow:hidden;">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center py-2 px-3">
                            <strong style="color:#104042;"><i class="fas fa-camera"></i> Live Biometric Selfie / Passport Photo</strong>
                            <?php if(!empty($app['selfie_image']) && $app['selfie_image'] !== 'null'): 
                                $sUrl = file_exists("../assets/idcard/" . $app['selfie_image']) ? "../assets/idcard/" . $app['selfie_image'] : "../assets/profile/" . $app['selfie_image'];
                            ?>
                                <a href="<?= htmlspecialchars($sUrl) ?>" download class="btn btn-outline-primary btn-sm py-1">
                                    <i class="fas fa-download"></i> Download Full Image
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="card-body p-3 text-center" style="background:#091d1e;">
                            <?php if(!empty($app['selfie_image']) && $app['selfie_image'] !== 'null'): 
                                $sUrl = file_exists("../assets/idcard/" . $app['selfie_image']) ? "../assets/idcard/" . $app['selfie_image'] : "../assets/profile/" . $app['selfie_image'];
                            ?>
                                <img src="<?= htmlspecialchars($sUrl) ?>" alt="Live Selfie" style="max-width:100%; max-height:420px; border-radius:8px; box-shadow:0 8px 24px rgba(0,0,0,0.4);" class="img-fluid">
                            <?php else: ?>
                                <p class="text-white-50 m-0">No selfie captured</p>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

<?php
include_once("./layout/footer.php");
?>
