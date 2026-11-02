<?php 
$pageName = "Dashboard";
include 'layouts/header.php'; 

// Welcome message for first visit
if(@!$_COOKIE['firstVisit']){
    setcookie("firstVisit", "no", time() + 3600);
}

// Clear any session transfer data
unset($_SESSION['wire_transfer'], $_SESSION['dom_transfer']);

// Determine time of day greeting
$hour = (int)date('H');
if ($hour < 12) {
    $timeGreeting = "Good Morning";
} elseif ($hour < 17) {
    $timeGreeting = "Good Afternoon";
} else {
    $timeGreeting = "Good Evening";
}
?>

<!-- Main Content Area -->
<main class="main-content">
    <!-- Top Header Bar -->
    <header class="dashboard-header">
        <div class="dashboard-header-left">
            <div style="display: flex; align-items: center; gap: 14px;">
                <button class="dashboard-menu-toggle mobile-only-toggle" id="dashboard-menu-toggle" aria-label="Open sidebar menu" type="button">
                    <i class="fas fa-bars"></i>
                </button>
                <div>
                    <div class="header-greeting">
                        <i class="fas fa-sun"></i>
                        <span><?=$timeGreeting?>, <?=htmlspecialchars($row['firstname'] ?? 'Client')?></span>
                        <span style="opacity: 0.4;">•</span>
                        <span class="header-greeting-date"><?=date('l, F j, Y')?></span>
                    </div>
                    <h1 class="dashboard-header-title">Banking Dashboard</h1>
                </div>
            </div>
        </div>

        <div class="dashboard-header-right">
            <!-- Search Bar -->
            <div class="dashboard-search-bar">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search transactions, wires..." id="quickSearchInput" autocomplete="off">
            </div>

            <!-- Notifications -->
            <button class="notification-bell-btn" title="System Notifications" onclick="location.href='../user/profile.php'" aria-label="Notifications">
                <i class="far fa-bell"></i>
                <span class="notification-badge-dot"></span>
            </button>

            <!-- User Profile Pill -->
            <div class="header-profile-capsule" onclick="location.href='../user/profile.php'" title="View profile">
                <?php if(!empty($row['image']) && $row['image'] !== 'null'): ?>
                    <img src="../assets/profile/<?=htmlspecialchars($row['image'])?>" alt="User avatar" class="header-avatar-img">
                <?php else: ?>
                    <div class="header-avatar-initials">
                        <?=strtoupper(substr($row['firstname'] ?? 'U', 0, 1) . substr($row['lastname'] ?? 'B', 0, 1))?>
                    </div>
                <?php endif; ?>
                <span class="header-username"><?=htmlspecialchars($fullName)?></span>
            </div>
        </div>
    </header>

    <!-- Dashboard Content Container -->
    <div class="dashboard-content">
        <?php 
        $dashKycStatus = strtolower($row['kyc_status'] ?? 'unsubmitted');
        if ($dashKycStatus !== 'approved'): 
        ?>
        <!-- KYC Action Required Banner -->
        <div class="kyc-dashboard-alert" style="background: linear-gradient(135deg, #104042 0%, #08282a 100%); border-radius: 18px; padding: 22px 28px; margin-bottom: 24px; color: #fff; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; border: 1px solid rgba(175, 255, 26, 0.25); box-shadow: 0 10px 28px -6px rgba(16, 64, 66, 0.25); position: relative; overflow: hidden;">
            <div style="position: absolute; right: -20px; top: -20px; width: 140px; height: 140px; background: radial-gradient(circle, rgba(175, 255, 26, 0.15) 0%, transparent 70%); border-radius: 50%; pointer-events: none;"></div>
            
            <div style="display: flex; align-items: center; gap: 18px; position: relative; z-index: 2;">
                <div style="width: 52px; height: 52px; border-radius: 14px; background: rgba(175, 255, 26, 0.15); border: 1.5px solid var(--accent); color: var(--accent); display: flex; align-items: center; justify-content: center; font-size: 24px; flex-shrink: 0;">
                    <i class="fas fa-id-card-clip"></i>
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                        <h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #ffffff;">
                            <?= $dashKycStatus === 'pending' ? 'Identity Verification Under Review' : ($dashKycStatus === 'rejected' ? 'Action Required: Verification Re-submission Needed' : 'Step 2: Complete Identity Verification (KYC)') ?>
                        </h3>
                        <?php if ($dashKycStatus === 'pending'): ?>
                            <span style="background: rgba(245, 158, 11, 0.25); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.4); font-size: 11px; font-weight: 800; padding: 2px 10px; border-radius: 100px; text-transform: uppercase;">In Review</span>
                        <?php elseif ($dashKycStatus === 'rejected'): ?>
                            <span style="background: rgba(239, 68, 68, 0.25); color: #f87171; border: 1px solid rgba(248, 113, 113, 0.4); font-size: 11px; font-weight: 800; padding: 2px 10px; border-radius: 100px; text-transform: uppercase;">Action Needed</span>
                        <?php else: ?>
                            <span style="background: rgba(175, 255, 26, 0.2); color: var(--accent); border: 1px solid rgba(175, 255, 26, 0.4); font-size: 11px; font-weight: 800; padding: 2px 10px; border-radius: 100px; text-transform: uppercase;">Step 2</span>
                        <?php endif; ?>
                    </div>
                    <p style="margin: 0; font-size: 13.5px; color: rgba(255, 255, 255, 0.8); line-height: 1.5; max-width: 680px;">
                        <?= $dashKycStatus === 'pending' 
                            ? 'Your documents have been submitted to our compliance desk. Identity verification is in progress to enable outward transfers and withdrawals.' 
                            : ($dashKycStatus === 'rejected' 
                                ? 'Your recent verification submission was declined. Please re-submit your ID documents to activate transfer capabilities.' 
                                : 'Complete your identity verification (KYC) to activate domestic transfers, international wires, and full financial capabilities on your account.') ?>
                    </p>
                </div>
            </div>

            <div style="position: relative; z-index: 2;">
                <a href="../user/kyc.php" style="background: var(--accent); color: var(--primary); text-decoration: none; padding: 12px 24px; border-radius: 10px; font-weight: 800; font-size: 13.5px; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 16px rgba(175, 255, 26, 0.35); transition: all 0.2s;">
                    <span><?= $dashKycStatus === 'pending' ? 'View Review Status' : ($dashKycStatus === 'rejected' ? 'Re-submit Documents' : 'Complete Verification') ?></span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
        <?php endif; ?>

        <!-- 3 Primary Stats Cards -->
        <div class="stats-cards">
            <!-- Card 1: Main Balance Hero Card -->
            <div class="stat-card hero-balance">
                <div class="card-top-row">
                    <div class="stat-title">Total Account Balance</div>
                    <button class="privacy-toggle-btn" id="toggleBalanceVisibility" title="Toggle balance privacy" type="button" aria-label="Toggle balance privacy">
                        <i class="far fa-eye"></i>
                    </button>
                </div>
                
                <div class="stat-amount privacy-maskable" data-original-val="<?=$currency . number_format($acct_balance, 2, '.', ',')?>">
                    <?=$currency . number_format($acct_balance, 2, '.', ',')?>
                </div>

                <div class="stat-sub-detail">
                    <span class="sub-detail-label">Available Liquid Funds</span>
                    <span class="positive-amt privacy-maskable" data-original-val="<?=$currency . number_format($avail_balance, 2, '.', ',')?>">
                        <?=$currency . number_format($avail_balance, 2, '.', ',')?>
                    </span>
                </div>

                <div class="stat-sub-detail">
                    <span class="sub-detail-label">Daily Transfer Limit Remaining</span>
                    <span style="font-weight: 700; color: #ffffff;" class="privacy-maskable" data-original-val="<?=$currency . number_format($limitRemain, 2, '.', ',')?>">
                        <?=$currency . number_format($limitRemain, 2, '.', ',')?>
                    </span>
                </div>

                <div class="hero-balance-actions">
                    <button class="hero-btn hero-btn-primary" onclick="location.href='../user/deposit.php'" type="button">
                        <i class="fas fa-plus-circle"></i>
                        <span>Deposit Funds</span>
                    </button>
                    <button class="hero-btn hero-btn-secondary" onclick="checkKycBeforeAction(event, '../user/wire-transfer.php')" type="button">
                        <i class="fas fa-paper-plane"></i>
                        <span>Send Money</span>
                    </button>
                </div>
            </div>

            <!-- Card 2: Loan Status Card -->
            <div class="stat-card loan-stat">
                <div class="card-top-row">
                    <div class="stat-title">Active Loan Facility</div>
                    <span class="badge-pill-status <?=isset($row['loan_status']) && $row['loan_status'] == 1 ? 'status-active' : 'status-inactive'?>">
                        <i class="fas fa-circle" style="font-size: 7px;"></i>
                        <?=isset($row['loan_status']) && $row['loan_status'] == 1 ? 'Active Facility' : 'No Active Loan'?>
                    </span>
                </div>

                <div class="stat-amount privacy-maskable" data-original-val="<?=$currency . (isset($row['loan_balance']) ? number_format($row['loan_balance'], 2, '.', ',') : '0.00')?>">
                    <?=$currency . (isset($row['loan_balance']) ? number_format($row['loan_balance'], 2, '.', ',') : '0.00')?>
                </div>

                <div class="stat-sub-detail">
                    <span class="sub-detail-label">Financing Tier</span>
                    <span style="font-weight: 600; color: var(--primary);">
                        <?=isset($row['loan_status']) && $row['loan_status'] == 1 ? 'Approved Facility' : 'Up to $500,000.00'?>
                    </span>
                </div>

                <div class="stat-sub-detail">
                    <span class="sub-detail-label">Facility Access</span>
                    <a href="../user/loan.php" class="btn-card-action">
                        <span><?=isset($row['loan_status']) && $row['loan_status'] == 1 ? 'View Statement' : 'Apply for Loan'?></span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Card 3: Account Status & Tier Card -->
            <div class="stat-card activity-stat">
                <div class="card-top-row">
                    <div class="stat-title">Account Tier & Status</div>
                    <span class="badge-pill-status <?=$acct_stat === 'active' ? 'status-active' : 'status-inactive'?>">
                        <i class="fas fa-shield-check"></i>
                        <?=strtoupper($acct_stat ?? 'ACTIVE')?>
                    </span>
                </div>

                <div class="stat-amount" style="font-size: 22px; color: var(--primary);">
                    <?=htmlspecialchars($row['acct_type'] ?? 'Premier Account')?>
                </div>

                <div class="stat-sub-detail">
                    <span class="sub-detail-label">Account Number</span>
                    <span style="font-family: monospace; font-weight: 700; color: var(--primary); cursor: pointer;" onclick="copyAccountNumber('<?=$row['acct_no']?>')" title="Click to copy account number">
                        <?=htmlspecialchars($row['acct_no'])?> <i class="far fa-copy" style="font-size: 11px; margin-left: 4px; color: var(--text-muted);"></i>
                    </span>
                </div>

                <div class="stat-sub-detail">
                    <span class="sub-detail-label">Direct Routing</span>
                    <a href="../user/domestic-transfer.php" onclick="return checkKycBeforeAction(event, '../user/domestic-transfer.php')" class="btn-card-action">
                        <i class="fas fa-paper-plane"></i>
                        <span>Transfer Out</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Actions Navigation Section -->
        <section class="quick-actions-section">
            <div class="section-header">
                <h2>Quick Financial Actions</h2>
                <span class="section-header-tag"><i class="fas fa-bolt"></i> Instant 24/7 Processing</span>
            </div>
            
            <div class="quick-actions-grid">
                <!-- Action 1: Domestic Transfer -->
                <a href="../user/domestic-transfer.php" onclick="return checkKycBeforeAction(event, '../user/domestic-transfer.php')" class="quick-action-card" style="text-decoration:none; display:block; cursor:pointer;">
                    <div class="action-icon-wrap">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </div>
                    <div class="action-title">Domestic Transfer</div>
                    <div class="action-hint">Local routing transfer</div>
                </a>

                <!-- Action 2: Wire Transfer -->
                <a href="../user/wire-transfer.php" onclick="return checkKycBeforeAction(event, '../user/wire-transfer.php')" class="quick-action-card" style="text-decoration:none; display:block; cursor:pointer;">
                    <div class="action-icon-wrap" style="background: linear-gradient(135deg, #072615 0%, #104042 100%);">
                        <i class="fas fa-globe"></i>
                    </div>
                    <div class="action-title">Wire Transfer</div>
                    <div class="action-hint">International SWIFT transfer</div>
                </a>

                <!-- Action 3: Deposit -->
                <div class="quick-action-card" onclick="location.href='../user/deposit.php'">
                    <div class="action-icon-wrap">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="action-title">Online Deposit</div>
                    <div class="action-hint">Credit crypto or check funds</div>
                </div>

                <!-- Action 4: Withdrawal -->
                <div class="quick-action-card" onclick="checkKycBeforeAction(event, '../user/withdrawal.php')">
                    <div class="action-icon-wrap" style="background: linear-gradient(135deg, #072615 0%, #104042 100%);">
                        <i class="fas fa-money-bill-transfer"></i>
                    </div>
                    <div class="action-title">Withdrawal</div>
                    <div class="action-hint">Request external disbursement</div>
                </div>
            </div>
        </section>

        <!-- Loan Management Widget -->
        <section class="loan-section">
            <div class="section-header">
                <h2>Loan & Mortgage Summary</h2>
                <a href="../user/loan.php" style="font-size: 13px; font-weight: 700; color: var(--primary);">
                    Manage Loans <i class="fas fa-chevron-right" style="font-size: 11px;"></i>
                </a>
            </div>

            <div class="loan-details">
                <?php
                // Get loan information
                $sql = "SELECT * FROM loan WHERE acct_id = :acct_id ORDER BY created_at DESC, loan_id DESC LIMIT 1";
                $stmt = $conn->prepare($sql);
                $stmt->execute(['acct_id' => $user_id]);
                
                if($stmt->rowCount() > 0) {
                    $loan = $stmt->fetch(PDO::FETCH_ASSOC);
                    $loanAmount = $loan['amount'] > 0 ? (float)$loan['amount'] : 1;
                    $loanPaid = isset($loan['amount_paid']) ? (float)$loan['amount_paid'] : 0;
                    $loanPercent = min(100, round(($loanPaid / $loanAmount) * 100));
                ?>
                <div class="loan-info">
                    <div class="loan-type"><?=htmlspecialchars($loan['loan_type'] ?? 'Personal Term Loan')?></div>
                    <div class="loan-amount privacy-maskable" data-original-val="<?=$currency . number_format($loanAmount, 2, '.', ',')?>">
                        <?=$currency . number_format($loanAmount, 2, '.', ',')?>
                    </div>
                    
                    <div class="loan-progress">
                        <div class="progress-bar">
                            <div class="progress" style="width: <?=$loanPercent?>%;"></div>
                        </div>
                        <div class="progress-text">
                            <span><?=$loanPercent?>% Repaid</span>
                            <span class="privacy-maskable" data-original-val="<?=$currency . number_format($loanPaid, 2, '.', ',') . ' / ' . $currency . number_format($loanAmount, 2, '.', ',')?>">
                                <?=$currency . number_format($loanPaid, 2, '.', ',')?> / <?=$currency . number_format($loanAmount, 2, '.', ',')?>
                            </span>
                        </div>
                    </div>

                    <div class="loan-details-row">
                        <div class="detail-item">
                            <span class="detail-label">Next Payment</span>
                            <span class="detail-value privacy-maskable" data-original-val="<?=$currency . number_format($loan['monthly_payment'] ?? 0, 2, '.', ',')?>">
                                <?=$currency . number_format($loan['monthly_payment'] ?? 0, 2, '.', ',')?>
                            </span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Payment Due Date</span>
                            <span class="detail-value"><?=date('d M Y', strtotime($loan['due_date'] ?? 'now'))?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Fixed APR Interest Rate</span>
                            <span class="detail-value"><?=htmlspecialchars($loan['interest_rate'] ?? '4.5')?>%</span>
                        </div>
                    </div>

                    <button class="btn-pay-loan" onclick="location.href='../user/loan.php'" type="button">
                        <i class="fas fa-credit-card"></i>
                        <span>Make Loan Payment</span>
                    </button>
                </div>
                <?php } else { ?>
                <div class="loan-info">
                    <div class="loan-type">Pre-Approved Credit Line</div>
                    <div class="loan-amount">$0.00 Active Balance</div>
                    
                    <div class="loan-progress">
                        <div class="progress-bar">
                            <div class="progress" style="width: 0%;"></div>
                        </div>
                        <div class="progress-text">
                            <span>0% Utilized</span>
                            <span>$0.00 / $500,000.00 Available</span>
                        </div>
                    </div>

                    <div class="loan-details-row">
                        <div class="detail-item">
                            <span class="detail-label">Maximum Financing</span>
                            <span class="detail-value">Up to $500,000.00</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Starting Interest APR</span>
                            <span class="detail-value">3.75% Fixed</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Eligibility Status</span>
                            <span class="detail-value" style="color: var(--success);"><i class="fas fa-check-circle"></i> Pre-Approved</span>
                        </div>
                    </div>

                    <button class="btn-pay-loan" onclick="location.href='../user/loan.php'" type="button">
                        <i class="fas fa-paper-plane"></i>
                        <span>Apply for Loan Facility</span>
                    </button>
                </div>
                <?php } ?>
            </div>
        </section>

        <!-- Wire Transfer History Section -->
        <section class="wire-transfer-section">
            <div class="section-header">
                <h2>Recent Wire Transfers</h2>
                <a href="../user/wire-transaction.php" style="font-size: 13px; font-weight: 700; color: var(--primary);">
                    All Wire Logs <i class="fas fa-chevron-right" style="font-size: 11px;"></i>
                </a>
            </div>

            <div class="wire-transfer-list">
                <?php
                // Get wire transfer information - sorted by latest date/time first
                $sql = "SELECT * FROM wire_transfer WHERE acct_id = :acct_id ORDER BY createdAt DESC, wire_id DESC LIMIT 3";
                $stmt = $conn->prepare($sql);
                $stmt->execute(['acct_id' => $user_id]);
                
                if($stmt->rowCount() > 0) {
                    while($transfer = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $transferStatus = $transfer['wire_status'];
                        $statusText = 'Pending';
                        $statusClass = 'pending';
                        
                        if($transferStatus == 1) {
                            $statusText = 'Completed';
                            $statusClass = 'completed';
                        } elseif($transferStatus == 2) {
                            $statusText = 'On Hold';
                            $statusClass = 'on hold';
                        } elseif($transferStatus == 3) {
                            $statusText = 'Cancelled';
                            $statusClass = 'cancelled';
                        }
                ?>
                <div class="wire-transfer-item">
                    <div class="transfer-icon-pill">
                        <i class="fas fa-arrow-up-right-from-square"></i>
                    </div>
                    <div class="transfer-details-box">
                        <div class="transfer-bank-name"><?=htmlspecialchars($transfer['bank_name'] ?? 'Recipient Bank')?></div>
                        <div class="transfer-meta-row">
                            <span class="transfer-date-text"><?=date('M d, Y', strtotime($transfer['createdAt'] ?? 'now'))?></span>
                            <span class="transfer-meta-dot">•</span>
                            <span class="transfer-ref-tag">TXN ID: <?=htmlspecialchars($transfer['refrence_id'] ?? 'N/A')?></span>
                        </div>
                    </div>
                    <div class="transfer-amt-box">
                        <div class="amt-val privacy-maskable" data-original-val="-<?=$currency . number_format($transfer['amount'] ?? 0, 2, '.', ',')?>">
                            -<?=$currency . number_format($transfer['amount'] ?? 0, 2, '.', ',')?>
                        </div>
                        <span class="status-badge <?=$statusClass?>"><?=$statusText?></span>
                    </div>
                </div>
                <?php 
                    }
                } else { 
                ?>
                <div class="wire-transfer-item" style="justify-content: center; text-align: center; padding: 32px 20px;">
                    <div>
                        <i class="fas fa-clock-rotate-left" style="font-size: 28px; color: var(--text-muted); margin-bottom: 8px;"></i>
                        <div style="font-weight: 700; color: var(--primary);">No Wire Transfer Records Found</div>
                        <div style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">Transfers processed via online banking will automatically show here.</div>
                    </div>
                </div>
                <?php } ?>
            </div>

            <div class="view-all-transfers">
                <button class="btn-view-all" onclick="location.href='../user/wire-transaction.php'" type="button">
                    <span>View Comprehensive Transfer Ledger</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </section>

        <!-- General Transactions Ledger Table -->
        <section class="transactions-section">
            <div class="section-header">
                <h2>Recent Account Transactions</h2>
                <a href="../user/credit-debit_transaction.php" style="font-size: 13px; font-weight: 700; color: var(--primary);">
                    Full Statement <i class="fas fa-chevron-right" style="font-size: 11px;"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="transactions-table">
                    <thead>
                        <tr>
                            <th>Party / Beneficiary</th>
                            <th>Transaction ID</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date &amp; Time</th>
                            <th>Method</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Get transaction information
                        $sql = "SELECT * FROM transactions WHERE user_id = :user_id ORDER BY created_at DESC, time_created DESC, trans_id DESC LIMIT 5";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute(['user_id' => $user_id]);
                        
                        if($stmt->rowCount() > 0) {
                            while($transaction = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                $transType = $transaction['trans_type'];
                                $isCredit = ($transType == '1');
                                $transClass = $isCredit ? 'positive' : 'negative';
                                $transPrefix = $isCredit ? '+' : '-';
                                $transStatus = 'completed';
                                
                                if(isset($transaction['status'])) {
                                    if($transaction['status'] == 0) {
                                        $transStatus = 'pending';
                                    } elseif($transaction['status'] == 2) {
                                        $transStatus = 'cancelled';
                                    }
                                }
                        ?>
                        <tr>
                            <td>
                                <div class="table-user-cell">
                                    <div class="table-avatar-initials">
                                        <?=strtoupper(substr($transaction['sender_name'] ?? 'B', 0, 1))?>
                                    </div>
                                    <span class="table-party-name"><?=htmlspecialchars($transaction['sender_name'] ?? 'Counterparty')?></span>
                                </div>
                            </td>
                            <td>
                                <span class="table-ref-code"><?=htmlspecialchars($transaction['refrence_id'] ?? $transaction['trans_id'])  ?></span>
                            </td>
                            <td class="table-amt-cell <?=$transClass?>">
                                <span class="privacy-maskable" data-original-val="<?=$transPrefix . $currency . number_format($transaction['amount'], 2, '.', ',')?>">
                                    <?=$transPrefix . $currency . number_format($transaction['amount'], 2, '.', ',')?>
                                </span>
                            </td>
                            <td>
                                <span class="status-badge <?=$transStatus?>"><?=ucfirst($transStatus)?></span>
                            </td>
                            <td style="color: var(--text-secondary); font-size: 12.5px;">
                                <?php
                                    $dt = strtotime($transaction['created_at'] ?? 'now');
                                    echo date('M d, Y', $dt) . '<br><small style="font-size:11px;">' . date('h:i A', $dt) . '</small>';
                                ?>
                            </td>
                            <td>
                                <span class="card-type-chip <?=$isCredit ? 'visa' : 'mastercard'?>">
                                    <i class="fab <?=$isCredit ? 'fa-cc-visa' : 'fa-cc-mastercard'?>"></i>
                                    <?=$isCredit ? 'Credit' : 'Debit'?>
                                </span>
                            </td>
                        </tr>
                        <?php 
                            }
                        } else { 
                        ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 36px 20px; color: var(--text-muted);">
                                <i class="fas fa-receipt" style="font-size: 26px; margin-bottom: 8px; display: block;"></i>
                                No transaction records recorded yet. Your transaction history will automatically populate here.
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</main>

<!-- Right Information & Intelligence Sidebar -->
<aside class="right-sidebar">
    <!-- Liquid Balance Widget -->
    <div class="balance-widget-card">
        <div class="balance-widget-label">Total Liquid Capital</div>
        <div class="balance-widget-amount privacy-maskable" data-original-val="<?=$currency . number_format($acct_balance, 2, '.', ',')?>">
            <?=$currency . number_format($acct_balance, 2, '.', ',')?>
        </div>
        <div class="balance-widget-actions">
            <button class="btn-send" onclick="location.href='../user/domestic-transfer.php'" type="button">
                <i class="fas fa-paper-plane"></i>
                <span>Send Money</span>
            </button>
            <button class="btn-withdraw" onclick="location.href='../user/withdrawal.php'" type="button">
                <i class="fas fa-wallet"></i>
                <span>Withdraw</span>
            </button>
        </div>
    </div>

    <!-- Virtual Cards Widget -->
    <div class="cards-section">
        <div class="section-header" style="margin-bottom: 14px;">
            <h3 style="font-size: 16px; margin: 0; color: var(--primary);">Virtual Debit Card</h3>
            <a href="../user/card.php" style="font-size: 12px; font-weight: 700; color: var(--primary);">
                Manage <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
            </a>
        </div>

        <?php if(isset($cardCheck) && $cardCheck): ?>
            <!-- Active Virtual Card Simulation -->
            <div class="credit-card">
                <div class="card-network">
                    <div class="card-emv-chip"></div>
                    <div class="card-contactless">
                        <i class="fas fa-wifi"></i>
                    </div>
                </div>

                <div class="card-number">
                    <?=chunk_split($cardCheck['card_number'] ?? '4123456789012345', 4, ' ')?>
                </div>

                <div class="card-details">
                    <div class="card-holder">
                        <span>Cardholder</span>
                        <span><?=strtoupper($fullName)?></span>
                    </div>
                    <div class="card-expiry">
                        <span>Expires</span>
                        <span><?=htmlspecialchars($cardCheck['card_expiry'] ?? '12/28')?></span>
                    </div>
                    <div>
                        <i class="fab fa-cc-mastercard" style="font-size: 26px; color: #ffffff;"></i>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Card Application Placeholder -->
            <div class="credit-card">
                <div class="card-network">
                    <div class="card-emv-chip"></div>
                    <i class="fas fa-shield-alt" style="color: var(--accent); font-size: 18px;"></i>
                </div>
                <div class="card-number">
                    •••• •••• •••• 8842
                </div>
                <div class="card-details">
                    <div class="card-holder">
                        <span>Cardholder</span>
                        <span><?=strtoupper($fullName)?></span>
                    </div>
                    <div class="card-expiry">
                        <span>Valid Thru</span>
                        <span>12/29</span>
                    </div>
                    <div>
                        <i class="fab fa-cc-mastercard" style="font-size: 26px; color: #ffffff;"></i>
                    </div>
                </div>
            </div>
            <div style="margin-top: 14px; text-align: center;">
                <button class="btn-send" onclick="location.href='../user/card.php'" style="width: 100%;" type="button">
                    <i class="fas fa-plus"></i>
                    <span>Apply for Virtual Card</span>
                </button>
            </div>
        <?php endif; ?>

        <!-- Card Requests Status -->
        <div class="card-requests" style="margin-top: 18px;">
            <div style="font-size: 12.5px; font-weight: 700; color: var(--primary); margin-bottom: 8px;">Card Request Status</div>
            <?php
            $sql = "SELECT * FROM card_request WHERE user_id = :user_id ORDER BY request_id DESC LIMIT 1";
            $stmt = $conn->prepare($sql);
            $stmt->execute(['user_id' => $user_id]);
            
            if($stmt->rowCount() > 0) {
                $request = $stmt->fetch(PDO::FETCH_ASSOC);
                $requestStatus = $request['status'] ?? 0;
                $statusText = 'Processing Application';
                if($requestStatus == 1) $statusText = 'Active & Approved';
                elseif($requestStatus == 2) $statusText = 'Declined';
            ?>
            <div class="request-item">
                <div class="request-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
                <div class="request-details">
                    <div class="request-type">Instant Virtual Card</div>
                    <div class="request-status"><?=$statusText?></div>
                </div>
                <div style="font-size: 11px; color: var(--text-muted);">
                    <?=date('M d', strtotime($request['created_at'] ?? 'now'))?>
                </div>
            </div>
            <?php } else { ?>
            <div class="request-item">
                <div class="request-icon">
                    <i class="fas fa-check" style="color: var(--success);"></i>
                </div>
                <div class="request-details">
                    <div class="request-type">Standard Tier Card</div>
                    <div class="request-status" style="color: var(--success); font-weight: 600;">Eligible for Instant Activation</div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>

    <!-- Messages & Notices Section -->
    <div class="messages-section">
        <div class="section-header" style="margin-bottom: 12px;">
            <h3 style="font-size: 16px; margin: 0; color: var(--primary);">Bank Notifications</h3>
        </div>
        <div class="message-list">
            <?php
            $sql = "SELECT * FROM messages WHERE user_id = :user_id ORDER BY message_id DESC LIMIT 2";
            $stmt = $conn->prepare($sql);
            $stmt->execute(['user_id' => $user_id]);
            
            if($stmt->rowCount() > 0) {
                while($message = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $isRead = $message['is_read'] ?? 0;
            ?>
            <div class="message-item <?=$isRead ? '' : 'unread'?>">
                <div class="message-avatar-wrap">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <div class="message-content">
                    <div class="message-top-row">
                        <span class="message-sender"><?=htmlspecialchars($message['sender'] ?? 'Bank Security')?></span>
                        <span class="message-time"><?=date('h:i A', strtotime($message['created_at'] ?? 'now'))?></span>
                    </div>
                    <div class="message-preview"><?=htmlspecialchars(substr($message['message'] ?? '', 0, 50)) . '...'?></div>
                </div>
            </div>
            <?php 
                }
            } else { 
            ?>
            <div class="message-item">
                <div class="message-avatar-wrap">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <div class="message-content">
                    <div class="message-top-row">
                        <span class="message-sender">Security Center</span>
                        <span class="message-time">Active</span>
                    </div>
                    <div class="message-preview">Account protected with 2FA and multi-factor encryption.</div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>

    <!-- Quick Transfer Mini Form -->
    <div class="send-money-form">
        <div class="send-form-title">
            <i class="fas fa-bolt" style="color: var(--accent);"></i>
            <span>Express Transfer</span>
        </div>

        <form action="../user/domestic-transfer.php" method="GET" onsubmit="return checkKycBeforeAction(event, '../user/domestic-transfer.php')">
            <div class="form-group-compact">
                <label>Recipient Name or Account</label>
                <input type="text" name="recipient_hint" placeholder="Enter beneficiary name or acct" required autocomplete="off">
            </div>

            <div class="form-group-compact">
                <label>Amount (<?=htmlspecialchars($row['acct_currency'] ?? 'USD')?>)</label>
                <input type="number" step="0.01" min="1" name="amount_hint" placeholder="0.00" required>
            </div>

            <button type="submit" class="btn-send-money">
                <span>Continue to Transfer</span>
                <i class="fas fa-arrow-right"></i>
            </button>
        </form>
    </div>

    <!-- 24/7 Dedicated Client Concierge Support -->
    <div style="background: var(--bg-card-alt); border: 1px solid var(--border-subtle); border-radius: var(--radius-xl); padding: 18px; display: flex; align-items: center; gap: 14px;">
        <div style="width: 42px; height: 42px; border-radius: 50%; background: linear-gradient(135deg, var(--primary) 0%, #155558 100%); color: var(--accent); display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
            <i class="fas fa-headset"></i>
        </div>
        <div style="flex: 1; min-width: 0;">
            <div style="font-size: 12.5px; font-weight: 700; color: var(--primary);">24/7 Priority Support</div>
            <div style="font-size: 11.5px; color: var(--text-muted);">Assistance available anytime</div>
        </div>
        <a href="../user/account-manager.php" class="btn-card-action" style="padding: 6px 10px; font-size: 11px;">
            <span>Contact</span>
        </a>
    </div>
</aside>

</div> <!-- End of .container (opened in layouts/header.php) -->

<script>
const isKycApproved = <?= ($dashKycStatus === 'approved') ? 'true' : 'false' ?>;

function checkKycBeforeAction(e, targetUrl) {
    if (!isKycApproved) {
        if (e && e.preventDefault) e.preventDefault();
        
        if (typeof swal === 'function') {
            swal({
                type: 'warning',
                title: 'Identity Verification (KYC) Required',
                text: 'You must complete your Identity Verification (KYC) before you can initiate transfers or transactions on your account.',
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-id-card"></i> Complete KYC Now',
                cancelButtonText: 'Later',
                confirmButtonColor: '#104042',
                padding: '2em'
            }).then(function(result) {
                if (result.value) {
                    window.location.href = '../user/kyc.php';
                }
            });
        } else {
            alert('Identity Verification (KYC) is required before initiating transactions. Please complete verification first.');
            window.location.href = '../user/kyc.php';
        }
        return false;
    }
    if (targetUrl) {
        window.location.href = targetUrl;
    }
    return true;
}
</script>

<?php include 'layouts/footer.php'; ?>