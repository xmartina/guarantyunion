<?php
$pageName = "Bank Withdrawal";
include("../include/vendor/autoload.php");
include_once("layouts/header.php");

$email = $row['acct_email'];

if(isset($_POST['withdraw'])){
    $user_id = userDetails('id');
    $amount = floatval($_POST['amount']);
    $bankname = trim($_POST['bankname']);
    $account_number = trim($_POST['account_number']);
    $routineno = trim($_POST['routineno']);
    $acctname = trim($_POST['acctname']);

    $trans_type = 2;
    $checkUser = $conn->query("SELECT * FROM users WHERE id='$user_id'");
    $result = $checkUser->fetch(PDO::FETCH_ASSOC);

    $userKycStat = strtolower($row['kyc_status'] ?? 'unsubmitted');
    if ($userKycStat !== 'approved') {
        toast_alert('error', 'Identity Verification (KYC) is required before requesting withdrawals. Please complete KYC verification first.', 'KYC Required');
    } elseif($amount <= 0){
        toast_alert('error', 'Please enter a valid withdrawal amount');
    } elseif($amount > $result['acct_balance']){
        toast_alert('error', 'Insufficient account balance');
    } else {
        $available_balance = ($result['acct_balance'] - $amount);

        $sql = "UPDATE users SET acct_balance=:available_balance WHERE id=:user_id";
        $addUp = $conn->prepare($sql);
        $addUp->execute([
            'available_balance' => $available_balance,
            'user_id' => $user_id
        ]);

        $trans_id = uniqid('WTH');
        $sql = "INSERT INTO withdrawal (user_id,amount,bankname,account_number,routineno,acctname,reference_id,trans_type) VALUES (:user_id,:amount,:bankname,:account_number,:routineno,:acctname,:reference_id,:trans_type)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            'user_id' => $user_id,
            'amount' => $amount,
            'bankname' => $bankname,
            'account_number' => $account_number,
            'routineno' => $routineno,
            'acctname' => $acctname,
            'reference_id' => $trans_id,
            'trans_type' => $trans_type,
        ]);

        $full_name = $user['firstname']. " ". $user['lastname'];
        $APP_NAME = WEB_TITLE;
        $APP_URL = WEB_URL;
        $user_email = $user['acct_email'];

        $message = $sendMail->BankWithdrawMsg($currency, $full_name, $amount, $bankname, $account_number, $routineno, $acctname, $APP_NAME);

        $subject = "[WITHDRAWAL] - " . $APP_NAME;
        $email_message->send_mail($user_email, $message, $subject);

        $subject = "[PENDING WITHDRAWAL] - " . $APP_NAME;
        $email_message->send_mail(WEB_EMAIL, $message, $subject);

        toast_alert('success', 'Your bank payout request has been processed and is pending clearance.', 'Pending');
    }
}
?>

<div id="content" class="main-content">
    <div class="layout-px-spacing">

        <!-- Page Header -->
        <div class="page-header-box">
            <div class="page-title">
                <h1>Bank Account Withdrawal</h1>
                <p>Transfer funds from your bank ledger directly to any linked external bank checking or savings account.</p>
            </div>
            <div class="page-badge">
                <i class="fas fa-wallet"></i> Available: <?= $currency . number_format($acct_balance, 2) ?>
            </div>
        </div>

        <?php if($acct_stat === 'active'): ?>
        <?php 
        $kyc_status = strtolower($row['kyc_status'] ?? 'unsubmitted');
        if ($kyc_status !== 'approved'): 
        ?>
            <div class="kyc-blocked-box" style="background:#ffffff; border-radius:24px; border:1px solid rgba(16,64,66,0.12); padding:48px 32px; text-align:center; box-shadow:0 12px 36px rgba(16,64,66,0.06); margin-top:20px;">
                <div style="width:84px; height:84px; border-radius:50%; background:rgba(245,158,11,0.12); border:2px solid #f59e0b; color:#f59e0b; display:flex; align-items:center; justify-content:center; font-size:36px; margin:0 auto 20px;">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <h2 style="font-size:24px; font-weight:800; color:var(--primary); margin-bottom:10px;">Identity Verification (KYC) Required</h2>
                <p style="color:var(--text-secondary); max-width:580px; margin:0 auto 24px; font-size:15px; line-height:1.6;">
                    Federal AML regulations require all account holders to complete <strong>Identity Verification (KYC)</strong> before requesting liquid balance disbursements or withdrawals.
                </p>
                <div style="display:inline-flex; align-items:center; gap:10px; background:#f8faf9; padding:8px 18px; border-radius:100px; border:1px solid rgba(16,64,66,0.1); margin-bottom:28px;">
                    <span style="font-size:13px; color:var(--text-secondary);">Your Verification Status:</span>
                    <strong style="color:<?= $kyc_status === 'pending' ? '#f59e0b' : '#ef4444' ?>; text-transform:uppercase; font-size:13px;">
                        <?= $kyc_status === 'pending' ? 'In Review' : ($kyc_status === 'rejected' ? 'Action Needed' : 'Not Started') ?>
                    </strong>
                </div>
                <div>
                    <a href="kyc.php" class="btn btn-primary" style="background:var(--primary); color:#fff; padding:14px 32px; border-radius:12px; font-weight:700; text-decoration:none; display:inline-flex; align-items:center; gap:10px; box-shadow:0 8px 24px rgba(16,64,66,0.25);">
                        <i class="fas fa-id-card-clip"></i> <?= $kyc_status === 'pending' ? 'View Verification Status' : 'Complete KYC Verification Now' ?>
                    </a>
                </div>
            </div>
        <?php else: ?>

        <!-- Method Switcher Banner -->
        <div style="display: flex; gap: 15px; margin-bottom: 25px; flex-wrap: wrap;">
            <a href="./bank-withdraw.php" style="background: var(--primary); color: #fff; padding: 12px 20px; border-radius: 10px; font-weight: 700; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(16, 64, 66, 0.2);">
                <i class="fas fa-university" style="color: var(--accent);"></i> Bank Account Payout
            </a>
            <a href="./withdrawal.php" style="background: #fff; color: var(--primary); border: 1.5px solid rgba(16, 64, 66, 0.15); padding: 12px 20px; border-radius: 10px; font-weight: 600; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s ease;">
                <i class="fas fa-coins"></i> Crypto Payout
            </a>
            <a href="./withdrawal-transaction.php" style="background: #fff; color: var(--primary); border: 1.5px solid rgba(16, 64, 66, 0.15); padding: 12px 20px; border-radius: 10px; font-weight: 600; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; margin-left: auto;">
                <i class="fas fa-history"></i> Withdrawal History
            </a>
        </div>

        <div style="display: grid; grid-template-columns: 1.6fr 1fr; gap: 30px;" id="bank-withdraw-grid">
            <!-- Left: Bank Form -->
            <div class="transfer-form-container">
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-university"></i>
                        External Bank Routing Details
                    </div>

                    <!-- KYC Matching Pill -->
                    <div style="background: rgba(16, 64, 66, 0.04); border-left: 4px solid var(--accent); border-radius: 8px; padding: 14px 18px; margin-bottom: 22px; display: flex; align-items: center; gap: 12px;">
                        <i class="fas fa-user-check" style="color: var(--primary); font-size: 18px;"></i>
                        <div style="font-size: 13px; color: var(--text-dark);">
                            Destination beneficiary name must match your legal verified account title: <strong style="color: var(--primary);"><?= $fullName ?></strong>
                        </div>
                    </div>

                    <form method="POST">
                        <input type="hidden" name="acctname" value="<?= htmlspecialchars($fullName) ?>">

                        <div class="form-row">
                            <div class="form-group">
                                <label for="bankname">Recipient Bank Name</label>
                                <input type="text" class="form-control" name="bankname" id="bankname" placeholder="e.g. JPMorgan Chase, Wells Fargo" required>
                            </div>

                            <div class="form-group">
                                <label for="account_number">Bank Account Number</label>
                                <input type="number" class="form-control" name="account_number" id="account_number" placeholder="Enter account number" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="routineno">Routing / ABA Number</label>
                                <input type="text" class="form-control" name="routineno" id="routineno" placeholder="9-digit routing number" required>
                            </div>

                            <div class="form-group">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                    <label for="amount" style="margin: 0;">Withdrawal Amount</label>
                                    <span style="font-size: 12px; color: var(--text-muted); cursor: pointer;" onclick="document.getElementById('amount').value = '<?= $acct_balance ?>'">
                                        Max: <strong style="color: var(--primary);"><?= $currency . number_format($acct_balance, 2) ?></strong>
                                    </span>
                                </div>
                                <div style="position: relative;">
                                    <span style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); font-weight: 700; color: var(--primary); font-size: 16px;"><?= $currency ?></span>
                                    <input type="number" step="any" min="1" max="<?= $acct_balance ?>" class="form-control" name="amount" id="amount" placeholder="0.00" style="padding-left: 36px; font-size: 16px; font-weight: 600;" required>
                                </div>
                            </div>
                        </div>

                        <!-- Summary Breakdown -->
                        <div style="background: rgba(16, 64, 66, 0.03); border: 1px solid rgba(16, 64, 66, 0.08); border-radius: 12px; padding: 18px; margin: 24px 0;">
                            <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 8px;">
                                <span style="color: var(--text-muted);">Transfer Rail</span>
                                <span style="font-weight: 600; color: var(--primary);">Federal ACH / Fedwire</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 8px;">
                                <span style="color: var(--text-muted);">Settlement Window</span>
                                <span style="font-weight: 600; color: var(--primary);">1 - 2 Business Days</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 14px; font-weight: 700; padding-top: 8px; border-top: 1px dashed rgba(16, 64, 66, 0.15); color: var(--primary);">
                                <span>Wiring Fee</span>
                                <span style="color: #28a745;">$0.00 (Standard Payout)</span>
                            </div>
                        </div>

                        <button type="submit" name="withdraw" class="btn-primary" style="width: 100%; padding: 15px; font-size: 16px; font-weight: 700; border-radius: 10px; display: flex; align-items: center; justify-content: center; gap: 10px; box-shadow: 0 6px 18px rgba(16, 64, 66, 0.2);">
                            <i class="fas fa-check-circle"></i> Submit Bank Withdrawal Request
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right: Status & Compliance Info -->
            <div>
                <!-- Liquid Balance Card -->
                <div style="background: linear-gradient(135deg, var(--primary) 0%, #0d3436 100%); border-radius: 16px; padding: 25px; color: #fff; margin-bottom: 24px; box-shadow: 0 8px 24px rgba(16, 64, 66, 0.2);">
                    <div style="font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: var(--accent); font-weight: 700; margin-bottom: 8px;">
                        Liquid Payout Balance
                    </div>
                    <div style="font-size: 32px; font-weight: 800; letter-spacing: -0.5px; margin-bottom: 12px;">
                        <?= $currency . number_format($acct_balance, 2) ?>
                    </div>
                    <div style="display: flex; align-items: center; justify-content: space-between; font-size: 12px; opacity: 0.85; padding-top: 12px; border-top: 1px solid rgba(255,255,255,0.15);">
                        <span>Account Holder</span>
                        <span style="font-weight: 600;"><?= $fullName ?></span>
                    </div>
                </div>

                <!-- Clearing Rules -->
                <div style="background: #fff; border-radius: 16px; padding: 25px; box-shadow: 0 4px 18px rgba(16, 64, 66, 0.06); border: 1px solid rgba(16, 64, 66, 0.08);">
                    <h3 style="font-size: 16px; font-weight: 700; color: var(--primary); margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-shield-alt" style="color: var(--accent);"></i> Banking Security Notice
                    </h3>
                    <ul style="list-style: none; padding: 0; margin: 0; font-size: 13px; color: var(--text-dark); line-height: 1.6;">
                        <li style="margin-bottom: 12px; display: flex; align-items: flex-start; gap: 8px;">
                            <i class="fas fa-check" style="color: #28a745; margin-top: 3px;"></i>
                            <span>Disbursements are executed via Federal Reserve ACH or correspondent wire networks.</span>
                        </li>
                        <li style="margin-bottom: 12px; display: flex; align-items: flex-start; gap: 8px;">
                            <i class="fas fa-check" style="color: #28a745; margin-top: 3px;"></i>
                            <span>Cutoff time for same-day batch processing is 3:00 PM EST on business days.</span>
                        </li>
                        <li style="display: flex; align-items: flex-start; gap: 8px;">
                            <i class="fas fa-check" style="color: #28a745; margin-top: 3px;"></i>
                            <span>Need crypto payout instead? <a href="./withdrawal.php" style="color: var(--primary); font-weight: 700;">Use Crypto Withdrawal &rarr;</a></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <?php endif; ?>
        <?php else: ?>
        <div style="background: #fff; border-radius: 16px; padding: 35px; border-left: 5px solid #dc3545; box-shadow: 0 6px 20px rgba(0,0,0,0.06); display: flex; align-items: center; gap: 20px;">
            <div style="width: 60px; height: 60px; border-radius: 50%; background: rgba(220, 53, 69, 0.1); color: #dc3545; display: flex; align-items: center; justify-content: center; font-size: 28px; flex-shrink: 0;">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div>
                <h3 style="font-size: 18px; font-weight: 700; color: #dc3545; margin-bottom: 6px;">Withdrawal Suspended</h3>
                <p style="font-size: 14px; color: var(--text-muted); margin: 0 0 14px;">Your account is currently restricted from requesting outbound disbursements. Contact compliance.</p>
                <a href="mailto:<?= htmlspecialchars($url_email) ?>" class="btn-primary" style="padding: 9px 18px; font-size: 13px; border-radius: 8px; text-decoration: none;">Contact Compliance Desk</a>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<style>
@media (max-width: 992px) {
    #bank-withdraw-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>

<?php
include_once("layouts/footer.php");
?>
