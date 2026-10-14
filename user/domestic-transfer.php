<?php
$pageName = "Domestic Transfer";
include_once("layouts/header.php");
require_once("./userPinfunction.php");
?>

<div class="main-content">
    <!-- Page Header Card -->
    <div class="page-header-box">
        <div class="page-header-title-wrap">
            <div class="page-header-icon">
                <i class="fas fa-arrow-right-arrow-left"></i>
            </div>
            <div class="page-header-text">
                <h1>Domestic Bank Transfer</h1>
                <div class="page-header-sub">Transfer funds instantly to any local financial institution or domestic account.</div>
            </div>
        </div>
        <div class="page-security-pill">
            <i class="fas fa-bolt"></i>
            <span>Real-Time Local Settlement</span>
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
                    To protect your account and comply with federal financial regulations, you must complete your <strong>Identity Verification (KYC)</strong> before initiating domestic transfers.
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
            <?php if($page['transfer'] == '1'): ?>
                <?php if($row['transfer'] == '1'): ?>

                <!-- Beneficiary Selection Quick Bar -->
                <div class="beneficiary-section">
                    <div class="section-header" style="margin-bottom: 8px;">
                        <h2 style="font-size: 17px;"><i class="fas fa-users" style="color: var(--primary); margin-right: 8px;"></i> Saved Local Beneficiaries</h2>
                        <span style="font-size: 12px; color: var(--text-muted);">Click to auto-populate</span>
                    </div>
                    
                    <div class="beneficiary-list">
                        <div class="beneficiary-card" onclick="selectBeneficiary('Chase Bank', 'John Doe', '8839201948', 'Checking')">
                            <div class="beneficiary-icon">JD</div>
                            <div class="beneficiary-name">John Doe</div>
                            <div class="beneficiary-bank">Chase Bank NA</div>
                            <div class="beneficiary-account">•••• 1948</div>
                        </div>

                        <div class="beneficiary-card" onclick="selectBeneficiary('Bank of America', 'Jane Smith', '9403810294', 'Savings')">
                            <div class="beneficiary-icon">JS</div>
                            <div class="beneficiary-name">Jane Smith</div>
                            <div class="beneficiary-bank">Bank of America</div>
                            <div class="beneficiary-account">•••• 0294</div>
                        </div>

                        <div class="beneficiary-card" onclick="selectBeneficiary('Wells Fargo', 'Robert Johnson', '4729103859', 'Checking')">
                            <div class="beneficiary-icon">RJ</div>
                            <div class="beneficiary-name">Robert Johnson</div>
                            <div class="beneficiary-bank">Wells Fargo</div>
                            <div class="beneficiary-account">•••• 3859</div>
                        </div>
                    </div>
                </div>

                <!-- Domestic Transfer Form Container -->
                <div class="transfer-form-container">
                    <div class="form-title">
                        <i class="fas fa-money-bill-transfer"></i>
                        <span>Transfer Instructions</span>
                    </div>

                    <form method="POST" enctype="multipart/form-data">
                        <!-- Source & Amount -->
                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="fas fa-wallet" style="color: var(--primary);"></i>
                                <span>Debit Source & Transfer Amount</span>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="from-account">From Account</label>
                                    <select id="from-account">
                                        <option value="primary">Primary Account (<?=$row['acct_no']?>) - <?=$currency . number_format($row['acct_balance'], 2)?></option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="amount">Transfer Amount (<?=$currency?>)</label>
                                    <input type="number" step="0.01" min="1" id="amount" name="amount" placeholder="0.00" value="<?php echo isset($_GET['amount_hint']) ? htmlspecialchars($_GET['amount_hint']) : ''; ?>" required>
                                </div>
                            </div>
                        </div>

                        <!-- Beneficiary Details -->
                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="fas fa-building-columns" style="color: var(--primary);"></i>
                                <span>Beneficiary Bank & Account Information</span>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="bank_name">Beneficiary Bank Name</label>
                                    <input type="text" id="bank_name" name="bank_name" placeholder="e.g. JPMorgan Chase, Citi, Wells Fargo" required>
                                </div>

                                <div class="form-group">
                                    <label for="acct_name">Beneficiary Full Name</label>
                                    <input type="text" id="acct_name" name="acct_name" placeholder="Enter recipient's full account name" value="<?php echo isset($_GET['recipient_hint']) ? htmlspecialchars($_GET['recipient_hint']) : ''; ?>" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="acct_number">Beneficiary Account Number</label>
                                    <input type="number" id="acct_number" name="acct_number" placeholder="Enter 10-12 digit account number" required>
                                </div>

                                <div class="form-group">
                                    <label for="acct_type">Account Type</label>
                                    <select name="acct_type" id="acct_type" required>
                                        <option value="">Select Account Type</option>
                                        <option value="Checking" selected>Checking Account</option>
                                        <option value="Savings">Savings Account</option>
                                        <option value="Current">Current Account</option>
                                        <option value="Fixed Deposit">Fixed Deposit Account</option>
                                        <option value="Joint Account">Joint Account</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="transfer-date">Execution Date</label>
                                    <input type="date" id="transfer-date" value="<?=date('Y-m-d')?>">
                                </div>

                                <div class="form-group">
                                    <label for="transfer-purpose">Purpose of Transfer</label>
                                    <select id="transfer-purpose">
                                        <option value="personal">Personal Transfer / Support</option>
                                        <option value="business">Commercial & Trade Settlement</option>
                                        <option value="bills">Bill Payment & Utilities</option>
                                        <option value="investment">Investment & Real Estate</option>
                                        <option value="other">Other Payment</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="acct_remarks">Description / Payment Note</label>
                                <textarea id="acct_remarks" name="acct_remarks" rows="3" placeholder="Add an optional memo or note for recipient" style="resize: none;"></textarea>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit" name="domestic-transfer">
                            <i class="fas fa-lock"></i>
                            <span>Process Domestic Transfer</span>
                        </button>
                    </form>
                </div>

                <!-- Transfer Info Callout -->
                <div class="transfer-info">
                    <h3><i class="fas fa-circle-info" style="color: var(--primary);"></i> Domestic Transfer Guidelines</h3>
                    <ul>
                        <li>Domestic transfers are routed via local clearing networks and settle in real time or within 1 business day.</li>
                        <li>No transaction fee applies for intra-bank transfers within <?php echo WEB_TITLE; ?>.</li>
                        <li>Daily transfer limit: <?=$currency . number_format($limitRemain, 2)?>.</li>
                        <li>Funds will be instantly debited from your primary checking balance once authorized.</li>
                    </ul>
                </div>

            <?php else: ?>
                <div class="alert-custom alert-danger">
                    <div class="alert-content">
                        <div class="alert-icon"><i class="fas fa-triangle-exclamation"></i></div>
                        <div class="alert-text">
                            <strong>Notice: </strong>Domestic transfer capability is currently disabled for this account. Contact client support.
                        </div>
                    </div>
                    <a href="mailto:<?=$page['url_email']?>" class="btn-contact">Contact Support</a>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert-custom alert-danger">
                <div class="alert-content">
                    <div class="alert-icon"><i class="fas fa-ban"></i></div>
                    <div class="alert-text">
                        <strong>Service Notice: </strong>Local domestic clearing is currently undergoing system optimization.
                    </div>
                </div>
                <a href="mailto:<?=$page['url_email']?>" class="btn-contact">Contact Support</a>
            </div>
        <?php endif; ?>
        <?php endif; ?>
    <?php else: ?>
        <div class="alert-custom alert-danger">
            <div class="alert-content">
                <div class="alert-icon"><i class="fas fa-circle-exclamation"></i></div>
                <div class="alert-text">
                    <strong>Account Notice: </strong>Your account is currently on <b>HOLD</b>. Kindly complete verification to resume transactions.
                </div>
            </div>
            <a href="mailto:<?=$page['url_email']?>" class="btn-contact">Contact Support</a>
        </div>
    <?php endif; ?>
</div>

<script>
    function selectBeneficiary(bank, name, acct, type) {
        document.getElementById('bank_name').value = bank;
        document.getElementById('acct_name').value = name;
        document.getElementById('acct_number').value = acct;
        if(type) {
            document.getElementById('acct_type').value = type;
        }
        
        // Highlight active beneficiary card
        document.querySelectorAll('.beneficiary-card').forEach(card => {
            card.classList.remove('selected');
        });
        if (event && event.currentTarget) {
            event.currentTarget.classList.add('selected');
        }
    }
</script>

<?php
include_once("layouts/footer.php");
?>
