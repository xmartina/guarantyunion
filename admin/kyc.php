<?php
include_once("./layout/header.php");
require_once("../include/kycHelper.php");
ensureKycSchema($conn);

// Handle Quick Approve
if (isset($_POST['quick_approve'])) {
    $app_id = (int)($_POST['app_id'] ?? 0);
    $user_id = (int)($_POST['user_id'] ?? 0);

    if ($app_id > 0 && $user_id > 0) {
        // Update kyc_applications
        $u1 = $conn->prepare("UPDATE kyc_applications SET status = 'approved', reviewed_at = NOW() WHERE id = :id");
        $u1->execute([':id' => $app_id]);

        // Fetch application documents to sync to users
        $appData = $conn->query("SELECT * FROM kyc_applications WHERE id = {$app_id}")->fetch(PDO::FETCH_ASSOC);

        // Update users table
        $u2 = $conn->prepare("UPDATE users SET 
            kyc_status = 'approved', 
            acct_status = 'active', 
            kyc_reviewed_at = NOW(),
            kyc_notes = NULL,
            ssn = :ssn,
            frontID = :front,
            backID = :back
            WHERE id = :uid");
        $u2->execute([
            ':ssn' => $appData['ssn'] ?? '',
            ':front' => $appData['id_front'] ?? '',
            ':back' => $appData['id_back'] ?? '',
            ':uid' => $user_id
        ]);

        // Send confirmation email to user
        try {
            $userRow = $conn->query("SELECT * FROM users WHERE id = {$user_id}")->fetch(PDO::FETCH_ASSOC);
            if ($userRow && !empty($userRow['acct_email'])) {
                $subj = "[VERIFIED] Identity Verification Approved - " . ($pageTitle ?? WEB_TITLE);
                $msgBody = "<p>Dear " . htmlspecialchars($userRow['firstname'] . ' ' . $userRow['lastname']) . ",</p>"
                    . "<p>Your <strong>Identity Verification (KYC)</strong> has been verified and approved by our compliance desk.</p>"
                    . "<p>Your account now has unrestricted capabilities for <strong>Domestic Transfers, International Wires, and Outward Withdrawals</strong>.</p>"
                    . "<p><a href='" . WEB_URL . "/user/dashboard.php' style='background:#104042;color:#fff;padding:10px 20px;text-decoration:none;border-radius:6px;display:inline-block;'>Access Your Banking Portal</a></p>";
                if (isset($email_message) && is_object($email_message)) {
                    $email_message->send_mail($userRow['acct_email'], $msgBody, $subj);
                }
            }
        } catch (Exception $e) {
            error_log("KYC Approval email error: " . $e->getMessage());
        }

        toast_alert("success", "KYC Application has been successfully approved! Account is now active with full transfer privileges.", "Approved!");
    }
}

// Handle Quick Reject
if (isset($_POST['quick_reject'])) {
    $app_id = (int)($_POST['app_id'] ?? 0);
    $user_id = (int)($_POST['user_id'] ?? 0);
    $reason = trim($_POST['reject_reason'] ?? 'Submitted identity documents could not be verified. Please provide clear, legible copies.');

    if ($app_id > 0 && $user_id > 0) {
        // Update kyc_applications
        $u1 = $conn->prepare("UPDATE kyc_applications SET status = 'rejected', admin_remark = :remark, reviewed_at = NOW() WHERE id = :id");
        $u1->execute([':remark' => $reason, ':id' => $app_id]);

        // Update users table
        $u2 = $conn->prepare("UPDATE users SET kyc_status = 'rejected', kyc_notes = :remark, kyc_reviewed_at = NOW() WHERE id = :uid");
        $u2->execute([':remark' => $reason, ':uid' => $user_id]);

        // Send rejection notice to user
        try {
            $userRow = $conn->query("SELECT * FROM users WHERE id = {$user_id}")->fetch(PDO::FETCH_ASSOC);
            if ($userRow && !empty($userRow['acct_email'])) {
                $subj = "[ACTION REQUIRED] Identity Verification Update - " . ($pageTitle ?? WEB_TITLE);
                $msgBody = "<p>Dear " . htmlspecialchars($userRow['firstname'] . ' ' . $userRow['lastname']) . ",</p>"
                    . "<p>Our compliance team reviewed your Identity Verification (KYC) documents and requires updated information.</p>"
                    . "<p><strong>Officer Feedback:</strong> " . htmlspecialchars($reason) . "</p>"
                    . "<p>Please log in to your portal and re-submit your identity documents to unlock transfer privileges.</p>"
                    . "<p><a href='" . WEB_URL . "/user/kyc.php' style='background:#104042;color:#fff;padding:10px 20px;text-decoration:none;border-radius:6px;display:inline-block;'>Re-submit Verification Documents</a></p>";
                if (isset($email_message) && is_object($email_message)) {
                    $email_message->send_mail($userRow['acct_email'], $msgBody, $subj);
                }
            }
        } catch (Exception $e) {
            error_log("KYC Rejection email error: " . $e->getMessage());
        }

        toast_alert("success", "KYC Application has been rejected and customer has been notified.", "Updated");
    }
}

// Summary Statistics
$total_count = (int)$conn->query("SELECT COUNT(*) FROM kyc_applications")->fetchColumn();
$pending_count = (int)$conn->query("SELECT COUNT(*) FROM kyc_applications WHERE status = 'pending'")->fetchColumn();
$approved_count = (int)$conn->query("SELECT COUNT(*) FROM kyc_applications WHERE status = 'approved'")->fetchColumn();
$rejected_count = (int)$conn->query("SELECT COUNT(*) FROM kyc_applications WHERE status = 'rejected'")->fetchColumn();

// Filter Query
$filter = strtolower($_GET['filter'] ?? 'all');
$whereClause = "";
if ($filter === 'pending') {
    $whereClause = "WHERE k.status = 'pending'";
} elseif ($filter === 'approved') {
    $whereClause = "WHERE k.status = 'approved'";
} elseif ($filter === 'rejected') {
    $whereClause = "WHERE k.status = 'rejected'";
}

$sql = "SELECT k.*, u.firstname, u.lastname, u.acct_no, u.acct_email, u.acct_status, u.image as user_avatar 
        FROM kyc_applications k 
        LEFT JOIN users u ON k.user_id = u.id 
        {$whereClause}
        ORDER BY k.id DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div id="content" class="main-content">
    <div class="layout-px-spacing">

        <div class="page-header">
            <div class="page-title">
                <h3>Identity Verification (KYC) Applications</h3>
            </div>
        </div>

        <!-- Summary Statistics Cards -->
        <div class="row layout-top-spacing mb-4">
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 layout-spacing">
                <div class="widget widget-card-four" style="background:#fff; border-radius:12px; padding:20px; box-shadow:0 4px 12px rgba(0,0,0,0.05); border-left:4px solid #104042;">
                    <div class="w-header">
                        <div class="w-info">
                            <h6 class="value mb-1" style="font-size:24px; font-weight:800; color:#104042;"><?= $total_count ?></h6>
                            <p style="font-size:13px; color:#64748b; margin:0; text-transform:uppercase; font-weight:700;">Total Submissions</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 layout-spacing">
                <div class="widget widget-card-four" style="background:#fff; border-radius:12px; padding:20px; box-shadow:0 4px 12px rgba(0,0,0,0.05); border-left:4px solid #f59e0b;">
                    <div class="w-header">
                        <div class="w-info">
                            <h6 class="value mb-1" style="font-size:24px; font-weight:800; color:#f59e0b;"><?= $pending_count ?></h6>
                            <p style="font-size:13px; color:#64748b; margin:0; text-transform:uppercase; font-weight:700;">Pending Review</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 layout-spacing">
                <div class="widget widget-card-four" style="background:#fff; border-radius:12px; padding:20px; box-shadow:0 4px 12px rgba(0,0,0,0.05); border-left:4px solid #10b981;">
                    <div class="w-header">
                        <div class="w-info">
                            <h6 class="value mb-1" style="font-size:24px; font-weight:800; color:#10b981;"><?= $approved_count ?></h6>
                            <p style="font-size:13px; color:#64748b; margin:0; text-transform:uppercase; font-weight:700;">Approved</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 layout-spacing">
                <div class="widget widget-card-four" style="background:#fff; border-radius:12px; padding:20px; box-shadow:0 4px 12px rgba(0,0,0,0.05); border-left:4px solid #ef4444;">
                    <div class="w-header">
                        <div class="w-info">
                            <h6 class="value mb-1" style="font-size:24px; font-weight:800; color:#ef4444;"><?= $rejected_count ?></h6>
                            <p style="font-size:13px; color:#64748b; margin:0; text-transform:uppercase; font-weight:700;">Rejected</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="d-flex align-items-center mb-3" style="gap:10px; flex-wrap:wrap;">
            <a href="./kyc.php?filter=all" class="btn <?= $filter === 'all' ? 'btn-primary' : 'btn-outline-primary' ?> btn-sm">
                All Applications (<?= $total_count ?>)
            </a>
            <a href="./kyc.php?filter=pending" class="btn <?= $filter === 'pending' ? 'btn-warning' : 'btn-outline-warning' ?> btn-sm">
                Pending Review (<?= $pending_count ?>)
            </a>
            <a href="./kyc.php?filter=approved" class="btn <?= $filter === 'approved' ? 'btn-success' : 'btn-outline-success' ?> btn-sm">
                Approved (<?= $approved_count ?>)
            </a>
            <a href="./kyc.php?filter=rejected" class="btn <?= $filter === 'rejected' ? 'btn-danger' : 'btn-outline-danger' ?> btn-sm">
                Rejected (<?= $rejected_count ?>)
            </a>
        </div>

        <!-- Applications Table -->
        <div class="row layout-top-spacing" id="cancel-row">
            <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">
                <div class="widget-content widget-content-area br-6" style="background:#fff; border-radius:12px; padding:24px; box-shadow:0 4px 16px rgba(0,0,0,0.06);">
                    <div class="table-responsive">
                        <table id="default-ordering" class="table table-hover" style="width:100%">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>USER / ACCOUNT</th>
                                    <th>FULL NAME</th>
                                    <th>SSN / TAX ID</th>
                                    <th>ID TYPE</th>
                                    <th>DOCUMENTS PREVIEW</th>
                                    <th>SUBMISSION DATE</th>
                                    <th>STATUS</th>
                                    <th class="text-center">ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($applications)): ?>
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">
                                        <i class="fas fa-id-card mb-2" style="font-size:32px; display:block; opacity:0.4;"></i>
                                        No KYC applications found matching this filter.
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach($applications as $app): 
                                        $userFullName = trim(($app['firstname'] ?? '') . ' ' . ($app['lastname'] ?? ''));
                                        if (empty($userFullName)) $userFullName = $app['full_name'];
                                    ?>
                                    <tr>
                                        <td>#<?= $app['id'] ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <a href="./view_users.php?id=<?= $app['user_id'] ?>" style="font-weight:700; color:#104042;">
                                                        <?= htmlspecialchars($userFullName) ?>
                                                    </a>
                                                    <div style="font-size:12px; color:#64748b;">
                                                        Acct: <strong><?= htmlspecialchars($app['acct_no'] ?? 'N/A') ?></strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><strong><?= htmlspecialchars($app['full_name']) ?></strong></td>
                                        <td>
                                            <span class="ssn-masked" style="font-family:monospace; font-weight:700; cursor:pointer;" onclick="toggleSsn(this, '<?= htmlspecialchars($app['ssn']) ?>')">
                                                ***-**-<?= substr($app['ssn'], -4) ?> <i class="far fa-eye" style="font-size:11px;"></i>
                                            </span>
                                        </td>
                                        <td><span class="badge badge-info"><?= htmlspecialchars($app['id_type']) ?></span></td>
                                        <td>
                                            <div style="display:flex; gap:6px;">
                                                <!-- Front -->
                                                <?php if(!empty($app['id_front']) && $app['id_front'] !== 'null'): ?>
                                                    <img src="../assets/idcard/<?= htmlspecialchars($app['id_front']) ?>" 
                                                         alt="Front ID" 
                                                         title="ID Front (Click to enlarge)"
                                                         style="width:38px; height:28px; object-fit:cover; border-radius:4px; border:1px solid #cbd5e1; cursor:pointer;"
                                                         onclick="openDocViewer('../assets/idcard/<?= htmlspecialchars($app['id_front']) ?>', 'ID Card (Front) - <?= htmlspecialchars($app['full_name']) ?>')">
                                                <?php endif; ?>

                                                <!-- Back -->
                                                <?php if(!empty($app['id_back']) && $app['id_back'] !== 'null'): ?>
                                                    <img src="../assets/idcard/<?= htmlspecialchars($app['id_back']) ?>" 
                                                         alt="Back ID" 
                                                         title="ID Back (Click to enlarge)"
                                                         style="width:38px; height:28px; object-fit:cover; border-radius:4px; border:1px solid #cbd5e1; cursor:pointer;"
                                                         onclick="openDocViewer('../assets/idcard/<?= htmlspecialchars($app['id_back']) ?>', 'ID Card (Back) - <?= htmlspecialchars($app['full_name']) ?>')">
                                                <?php endif; ?>

                                                <!-- Selfie -->
                                                <?php if(!empty($app['selfie_image']) && $app['selfie_image'] !== 'null'): ?>
                                                    <img src="<?= file_exists("../assets/idcard/" . $app['selfie_image']) ? "../assets/idcard/" . htmlspecialchars($app['selfie_image']) : "../assets/profile/" . htmlspecialchars($app['selfie_image']) ?>" 
                                                         alt="Selfie" 
                                                         title="Live Selfie (Click to enlarge)"
                                                         style="width:28px; height:28px; object-fit:cover; border-radius:50%; border:1px solid #10b981; cursor:pointer;"
                                                         onclick="openDocViewer('<?= file_exists("../assets/idcard/" . $app['selfie_image']) ? "../assets/idcard/" . htmlspecialchars($app['selfie_image']) : "../assets/profile/" . htmlspecialchars($app['selfie_image']) ?>', 'Passport Photo / Selfie - <?= htmlspecialchars($app['full_name']) ?>')">
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td style="font-size:12px; color:#64748b;">
                                            <?= date('M d, Y h:i A', strtotime($app['submitted_at'])) ?>
                                        </td>
                                        <td>
                                            <?php if($app['status'] === 'approved'): ?>
                                                <span class="badge badge-success"><i class="fas fa-check-circle"></i> Approved</span>
                                            <?php elseif($app['status'] === 'rejected'): ?>
                                                <span class="badge badge-danger"><i class="fas fa-times-circle"></i> Rejected</span>
                                            <?php else: ?>
                                                <span class="badge badge-warning"><i class="fas fa-clock"></i> Pending</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="./view_kyc.php?id=<?= $app['id'] ?>" class="btn btn-primary btn-sm" title="View Full KYC Dossier">
                                                    <i class="fas fa-eye"></i> Review
                                                </a>
                                                <?php if($app['status'] !== 'approved'): ?>
                                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Approve this KYC application for <?= htmlspecialchars(addslashes($app['full_name'])) ?>? This will activate the account and unlock transfer capabilities.');">
                                                        <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                                                        <input type="hidden" name="user_id" value="<?= $app['user_id'] ?>">
                                                        <button type="submit" name="quick_approve" class="btn btn-success btn-sm" title="Quick Approve">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                <?php if($app['status'] !== 'rejected'): ?>
                                                    <button type="button" class="btn btn-danger btn-sm" title="Reject Application" onclick="openRejectModal('<?= $app['id'] ?>', '<?= $app['user_id'] ?>', '<?= htmlspecialchars(addslashes($app['full_name'])) ?>')">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ==========================================================================
     LIGHTBOX DOCUMENT INSPECTION MODAL
     ========================================================================== -->
<div class="modal fade" id="docViewerModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="background:#0a1f20; color:#fff; border-radius:16px; border:1px solid rgba(175,255,26,0.3);">
            <div class="modal-header" style="border-bottom:1px solid rgba(255,255,255,0.1);">
                <h5 class="modal-title" id="docViewerTitle" style="color:#afff1a; font-weight:800;">Document Viewer</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center p-4">
                <img src="" id="docViewerImg" alt="Document Preview" style="max-width:100%; max-height:550px; border-radius:10px; box-shadow:0 10px 30px rgba(0,0,0,0.5);">
            </div>
            <div class="modal-footer" style="border-top:1px solid rgba(255,255,255,0.1);">
                <a href="" id="docViewerDownload" download class="btn btn-primary btn-sm">
                    <i class="fas fa-download"></i> Download Original
                </a>
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================================================
     REJECT REASON MODAL
     ========================================================================== -->
<div class="modal fade" id="rejectKycModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title text-white"><i class="fas fa-exclamation-triangle"></i> Reject KYC Verification</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="app_id" id="reject_app_id">
                    <input type="hidden" name="user_id" id="reject_user_id">
                    <p>You are declining the KYC verification for: <strong id="reject_user_name"></strong>.</p>
                    <div class="form-group">
                        <label for="reject_reason" class="font-weight-bold">Reason for Rejection (Visible to User):</label>
                        <textarea name="reject_reason" id="reject_reason" class="form-control" rows="4" required placeholder="e.g. The front photo of your ID card is blurry or cropped. Please upload a clear, legible picture with all 4 corners visible."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" name="quick_reject" class="btn btn-danger">Confirm Rejection</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openDocViewer(imgSrc, title) {
    document.getElementById('docViewerImg').src = imgSrc;
    document.getElementById('docViewerDownload').href = imgSrc;
    document.getElementById('docViewerTitle').textContent = title || 'Document Inspection';
    $('#docViewerModal').modal('show');
}

function openRejectModal(appId, userId, userName) {
    document.getElementById('reject_app_id').value = appId;
    document.getElementById('reject_user_id').value = userId;
    document.getElementById('reject_user_name').textContent = userName;
    $('#rejectKycModal').modal('show');
}

function toggleSsn(el, actualSsn) {
    if (el.getAttribute('data-revealed') === 'true') {
        el.innerHTML = '***-**-' + actualSsn.slice(-4) + ' <i class="far fa-eye" style="font-size:11px;"></i>';
        el.setAttribute('data-revealed', 'false');
    } else {
        el.innerHTML = actualSsn + ' <i class="far fa-eye-slash" style="font-size:11px;"></i>';
        el.setAttribute('data-revealed', 'true');
    }
}
</script>

<?php
include_once("./layout/footer.php");
?>
