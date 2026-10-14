<?php
$pageName = "Crypto Withdrawal";
include("../include/vendor/autoload.php");
include_once("layouts/header.php");

$email = $row['acct_email'];

if(isset($_POST['withdraw'])){
    $user_id = userDetails('id');
    $amount = floatval($_POST['amount']);
    $withdraw_method = $_POST['withdraw_method'];
    $wallet_address = trim($_POST['wallet_address']);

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
        $sql = "INSERT INTO withdrawal (user_id,amount,withdraw_method,wallet_address,reference_id,trans_type) VALUES (:user_id,:amount,:withdraw_method,:wallet_address,:reference_id,:trans_type)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            'user_id' => $user_id,
            'amount' => $amount,
            'withdraw_method' => $withdraw_method,
            'wallet_address' => $wallet_address,
            'reference_id' => $trans_id,
            'trans_type' => $trans_type,
        ]);

        $full_name = $user['firstname']. " ". $user['lastname'];
        $APP_NAME = WEB_TITLE;
        $APP_URL = WEB_URL;
        $user_email = $user['acct_email'];

        $message = $sendMail->WithdrawMsg($currency, $full_name, $amount, $withdraw_method, $wallet_address, $APP_NAME);

        $subject = "[WITHDRAWAL] - " . $APP_NAME;
        $email_message->send_mail($user_email, $message, $subject);

        $subject = "[PENDING WITHDRAWAL] - " . $APP_NAME;
        $email_message->send_mail(WEB_EMAIL, $message, $subject);

        toast_alert('success', 'Your withdrawal request has been submitted for treasury settlement.', 'Pending');
    }
}
?>

<div id="content" class="main-content">
    <div class="layout-px-spacing">

        <!-- Page Header -->
        <div class="page-header-box">
            <div class="page-title">
                <h1>Crypto Withdrawal</h1>
                <p>Withdraw your liquid account balance directly to any external cryptocurrency wallet address.</p>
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
            <a href="./withdrawal.php" style="background: var(--primary); color: #fff; padding: 12px 20px; border-radius: 10px; font-weight: 700; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(16, 64, 66, 0.2);">
                <i class="fas fa-coins" style="color: var(--accent);"></i> Cryptocurrency Payout
            </a>
            <a href="./bank-withdraw.php" style="background: #fff; color: var(--primary); border: 1.5px solid rgba(16, 64, 66, 0.15); padding: 12px 20px; border-radius: 10px; font-weight: 600; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s ease;">
                <i class="fas fa-university"></i> Bank Account Payout
            </a>
            <a href="./withdrawal-transaction.php" style="background: #fff; color: var(--primary); border: 1.5px solid rgba(16, 64, 66, 0.15); padding: 12px 20px; border-radius: 10px; font-weight: 600; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; margin-left: auto;">
                <i class="fas fa-history"></i> Withdrawal History
            </a>
        </div>

        <div style="display: grid; grid-template-columns: 1.6fr 1fr; gap: 30px;" id="withdraw-layout-grid">
            <!-- Left: Crypto Form -->
            <div class="transfer-form-container">
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-paper-plane"></i>
                        Payout Request Form
                    </div>

                    <form method="POST">
                        <div class="form-group">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                <label for="amount" style="margin: 0;">Withdrawal Amount (<?= $currency ?>)</label>
                                <span style="font-size: 12px; color: var(--text-muted); cursor: pointer;" onclick="document.getElementById('amount').value = '<?= $acct_balance ?>'">
                                    Max: <strong style="color: var(--primary);"><?= $currency . number_format($acct_balance, 2) ?></strong>
                                </span>
                            </div>
                            <div style="position: relative;">
                                <span style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); font-weight: 700; color: var(--primary); font-size: 16px;"><?= $currency ?></span>
                                <input type="number" step="any" min="1" max="<?= $acct_balance ?>" class="form-control" name="amount" id="amount" placeholder="0.00" style="padding-left: 36px; font-size: 16px; font-weight: 600;" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="withdraw_method">Cryptocurrency Asset</label>
                                <select name="withdraw_method" id="withdraw_method" class="form-control" required>
                                    <option value="">-- Select Crypto --</option>
                                    <?php
                                    $sql = $conn->query("SELECT * FROM crypto_currency ORDER BY crypto_name");
                                    while($rs = $sql->fetch(PDO::FETCH_ASSOC)){
                                        ?>
                                        <option value="<?= $rs['id'] ?>"><?= ucwords($rs['crypto_name']) ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="network_speed">Settlement Priority</label>
                                <select id="network_speed" class="form-control">
                                    <option value="standard">Standard Network (Regular)</option>
                                    <option value="priority">Priority Blockchain Rail (Fast)</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="wallet_address">Destination Wallet Address</label>
                            <input type="text" class="form-control" name="wallet_address" id="wallet_address" placeholder="e.g. 1A1zP1eP5QGefi2DMPTfTL5SLmv7DivfNa or 0x..." required style="font-family: monospace; font-size: 14px;">
                            <small style="color: var(--text-muted); display: block; margin-top: 6px; font-size: 12px;">
                                Double check your wallet address. Funds transferred to an incorrect address cannot be reversed.
                            </small>
                        </div>

                        <!-- Summary Breakdown -->
                        <div style="background: rgba(16, 64, 66, 0.03); border: 1px solid rgba(16, 64, 66, 0.08); border-radius: 12px; padding: 18px; margin: 24px 0;">
                            <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 8px;">
                                <span style="color: var(--text-muted);">Network Transaction Fee</span>
                                <span style="font-weight: 600; color: #28a745;">Free (Waived by Bank)</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 8px;">
                                <span style="color: var(--text-muted);">Estimated Confirmation</span>
                                <span style="font-weight: 600; color: var(--primary);">10 - 30 Minutes</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 14px; font-weight: 700; padding-top: 8px; border-top: 1px dashed rgba(16, 64, 66, 0.15); color: var(--primary);">
                                <span>Security Level</span>
                                <span style="color: var(--primary);"><i class="fas fa-lock" style="color: var(--accent);"></i> 256-bit Encrypted</span>
                            </div>
                        </div>

                        <button type="submit" name="withdraw" class="btn-primary" style="width: 100%; padding: 15px; font-size: 16px; font-weight: 700; border-radius: 10px; display: flex; align-items: center; justify-content: center; gap: 10px; box-shadow: 0 6px 18px rgba(16, 64, 66, 0.2);">
                            <i class="fas fa-arrow-circle-right"></i> Authorize Crypto Payout
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right: Account Status & Notes -->
            <div>
                <!-- Balance Capsule -->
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

                <!-- Guidelines Card -->
                <div style="background: #fff; border-radius: 16px; padding: 25px; box-shadow: 0 4px 18px rgba(16, 64, 66, 0.06); border: 1px solid rgba(16, 64, 66, 0.08);">
                    <h3 style="font-size: 16px; font-weight: 700; color: var(--primary); margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-info-circle" style="color: var(--accent);"></i> Payout Notice
                    </h3>
                    <ul style="list-style: none; padding: 0; margin: 0; font-size: 13px; color: var(--text-dark); line-height: 1.6;">
                        <li style="margin-bottom: 12px; display: flex; align-items: flex-start; gap: 8px;">
                            <i class="fas fa-check" style="color: #28a745; margin-top: 3px;"></i>
                            <span>All digital asset withdrawals are checked by our automated security oracle before broadcasting.</span>
                        </li>
                        <li style="margin-bottom: 12px; display: flex; align-items: flex-start; gap: 8px;">
                            <i class="fas fa-check" style="color: #28a745; margin-top: 3px;"></i>
                            <span>You will receive an instant email receipt containing transaction reference ID upon broadcast.</span>
                        </li>
                        <li style="display: flex; align-items: flex-start; gap: 8px;">
                            <i class="fas fa-check" style="color: #28a745; margin-top: 3px;"></i>
                            <span>Prefer a direct wire into your domestic bank? <a href="./bank-withdraw.php" style="color: var(--primary); font-weight: 700;">Use Bank Payout &rarr;</a></span>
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
    #withdraw-layout-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>

<?php
include_once("layouts/footer.php");
?>
