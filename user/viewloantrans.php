<?php
$pageName = "View Loan Transaction";
include_once("layouts/header.php");

$id = $_GET['id'] ?? '';

$sql = "SELECT * FROM loan WHERE loan_reference_id=:id";
$stmt = $conn->prepare($sql);
$stmt->execute(['id' => $id]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$result){
    echo "<div id='content' class='main-content'><div class='layout-px-spacing'><div class='page-header-box'><h1>Loan Record Not Found</h1></div></div></div>";
    include_once("layouts/footer.php");
    exit();
}

$loanStatus = loanModalStatus($result);
$loanMsg = empty($result['loan_message']) ? "Your application is currently under formal credit appraisal by our lending committee." : $result['loan_message'];
?>

<div id="content" class="main-content">
    <div class="layout-px-spacing">

        <!-- Page Header -->
        <div class="page-header-box">
            <div class="page-title">
                <h1>Loan Facility Statement</h1>
                <p>Digital underwriting certificate and approval documentation.</p>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="./loan-transaction.php" class="btn-secondary" style="background: #fff; color: var(--primary); border: 1.5px solid rgba(16, 64, 66, 0.2); padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fas fa-arrow-left"></i> All Loans
                </a>
                <a href="javascript:window.print()" class="btn-primary" style="padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fa fa-print"></i> Print Voucher
                </a>
            </div>
        </div>

        <!-- Voucher Receipt Card -->
        <div style="max-width: 650px; margin: 20px auto; background: #fff; border-radius: 20px; box-shadow: 0 10px 35px rgba(16, 64, 66, 0.08); border: 1px solid rgba(16, 64, 66, 0.08); overflow: hidden;">
            <!-- Receipt Header -->
            <div style="background: linear-gradient(135deg, var(--primary) 0%, #0d3436 100%); color: #fff; padding: 30px; text-align: center; position: relative;">
                <div style="width: 60px; height: 60px; border-radius: 50%; background: rgba(175, 255, 26, 0.15); color: var(--accent); display: flex; align-items: center; justify-content: center; font-size: 26px; margin: 0 auto 14px;">
                    <i class="fas fa-file-contract"></i>
                </div>
                <div style="font-size: 12px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--accent); font-weight: 700; margin-bottom: 4px;">Credit Appraisal Record</div>
                <h2 style="font-size: 28px; font-weight: 800; color: #fff; margin: 0 0 10px;"><?= $currency . number_format($result['amount'], 2) ?></h2>
                <div style="display: inline-block; font-size: 12px; font-family: monospace; background: rgba(255, 255, 255, 0.1); padding: 4px 12px; border-radius: 20px;">
                    REF: <?= htmlspecialchars($result['loan_reference_id']) ?>
                </div>
            </div>

            <!-- Receipt Body -->
            <div style="padding: 30px;">
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px 0; border-bottom: 1px solid rgba(16, 64, 66, 0.08);">
                    <span style="font-size: 13px; color: var(--text-muted);">Application Status</span>
                    <div><?= $loanStatus ?></div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px 0; border-bottom: 1px solid rgba(16, 64, 66, 0.08);">
                    <span style="font-size: 13px; color: var(--text-muted);">Borrower Legal Name</span>
                    <strong style="font-size: 14px; color: var(--primary);"><?= $fullName ?></strong>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px 0; border-bottom: 1px solid rgba(16, 64, 66, 0.08);">
                    <span style="font-size: 13px; color: var(--text-muted);">Disbursement Account</span>
                    <span style="font-size: 14px; font-weight: 600; color: var(--primary); font-family: monospace;"><?= $row['acct_no'] ?></span>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px 0; border-bottom: 1px solid rgba(16, 64, 66, 0.08);">
                    <span style="font-size: 13px; color: var(--text-muted);">Stated Purpose</span>
                    <span style="font-size: 13px; font-weight: 600; color: var(--primary); max-width: 60%; text-align: right;"><?= htmlspecialchars($result['loan_remarks']) ?></span>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px 0; border-bottom: 1px solid rgba(16, 64, 66, 0.08);">
                    <span style="font-size: 13px; color: var(--text-muted);">Date of Submission</span>
                    <span style="font-size: 13px; color: var(--text-dark);"><?= date('F d, Y - h:i A', strtotime($result['created_at'] ?? 'now')) ?></span>
                </div>

                <!-- Committee Note -->
                <div style="background: rgba(16, 64, 66, 0.03); border: 1px solid rgba(16, 64, 66, 0.08); border-radius: 12px; padding: 18px; margin-top: 24px;">
                    <div style="font-size: 12px; font-weight: 700; color: var(--primary); margin-bottom: 6px; display: flex; align-items: center; gap: 6px;">
                        <i class="fas fa-comment-dots" style="color: var(--accent);"></i> Underwriter Notes / Committee Response:
                    </div>
                    <div style="font-size: 13px; color: var(--text-dark); line-height: 1.5;">
                        <?= htmlspecialchars($loanMsg) ?>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 25px;">
                    <p style="font-size: 12px; color: var(--text-muted); margin: 0 0 15px;">
                        For questions regarding this credit facility, reference your code with your designated relationship officer.
                    </p>
                    <a href="./account-manager.php" class="btn-primary" style="padding: 10px 20px; font-size: 13px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fas fa-user-tie"></i> Contact Relationship Manager
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<?php
include_once("layouts/footer.php");
?>
