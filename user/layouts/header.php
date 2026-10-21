<?php
require dirname(__DIR__, 2) . '/include/vendor/autoload.php';
ob_start();
// Import required files and initialize session
require_once('../session.php');
require_once("../include/loginFunction.php");
require_once("../include/userClass.php");
require_once("../include/twilioController.php");
require_once("../include/kycHelper.php");
ensureKycSchema($conn);

// Session timeout check (15 minutes)
if(isset($_SESSION["name"])) {
    if(isset($_SESSION['last_login_timestamp']) && (time() - $_SESSION['last_login_timestamp']) > 900) {
        header("location:logout.php");
        exit;
    }
    $_SESSION['last_login_timestamp'] = time();
}

// Redirect if not logged in
if(empty($_SESSION['acct_no'])) {
    header("location:../member-portal.php");
    exit;
}

// Get settings
$sql = "SELECT * FROM settings WHERE id ='1'";
$stmt = $conn->prepare($sql);
$stmt->execute();
$page = $stmt->fetch(PDO::FETCH_ASSOC);

$title = $page['url_name'];
$pageTitle = $title;
$testApi = NULL;
$url_email = $page['url_email'];
$livechat = $page['livechat'];
$trans_limit_min = $page['trans_limit_min'];
$trans_limit_max = $page['trans_limit_max'];

// Get user information
$viesConn = "SELECT * FROM users WHERE acct_no = :acct_no";
$stmt = $conn->prepare($viesConn);
$stmt->execute([
    ':acct_no' => $_SESSION['acct_no']
]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

$user_id = $row['id'];
$acct_stat = $row['acct_status'];

// Get audit logs
$sql = "SELECT * FROM audit_logs ORDER BY datenow DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$logs = $stmt->fetch(PDO::FETCH_ASSOC);

$device = $logs['device'] ?? 'Unknown Device';
$ipAddress = $logs['ipAddress'] ?? '127.0.0.1';
$datenow = $logs['datenow'] ?? date('Y-m-d H:i:s');

// Get temp transactions
$sql = "SELECT * FROM temp_trans WHERE acct_id =:acct_id ORDER BY wire_id DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->execute([
    'acct_id' => $user_id
]);
$temp_trans = $stmt->fetch(PDO::FETCH_ASSOC);

$limitRemain = $row['limit_remain'] ?? 0;
$acct_balance = $row['acct_balance'] ?? 0;
$avail_balance = $row['avail_balance'] ?? 0;

$fullName = $row['firstname']." ".$row['lastname'];
$email = $row['acct_email'];

// Check if user has card
$sql2 = "SELECT * FROM card WHERE user_id=:user_id";
$cardstmt = $conn->prepare($sql2);
$cardstmt->execute([
    'user_id' => $user_id
]);
$cardCheck = $cardstmt->fetch(PDO::FETCH_ASSOC);

$userStatus = userStatus($row);

// Initialize classes
$title = new pageTitle();
$email_message = new message();
$sendMail = new emailMessage();
$sendSms = new twilioController();

// Set currency symbol
$currency = "$";
if ($row['acct_currency'] === 'USD') {
    $currency = "$";
} elseif ($row['acct_currency'] === 'Euro') {
    $currency = "€";
} elseif ($row['acct_currency'] === 'Yuan') {
    $currency = "¥";
} elseif ($row['acct_currency'] === 'GBP') {
    $currency = "£";
} elseif ($row['acct_currency'] === 'CAD') {
    $currency = "¢";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?=$pageName?> - <?=$pageTitle?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="<?=$siteFavicon?>" />
    
    <!-- Core User Stylesheet -->
    <link rel="stylesheet" href="style.css">

    <!-- Standalone Portal Core Scripts -->
    <script src="script.js" defer></script>
</head>
<body>
    <div class="container">
        <!-- Mobile Header Bar -->
        <header class="mobile-header">
            <div class="mobile-brand">
                <a href="../user/dashboard.php" class="mobile-logo-link">
                    <?php if(!empty($siteLogo)): ?>
                        <img src="<?=$siteLogo?>" alt="<?=$pageTitle?>" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                        <span class="mobile-logo-fallback" style="display:none; font-weight:800; color:#fff; font-size:16px;">
                            <i class="fas fa-shield-alt" style="color:#afff1a;"></i> <?=substr($pageTitle, 0, 12)?>
                        </span>
                    <?php else: ?>
                        <span class="mobile-logo-fallback" style="font-weight:800; color:#fff; font-size:16px;">
                            <i class="fas fa-shield-alt" style="color:#afff1a;"></i> <?=$pageTitle?>
                        </span>
                    <?php endif; ?>
                </a>
            </div>

            <div class="mobile-header-right">
                <div class="mobile-user-capsule" onclick="location.href='../user/profile.php'">
                    <?php if(!empty($row['image']) && $row['image'] !== 'null'): ?>
                        <img src="../assets/profile/<?=$row['image']?>" alt="Avatar" class="mobile-avatar-img">
                    <?php else: ?>
                        <div class="mobile-avatar-initials">
                            <?=strtoupper(substr($row['firstname'], 0, 1) . substr($row['lastname'], 0, 1))?>
                        </div>
                    <?php endif; ?>
                </div>

                <button class="mobile-menu-toggle" id="mobile-menu-toggle" aria-label="Toggle navigation menu" type="button">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </header>

        <!-- Mobile Blur Overlay -->
        <div class="mobile-overlay" id="mobile-overlay"></div>

        <!-- Sidebar Navigation -->
        <aside class="sidebar" id="sidebar">
            <!-- Mobile Drawer Close Button -->
            <button class="sidebar-close-btn" id="sidebar-close-btn" aria-label="Close menu" type="button">
                <i class="fas fa-times"></i>
            </button>

            <div class="sidebar-header">
                <a href="../user/dashboard.php" class="brand-link">
                    <div class="brand-emblem">
                        <i class="fas fa-shield-halved"></i>
                    </div>
                    <div class="brand-text">
                        <span class="brand-name"><?=$pageTitle?></span>
                        <span class="brand-badge"><i class="fas fa-lock"></i> Client Portal</span>
                    </div>
                </a>
            </div>

            <!-- User Mini Profile Pill -->
            <div class="sidebar-user-card">
                <div class="user-avatar-wrap">
                    <?php if(!empty($row['image']) && $row['image'] !== 'null'): ?>
                        <img src="../assets/profile/<?=$row['image']?>" alt="Avatar" class="user-avatar-img">
                    <?php else: ?>
                        <div class="user-avatar-initials">
                            <?=strtoupper(substr($row['firstname'], 0, 1) . substr($row['lastname'], 0, 1))?>
                        </div>
                    <?php endif; ?>
                    <span class="status-indicator-dot <?=$acct_stat === 'active' ? 'dot-active' : 'dot-hold'?>"></span>
                </div>
                <div class="user-meta">
                    <div class="user-display-name"><?=$fullName?></div>
                    <div class="user-acct-number" onclick="copyAccountNumber('<?=$row['acct_no']?>')" title="Click to copy account number">
                        <span id="sidebarAcctLabel">No: <?=$row['acct_no']?></span>
                        <i class="far fa-copy copy-icon"></i>
                    </div>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="nav-menu">
                <div class="menu-section-title">CORE BANKING</div>
                <ul class="menu-list">
                    <li class="<?php active('dashboard.php');?>">
                        <a href="../user/dashboard.php">
                            <span class="nav-icon"><i class="fas fa-th-large"></i></span>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="<?php active('deposit.php');?>">
                        <a href="../user/deposit.php">
                            <span class="nav-icon"><i class="fas fa-wallet"></i></span>
                            <span>Online Deposit</span>
                        </a>
                    </li>
                    <li class="<?php active('domestic-transfer.php');?>">
                        <a href="../user/domestic-transfer.php">
                            <span class="nav-icon"><i class="fas fa-arrow-right-arrow-left"></i></span>
                            <span>Domestic Transfer</span>
                        </a>
                    </li>
                    <li class="<?php active('wire-transfer.php');?>">
                        <a href="../user/wire-transfer.php">
                            <span class="nav-icon"><i class="fas fa-globe"></i></span>
                            <span>Wire Transfer</span>
                        </a>
                    </li>
                    <li class="<?php active('card.php');?>">
                        <a href="../user/card.php">
                            <span class="nav-icon"><i class="fas fa-credit-card"></i></span>
                            <span>Virtual Card</span>
                        </a>
                    </li>
                    <li class="<?php active('loan.php');?>">
                        <a href="../user/loan.php">
                            <span class="nav-icon"><i class="fas fa-hand-holding-dollar"></i></span>
                            <span>Loans & Mortgages</span>
                        </a>
                    </li>
                </ul>

                <div class="menu-section-title">TRANSACTIONS</div>
                <ul class="menu-list">
                    <li class="has-submenu">
                        <a href="javascript:void(0);" class="submenu-toggle">
                            <span class="nav-icon"><i class="fas fa-receipt"></i></span>
                            <span>Transaction Logs</span>
                            <i class="fas fa-chevron-right submenu-arrow"></i>
                        </a>
                        <ul class="submenu">
                            <li><a href="../user/credit-debit_transaction.php"><i class="fas fa-circle-dot sub-dot"></i> Credit / Debit</a></li>
                            <li><a href="../user/wire-transaction.php"><i class="fas fa-circle-dot sub-dot"></i> Wire Transfers</a></li>
                            <li><a href="../user/domestic-transaction.php"><i class="fas fa-circle-dot sub-dot"></i> Domestic Wires</a></li>
                            <li><a href="../user/loan-transaction.php"><i class="fas fa-circle-dot sub-dot"></i> Loan History</a></li>
                            <li><a href="../user/withdrawal-transaction.php"><i class="fas fa-circle-dot sub-dot"></i> All Withdrawals</a></li>
                        </ul>
                    </li>
                    <li class="<?php active('withdrawal.php');?>">
                        <a href="../user/withdrawal.php">
                            <span class="nav-icon"><i class="fas fa-money-bill-transfer"></i></span>
                            <span>Withdrawal</span>
                        </a>
                    </li>
                </ul>

                <div class="menu-section-title">ACCOUNT & SERVICES</div>
                <ul class="menu-list">
                    <li class="<?php active('account-manager.php');?>">
                        <a href="../user/account-manager.php">
                            <span class="nav-icon"><i class="fas fa-user-tie"></i></span>
                            <span>Account Manager</span>
                        </a>
                    </li>
                    <li class="<?php active('kyc.php');?>">
                        <a href="../user/kyc.php">
                            <span class="nav-icon"><i class="fas fa-id-card-clip"></i></span>
                            <span>ID Verification</span>
                            <?php 
                                $sideKyc = strtolower($row['kyc_status'] ?? 'unsubmitted');
                                if ($sideKyc === 'approved'):
                            ?>
                                <span style="margin-left:auto; font-size:10px; font-weight:800; background:rgba(16,185,129,0.15); color:#10b981; padding:2px 7px; border-radius:100px; border:1px solid rgba(16,185,129,0.3);"><i class="fas fa-check"></i> Verified</span>
                            <?php elseif ($sideKyc === 'pending'): ?>
                                <span style="margin-left:auto; font-size:10px; font-weight:800; background:rgba(245,158,11,0.15); color:#f59e0b; padding:2px 7px; border-radius:100px; border:1px solid rgba(245,158,11,0.3);">Review</span>
                            <?php else: ?>
                                <span style="margin-left:auto; font-size:10px; font-weight:800; background:rgba(239,68,68,0.15); color:#ef4444; padding:2px 7px; border-radius:100px; border:1px solid rgba(239,68,68,0.3);">Required</span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="has-submenu">
                        <a href="javascript:void(0);" class="submenu-toggle">
                            <span class="nav-icon"><i class="fas fa-gear"></i></span>
                            <span>Settings</span>
                            <i class="fas fa-chevron-right submenu-arrow"></i>
                        </a>
                        <ul class="submenu">
                            <li><a href="../user/profile.php"><i class="fas fa-circle-dot sub-dot"></i> View Profile</a></li>
                            <li><a href="../user/edit-profile.php"><i class="fas fa-circle-dot sub-dot"></i> Account Settings</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>

            <!-- Sidebar Security & Logout Footer -->
            <div class="sidebar-footer">
                <div class="security-chip">
                    <i class="fas fa-shield-check"></i>
                    <span>256-Bit SSL Encrypted</span>
                </div>
                <a href="../user/logout.php" class="sidebar-logout-btn">
                    <i class="fas fa-power-off"></i>
                    <span>Sign Out</span>
                </a>
            </div>
        </aside>
