<?php
$pageName = "Wire Transfer";
include_once("layouts/header.php");
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once("userPinfunction.php");

// List USA banks
$list_us_banks_sql = "SELECT * FROM list_banks";
$stmt = $conn->prepare($list_us_banks_sql);
$stmt->execute();
$list_us_banks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Capture & clear flash messages
$flash_error   = $_SESSION['flash_error']   ?? null;  unset($_SESSION['flash_error']);
$flash_success = $_SESSION['flash_success'] ?? null;  unset($_SESSION['flash_success']);
?>

<div class="main-content">
    <!-- Page Header Card -->
    <div class="page-header-box">
        <div class="page-header-title-wrap">
            <div class="page-header-icon">
                <i class="fas fa-globe"></i>
            </div>
            <div class="page-header-text">
                <h1>International Wire Transfer</h1>
                <div class="page-header-sub">Send funds securely across borders via the global SWIFT network.</div>
            </div>
        </div>
        <div class="page-security-pill">
            <i class="fas fa-shield-check"></i>
            <span>SWIFT GPI Verified</span>
        </div>
    </div>

    <!-- Wire Transfer Steps -->
    <div class="wire-transfer-steps">
        <div class="step active">
            <div class="step-number">1</div>
            <div class="step-label">Transfer Details</div>
        </div>
        <div class="step">
            <div class="step-number">2</div>
            <div class="step-label">Security Review</div>
        </div>
        <div class="step">
            <div class="step-number">3</div>
            <div class="step-label">Authorization</div>
        </div>
        <div class="step">
            <div class="step-number">4</div>
            <div class="step-label">Execution</div>
        </div>
    </div>

    <?php if ($flash_error): ?>
    <div class="alert-custom alert-danger" id="wire-flash-error" style="margin-top:16px; animation: fadeInDown 0.4s ease;">
        <div class="alert-content">
            <div class="alert-icon"><i class="fas fa-circle-exclamation"></i></div>
            <div class="alert-text">
                <strong>Transfer Error: </strong><?= htmlspecialchars($flash_error) ?>
            </div>
        </div>
        <button type="button" onclick="this.closest('.alert-custom').style.display='none'" style="background:none;border:none;cursor:pointer;color:inherit;font-size:18px;padding:0 8px;opacity:0.6;" aria-label="Dismiss">&times;</button>
    </div>
    <?php endif; ?>

    <?php if ($flash_success): ?>
    <div class="alert-custom alert-success" id="wire-flash-success" style="margin-top:16px; animation: fadeInDown 0.4s ease;">
        <div class="alert-content">
            <div class="alert-icon"><i class="fas fa-circle-check"></i></div>
            <div class="alert-text">
                <strong>Success: </strong><?= htmlspecialchars($flash_success) ?>
            </div>
        </div>
        <button type="button" onclick="this.closest('.alert-custom').style.display='none'" style="background:none;border:none;cursor:pointer;color:inherit;font-size:18px;padding:0 8px;opacity:0.6;" aria-label="Dismiss">&times;</button>
    </div>
    <?php endif; ?>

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
                    To protect your account and comply with federal financial regulations, you must complete your <strong>Identity Verification (KYC)</strong> before initiating wire transfers.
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

                <div class="transfer-form-container">
                    <div class="form-title">
                        <i class="fas fa-paper-plane"></i>
                        <span>Transfer Instructions</span>
                    </div>

                    <form method="POST" enctype="multipart/form-data">
                        <!-- Section 1: Amount & Destination -->
                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="fas fa-coins" style="color: var(--primary);"></i>
                                <span>Amount & Destination Country</span>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="amount">Transfer Amount (<?=$currency?>)</label>
                                    <input type="number" step="0.01" min="1" id="amount" name="amount" placeholder="0.00" required>
                                </div>

                                <div class="form-group">
                                    <label for="acct_country">Recipient Country</label>
                                    <select name="acct_country" id="acct_country" required>
                                        <option value="">Select Destination Country</option>
                                        <option value="United States of America">United States of America</option>
                                        <option value="United Kingdom">United Kingdom</option>
                                        <option value="Canada">Canada</option>
                                        <option value="Australia">Australia</option>
                                        <option value="Germany">Germany</option>
                                        <option value="France">France</option>
                                        <option value="Switzerland">Switzerland</option>
                                        <option value="Singapore">Singapore</option>
                                        <option value="United Arab Emirates">United Arab Emirates</option>
                                        <option value="Japan">Japan</option>
                                        <option value="China">China</option>
                                        <option value="India">India</option>
                                        <option value="Brazil">Brazil</option>
                                        <option value="South Africa">South Africa</option>
                                        <option value="Other">Other International Destination</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Beneficiary Banking Information -->
                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="fas fa-landmark" style="color: var(--primary);"></i>
                                <span>Beneficiary Bank Details</span>
                            </div>

                            <div class="form-row">
                                <div class="form-group" id="UsSelected">
                                    <label for="bank_name_us">Bank Name (US Financial Institutions)</label>
                                    <select name="bank_name" id="bank_name_us">
                                        <option value="">Select US Bank</option>
                                        <?php foreach ($list_us_banks as $bank): 
                                            $us_bank_name = $bank['acquiring_institution'];
                                            if ($us_bank_name !== 'acquiring_institution'):
                                        ?>
                                            <option value="<?=htmlspecialchars($us_bank_name)?>"><?=htmlspecialchars($us_bank_name)?></option>
                                        <?php endif; endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group" id="nonUsSelected" style="display: none;">
                                    <label for="bank_name_non_us">Bank Name (International / Non-US)</label>
                                    <input type="text" id="bank_name_non_us" name="bank_name" placeholder="Enter recipient's bank name">
                                </div>

                                <div class="form-group">
                                    <label for="acct_type">Account Classification</label>
                                    <select name="acct_type" id="acct_type" required>
                                        <option value="">Select Account Type</option>
                                        <option value="Checking">Checking Account</option>
                                        <option value="Savings">Savings Account</option>
                                        <option value="Current">Current Account</option>
                                        <option value="Corporate">Corporate / Business Account</option>
                                        <option value="Domicilary Account">Domicilary Account</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="acct_number">Beneficiary Account / IBAN</label>
                                    <input type="text" id="acct_number" name="acct_number" placeholder="Enter account or IBAN number" required>
                                </div>

                                <div class="form-group">
                                    <label for="acct_name">Beneficiary Full Legal Name</label>
                                    <input type="text" id="acct_name" name="acct_name" placeholder="Name as registered on recipient account" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="acct_swift">SWIFT / BIC Code</label>
                                    <input type="text" id="acct_swift" name="acct_swift" placeholder="8 or 11 character SWIFT code" required>
                                </div>

                                <div class="form-group">
                                    <label for="acct_routing">Routing Number / Sort Code</label>
                                    <input type="text" id="acct_routing" name="acct_routing" placeholder="ABA routing or clearing code" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="acct_remarks">Payment Reference / Narration</label>
                                <textarea id="acct_remarks" name="acct_remarks" rows="3" placeholder="Purpose of payment (e.g. Invoice #1042, Family support)" style="resize: none;"></textarea>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit" name="wire_transfer">
                            <i class="fas fa-lock"></i>
                            <span>Authorize & Submit Wire Transfer</span>
                        </button>
                    </form>
                </div>

                <!-- Wire Information Guide -->
                <div class="transfer-info">
                    <h3><i class="fas fa-circle-info" style="color: var(--primary);"></i> Important Wire Transfer Notice</h3>
                    <ul>
                        <li>International wire transfers are routed via ISO 20022 messaging and usually complete within 24 to 48 hours.</li>
                        <li>Verify all recipient details, account numbers, and SWIFT codes accurately before submitting.</li>
                        <li>Depending on your account tier, standard intermediary bank charges may apply.</li>
                        <li>High-value wire transfers may require secondary multi-factor authentication (COT / Tax / IMF / PIN codes).</li>
                    </ul>
                </div>

            <?php else: ?>
                <div class="alert-custom alert-danger">
                    <div class="alert-content">
                        <div class="alert-icon"><i class="fas fa-triangle-exclamation"></i></div>
                        <div class="alert-text">
                            <strong>Notice: </strong>Wire transfer capability is currently suspended on this account. Please reach out to your relationship manager.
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
                        <strong>Service Notice: </strong>Online wire transfers are temporarily undergoing scheduled network maintenance.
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
                    <strong>Account Status Notice: </strong>Your account is currently on <b>HOLD</b>. Kindly complete identity verification with customer support to resume transfers.
                </div>
            </div>
            <a href="mailto:<?=$page['url_email']?>" class="btn-contact">Contact Support</a>
        </div>
    <?php endif; ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const countrySelect = document.getElementById('acct_country');
        const usBank = document.getElementById('UsSelected');
        const nonUsBank = document.getElementById('nonUsSelected');
        
        function updateBankFields() {
            if (!countrySelect) return;
            if (countrySelect.value === 'United States of America') {
                if (usBank) usBank.style.display = 'block';
                if (nonUsBank) nonUsBank.style.display = 'none';
            } else {
                if (usBank) usBank.style.display = 'none';
                if (nonUsBank) nonUsBank.style.display = 'block';
            }
        }

        if (countrySelect) {
            countrySelect.addEventListener('change', updateBankFields);
            updateBankFields();
        }
    });
</script>

<?php
include_once("layouts/footer.php");
?>