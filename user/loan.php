<?php
$pageName = "Loan";
include_once("layouts/header.php");
$acct_id = userDetails('id');

if(isset($_POST['loan-submit'])){
    $amount = floatval($_POST['amount']);
    $loan_remarks = trim($_POST['loan_remarks']);
    $reference_id = uniqid('LN');
    
    if(empty($amount) || $amount <= 0){
        notify_alert('Valid Amount Required', 'info', '3000', 'Close');
    } elseif(empty($loan_remarks)){
        notify_alert('Loan Description Required!', 'info', '3000', 'Close');
    } else {
        $sql2 = "INSERT INTO loan (loan_reference_id,acct_id,amount,loan_remarks) VALUES (:loan_reference_id,:acct_id,:amount,:loan_remarks)";
        $stmt = $conn->prepare($sql2);
        $stmt->execute([
            'loan_reference_id' => $reference_id,
            'acct_id' => $acct_id,
            'amount' => $amount,
            'loan_remarks' => $loan_remarks
        ]);

        $email = $acct_email;
        $APP_NAME = $pageTitle;
        $APP_URL = APP_URL;
        $message = $sendMail->LoanMsg($currency, $amount, $loan_remarks, $fullName, $APP_NAME, $APP_URL);

        $subject = "[LOAN APPLICATION] - $APP_NAME";
        $email_message->send_mail($email, $message, $subject);

        $subject = "[NEW LOAN APPLICATION] - $APP_NAME";
        $email_message->send_mail(WEB_EMAIL, $message, $subject);

        toast_alert('success', 'Your loan application has been submitted for underwriting review.', 'Success');
    }
}
?>

<div id="content" class="main-content">
    <div class="layout-px-spacing">

        <!-- Page Header -->
        <div class="page-header-box">
            <div class="page-title">
                <h1>Credit & Loan Facilities</h1>
                <p>Apply for personal, auto, or commercial financing with competitive fixed interest rates.</p>
            </div>
            <div style="display: flex; gap: 12px; align-items: center;">
                <a href="./loan-transaction.php" class="btn-primary" style="padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-list-alt"></i> My Loan History
                </a>
            </div>
        </div>

        <?php if($acct_stat === 'active'): ?>

        <div style="display: grid; grid-template-columns: 1.6fr 1fr; gap: 30px;" id="loan-layout-grid">
            <!-- Left: Application & Calculator -->
            <div>
                <!-- Category Selectors -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 12px; margin-bottom: 24px;">
                    <div class="loan-type-card active" onclick="selectLoanType('Personal Loan', 5.25, this)">
                        <div class="loan-icon"><i class="fas fa-user-shield"></i></div>
                        <div class="loan-name">Personal</div>
                        <div class="loan-rate">5.25% APR</div>
                    </div>
                    <div class="loan-type-card" onclick="selectLoanType('Auto Loan', 4.85, this)">
                        <div class="loan-icon"><i class="fas fa-car"></i></div>
                        <div class="loan-name">Auto / Vehicle</div>
                        <div class="loan-rate">4.85% APR</div>
                    </div>
                    <div class="loan-type-card" onclick="selectLoanType('Home Mortgage', 6.15, this)">
                        <div class="loan-icon"><i class="fas fa-home"></i></div>
                        <div class="loan-name">Mortgage</div>
                        <div class="loan-rate">6.15% APR</div>
                    </div>
                    <div class="loan-type-card" onclick="selectLoanType('Business Commercial', 7.50, this)">
                        <div class="loan-icon"><i class="fas fa-briefcase"></i></div>
                        <div class="loan-name">Commercial</div>
                        <div class="loan-rate">7.50% APR</div>
                    </div>
                </div>

                <!-- Application Form Card -->
                <div class="transfer-form-container" style="margin-bottom: 24px;">
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-file-signature"></i>
                            <span id="active-loan-heading">Personal Loan Application</span>
                        </div>

                        <form method="POST" id="loanForm">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="amount">Requested Loan Amount (<?= $currency ?>)</label>
                                    <div style="position: relative;">
                                        <span style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); font-weight: 700; color: var(--primary); font-size: 16px;"><?= $currency ?></span>
                                        <input type="number" step="any" min="500" class="form-control" name="amount" id="amount" placeholder="e.g. 10000" value="10000" style="padding-left: 36px; font-size: 16px; font-weight: 600;" required oninput="calculateRepayment()">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="loan-term">Tenure Term</label>
                                    <select id="loan-term" class="form-control" onchange="calculateRepayment()">
                                        <option value="12">12 Months (1 Year)</option>
                                        <option value="24">24 Months (2 Years)</option>
                                        <option value="36" selected>36 Months (3 Years)</option>
                                        <option value="48">48 Months (4 Years)</option>
                                        <option value="60">60 Months (5 Years)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="loan_remarks">Loan Purpose & Collateral Details</label>
                                <textarea id="loan_remarks" name="loan_remarks" class="form-control" rows="3" placeholder="Explain how you plan to deploy the funds and any existing income sources..." required style="resize: vertical;"></textarea>
                            </div>

                            <button type="submit" name="loan-submit" class="btn-primary" style="width: 100%; padding: 15px; font-size: 16px; font-weight: 700; border-radius: 10px; display: flex; align-items: center; justify-content: center; gap: 10px; box-shadow: 0 6px 18px rgba(16, 64, 66, 0.2);">
                                <i class="fas fa-paper-plane"></i> Submit Loan Application
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Real-time Repayment Estimate -->
                <div class="transfer-form-container">
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-calculator"></i>
                            Live Repayment Breakdown
                        </div>

                        <div style="background: rgba(16, 64, 66, 0.03); border: 1px solid rgba(16, 64, 66, 0.08); border-radius: 12px; padding: 20px;">
                            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px;">
                                <div>
                                    <span style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 4px;">Principal Borrowed</span>
                                    <strong style="font-size: 18px; color: var(--primary);" id="calc-principal"><?= $currency ?>10,000.00</strong>
                                </div>
                                <div>
                                    <span style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 4px;">Applied APR</span>
                                    <strong style="font-size: 18px; color: var(--primary);" id="calc-apr">5.25%</strong>
                                </div>
                                <div>
                                    <span style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 4px;">Estimated Monthly Payment</span>
                                    <strong style="font-size: 20px; color: #28a745;" id="calc-monthly"><?= $currency ?>300.83</strong>
                                </div>
                                <div>
                                    <span style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 4px;">Total Payoff (Principal + Interest)</span>
                                    <strong style="font-size: 20px; color: var(--primary);" id="calc-total"><?= $currency ?>10,830.00</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Benchmark Rates & Underwriting Criteria -->
            <div>
                <!-- Institutional Benchmark Rates -->
                <div style="background: #fff; border-radius: 16px; padding: 25px; box-shadow: 0 4px 18px rgba(16, 64, 66, 0.06); border: 1px solid rgba(16, 64, 66, 0.08); margin-bottom: 24px;">
                    <h3 style="font-size: 16px; font-weight: 700; color: var(--primary); margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-percentage" style="color: var(--accent);"></i> Benchmark Lending Rates
                    </h3>

                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 10px; border-bottom: 1px solid rgba(16, 64, 66, 0.08);">
                            <div>
                                <strong style="font-size: 13px; color: var(--primary); display: block;">30-Year Fixed Mortgage</strong>
                                <span style="font-size: 11px; color: var(--text-muted);">Residential Property</span>
                            </div>
                            <span style="background: rgba(16, 64, 66, 0.06); color: var(--primary); font-weight: 700; font-size: 13px; padding: 4px 10px; border-radius: 6px;">6.25%</span>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 10px; border-bottom: 1px solid rgba(16, 64, 66, 0.08);">
                            <div>
                                <strong style="font-size: 13px; color: var(--primary); display: block;">15-Year Fixed Mortgage</strong>
                                <span style="font-size: 11px; color: var(--text-muted);">Accelerated Equity</span>
                            </div>
                            <span style="background: rgba(16, 64, 66, 0.06); color: var(--primary); font-weight: 700; font-size: 13px; padding: 4px 10px; border-radius: 6px;">5.75%</span>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 10px; border-bottom: 1px solid rgba(16, 64, 66, 0.08);">
                            <div>
                                <strong style="font-size: 13px; color: var(--primary); display: block;">Tier 1 Prime Personal</strong>
                                <span style="font-size: 11px; color: var(--text-muted);"><i class="fas fa-star" style="color: var(--gold);"></i> 750+ Credit Score</span>
                            </div>
                            <span style="background: rgba(175, 255, 26, 0.2); color: #0d4530; font-weight: 700; font-size: 13px; padding: 4px 10px; border-radius: 6px;">5.25%</span>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <strong style="font-size: 13px; color: var(--primary); display: block;">Commercial Working Capital</strong>
                                <span style="font-size: 11px; color: var(--text-muted);">Business Revenue Backed</span>
                            </div>
                            <span style="background: rgba(16, 64, 66, 0.06); color: var(--primary); font-weight: 700; font-size: 13px; padding: 4px 10px; border-radius: 6px;">7.50%</span>
                        </div>
                    </div>
                </div>

                <!-- Approval Checklist -->
                <div style="background: linear-gradient(135deg, var(--primary) 0%, #0d3436 100%); border-radius: 16px; padding: 25px; color: #fff; box-shadow: 0 8px 24px rgba(16, 64, 66, 0.2);">
                    <div style="font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: var(--accent); font-weight: 700; margin-bottom: 8px;">
                        Quick Approval
                    </div>
                    <h4 style="font-size: 16px; font-weight: 700; margin-bottom: 14px; color: #fff;">Underwriting Criteria</h4>
                    <ul style="list-style: none; padding: 0; margin: 0; font-size: 13px; line-height: 1.6; opacity: 0.9;">
                        <li style="margin-bottom: 10px; display: flex; align-items: flex-start; gap: 8px;">
                            <i class="fas fa-check-circle" style="color: var(--accent); margin-top: 3px;"></i>
                            <span>Active account in good standing with positive balance history.</span>
                        </li>
                        <li style="margin-bottom: 10px; display: flex; align-items: flex-start; gap: 8px;">
                            <i class="fas fa-check-circle" style="color: var(--accent); margin-top: 3px;"></i>
                            <span>Decision rendered within 24 - 48 business hours.</span>
                        </li>
                        <li style="display: flex; align-items: flex-start; gap: 8px;">
                            <i class="fas fa-check-circle" style="color: var(--accent); margin-top: 3px;"></i>
                            <span>Approved funds are deposited directly into your checking ledger.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <?php else: ?>
        <div style="background: #fff; border-radius: 16px; padding: 35px; border-left: 5px solid #dc3545; box-shadow: 0 6px 20px rgba(0,0,0,0.06); display: flex; align-items: center; gap: 20px;">
            <div style="width: 60px; height: 60px; border-radius: 50%; background: rgba(220, 53, 69, 0.1); color: #dc3545; display: flex; align-items: center; justify-content: center; font-size: 28px; flex-shrink: 0;">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div>
                <h3 style="font-size: 18px; font-weight: 700; color: #dc3545; margin-bottom: 6px;">Credit Facilities Unavailable</h3>
                <p style="font-size: 14px; color: var(--text-muted); margin: 0 0 14px;">Your account is currently on hold or pending KYC verification. Please contact your account manager.</p>
                <a href="mailto:<?= htmlspecialchars($url_email) ?>" class="btn-primary" style="padding: 9px 18px; font-size: 13px; border-radius: 8px; text-decoration: none;">Contact Loan Desk</a>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<style>
.loan-type-card {
    background: #fff;
    border: 2px solid rgba(16, 64, 66, 0.1);
    border-radius: 12px;
    padding: 16px 12px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
}
.loan-type-card:hover {
    border-color: var(--primary);
    transform: translateY(-2px);
}
.loan-type-card.active {
    border-color: var(--primary);
    background: linear-gradient(180deg, #fff 0%, rgba(16, 64, 66, 0.03) 100%);
    box-shadow: 0 0 0 1px var(--primary);
}
.loan-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(16, 64, 66, 0.06);
    color: var(--primary);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 8px;
    font-size: 16px;
}
.loan-type-card.active .loan-icon {
    background: var(--primary);
    color: var(--accent);
}
.loan-name {
    font-size: 13px;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 2px;
}
.loan-rate {
    font-size: 11px;
    font-weight: 600;
    color: var(--text-muted);
}
@media (max-width: 992px) {
    #loan-layout-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>

<script>
let currentApr = 5.25;
const currencySymbol = '<?= $currency ?>';

function selectLoanType(name, apr, el) {
    document.querySelectorAll('.loan-type-card').forEach(c => c.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('active-loan-heading').innerText = name + ' Application';
    currentApr = apr;
    calculateRepayment();
}

function calculateRepayment() {
    const amount = parseFloat(document.getElementById('amount').value) || 0;
    const months = parseInt(document.getElementById('loan-term').value) || 36;
    
    document.getElementById('calc-principal').innerText = currencySymbol + amount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    document.getElementById('calc-apr').innerText = currentApr.toFixed(2) + '%';
    
    if (amount <= 0) {
        document.getElementById('calc-monthly').innerText = currencySymbol + '0.00';
        document.getElementById('calc-total').innerText = currencySymbol + '0.00';
        return;
    }
    
    const monthlyRate = (currentApr / 100) / 12;
    let monthlyPayment;
    if (monthlyRate === 0) {
        monthlyPayment = amount / months;
    } else {
        monthlyPayment = (amount * monthlyRate * Math.pow(1 + monthlyRate, months)) / (Math.pow(1 + monthlyRate, months) - 1);
    }
    const totalPayment = monthlyPayment * months;
    
    document.getElementById('calc-monthly').innerText = currencySymbol + monthlyPayment.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    document.getElementById('calc-total').innerText = currencySymbol + totalPayment.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
}

document.addEventListener('DOMContentLoaded', calculateRepayment);
</script>

<?php
include_once("layouts/footer.php");
?>
