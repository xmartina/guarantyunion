<?php
ob_start();
require_once("./include/loginFunction.php");
require_once ('./session.php');
$sql = "SELECT * FROM settings WHERE id ='1'";
$stmt = $conn->prepare($sql);
$stmt->execute();

$page = $stmt->fetch(PDO::FETCH_ASSOC);

$title = $page['url_name'];

$pageTitle = $title;
$BANK_PHONE = $page['url_tel'];

$title = new pageTitle();
$email_message = new message();
$sendMail = new emailMessage();

require_once("include/userClass.php");
require_once("include/loginFunction.php");


if(@$_SESSION['acct_no']){
    header("Location:./user/dashboard.php");
    exit;
}
  
if(isset($_POST["sub"]))  
{  
    $_SESSION["name"] = $_POST["name"];  
    $_SESSION['last_login_timestamp'] = time();  
    header("location:index.php");       
    exit;
}

// Track login error for inline display
$loginError = '';

if(isset($_POST['login'])){
    // NOTE: never run htmlspecialchars/htmlentities over a password before
    // password_verify() — it changes the value and breaks passwords that
    // contain special characters (registration hashes the RAW password).
    $login_email = trim(strtolower((string)($_POST['login_email'] ?? '')));
    $acct_password = (string)($_POST['acct_password'] ?? '');

    // Validate empty fields
    if($login_email === '') {
        $loginError = 'Please enter your email address.';
    } elseif(!filter_var($login_email, FILTER_VALIDATE_EMAIL)) {
        $loginError = 'Please enter a valid email address.';
    } elseif($acct_password === '') {
        $loginError = 'Please enter your Password.';
    } else {
        $log = "SELECT * FROM users WHERE acct_email = :acct_email";
        $stmt = $conn->prepare($log);
        $stmt->execute([
            'acct_email' => $login_email
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($stmt->rowCount() === 0){
            $loginError = 'No account found with that email address. Please check and try again.';
        }else{
            $validPassword = password_verify($acct_password, $user['acct_password']);

            if ($validPassword === false){
                $loginError = 'Incorrect password. Please try again or contact support.';
            } else {
                //IP LOGIN DETAILS
                $device = $_SERVER['HTTP_USER_AGENT'];
                $ipAddress = $_SERVER['REMOTE_ADDR'];
                $nowDate = date('Y-m-d H:i:s');
                $user_id = $user['id'];
              
                $stmt = $conn->prepare("INSERT INTO audit_logs (user_id,device,ipAddress,datenow) VALUES(:user_id,:device,:ipAddress,:datenow)");
                $stmt->execute([
                    'user_id'=>$user_id,
                    'device'=>$device,
                    'ipAddress'=>$ipAddress,
                    'datenow'=>$nowDate
                ]);

                if (true) {
                    $full_name = $user['firstname']. " ". $user['lastname'];
                    $APP_NAME = WEB_TITLE;
                    $APP_URL = WEB_URL;
                    $user_email = $user['acct_email'];

                    $message = $sendMail->LoginMsg($full_name, $device, $ipAddress, $nowDate, $APP_NAME, $APP_URL, $BANK_PHONE);

                    // User Email
                    $subject = "[LOGIN ALERT] - " . $APP_NAME;
                    $email_message->send_mail($user_email, $message, $subject);
                    // Admin Email
                    $subject = "[USER LOGIN ALERT] - " . $APP_NAME;
                    $email_message->send_mail(WEB_EMAIL, $message, $subject);
                }
                        
                if (true) {
                    $_SESSION['login'] = $user['acct_no'];
                    header("Location:./pin.php");
                    exit;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sign in to your <?php echo htmlspecialchars(WEB_TITLE); ?> member account. Access your credit union services, manage your savings and checking accounts.">
    <meta name="robots" content="noindex, nofollow">
    <title>Member Sign-In — <?php echo WEB_TITLE; ?> Credit Union Portal</title>
    <link rel="icon" type="image/x-icon" href="<?php echo $siteFavicon ?? WEB_URL . '/assets/img/favicon.png'; ?>" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Dependencies for SweetAlert & Notifications -->
    <script src="/assets/js/libs/jquery-3.1.1.min.js"></script>
    <link rel="stylesheet" href="/plugins/sweetalerts/sweetalert2.min.css">
    <script src="/plugins/sweetalerts/sweetalert2.min.js"></script>

    <style>
        :root {
            --primary: #104042;
            --primary-dark: #082223;
            --primary-light: #165e61;
            --primary-subtle: #eaf1f1;
            --accent: #afff1a;
            --accent-glow: rgba(175, 255, 26, 0.35);
            --gold: #FFD200;
            --surface-bg: #f5f8f8;
            --surface-card: #ffffff;
            --text-main: #0c2b2d;
            --text-muted: #5e797a;
            --border-light: rgba(16, 64, 66, 0.12);
            --border-focus: #104042;
            --radius-xl: 24px;
            --radius-lg: 16px;
            --radius-md: 12px;
            --radius-sm: 8px;
            --shadow-card: 0 20px 45px -12px rgba(16, 64, 66, 0.12), 0 0 1px 1px rgba(16, 64, 66, 0.05);
            --shadow-glass: 0 8px 32px 0 rgba(0, 0, 0, 0.2);
            --transition: all 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        body {
            background-color: var(--surface-bg);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            background-image: 
                radial-gradient(at 0% 0%, rgba(16, 64, 66, 0.05) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(175, 255, 26, 0.08) 0px, transparent 50%);
            background-attachment: fixed;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 1140px;
            background: var(--surface-card);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-card);
            border: 1px solid var(--border-light);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            min-height: 680px;
            position: relative;
        }

        /* LEFT HERO BANNER */
        .auth-banner {
            background: linear-gradient(145deg, #071f20 0%, #104042 55%, #0d383a 100%);
            padding: 56px 48px;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        /* Ambient glowing background shapes */
        .auth-banner::before {
            content: '';
            position: absolute;
            top: -120px;
            right: -100px;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(175, 255, 26, 0.22) 0%, transparent 70%);
            filter: blur(40px);
            pointer-events: none;
        }

        .auth-banner::after {
            content: '';
            position: absolute;
            bottom: -100px;
            left: -80px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 210, 0, 0.15) 0%, transparent 70%);
            filter: blur(45px);
            pointer-events: none;
        }

        .banner-header {
            position: relative;
            z-index: 2;
        }

        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 16px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(175, 255, 26, 0.25);
            border-radius: 100px;
            backdrop-filter: blur(12px);
            margin-bottom: 32px;
        }

        .brand-pill .brand-icon {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--accent);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 800;
        }

        .brand-pill span {
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.3px;
            color: #ffffff;
        }

        .brand-title {
            font-size: 34px;
            font-weight: 800;
            line-height: 1.22;
            margin-bottom: 16px;
            letter-spacing: -0.5px;
        }

        .brand-title .accent-text {
            color: var(--accent);
            text-shadow: 0 0 25px rgba(175, 255, 26, 0.3);
        }

        .brand-desc {
            font-size: 15px;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.82);
            margin-bottom: 36px;
            max-width: 440px;
        }

        /* Glass Banking Card Simulation */
        .glass-banking-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.12) 0%, rgba(255, 255, 255, 0.04) 100%);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: var(--radius-lg);
            padding: 24px;
            backdrop-filter: blur(16px);
            box-shadow: var(--shadow-glass);
            margin-bottom: 32px;
            position: relative;
            z-index: 2;
        }

        .glass-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .glass-chip {
            width: 38px;
            height: 28px;
            background: linear-gradient(135deg, #FFD200 0%, #e6a800 100%);
            border-radius: 5px;
            position: relative;
            box-shadow: inset 0 0 3px rgba(0,0,0,0.3);
        }

        .glass-network {
            display: flex;
            align-items: center;
            gap: 8px;
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .glass-balance-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.65);
            margin-bottom: 4px;
        }

        .glass-balance-amt {
            font-size: 26px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .glass-balance-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 100px;
            background: rgba(175, 255, 26, 0.2);
            color: var(--accent);
            border: 1px solid rgba(175, 255, 26, 0.4);
        }

        .glass-card-footer {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.7);
        }

        .glass-card-footer strong {
            color: #ffffff;
            font-weight: 600;
        }

        /* Banner Features */
        .banner-security-badges {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            position: relative;
            z-index: 2;
        }

        .sec-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: var(--radius-md);
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
        }

        .sec-item i {
            color: var(--accent);
            font-size: 15px;
        }

        .banner-contact {
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.7);
            position: relative;
            z-index: 2;
        }

        .banner-contact a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* RIGHT LOGIN FORM */
        .auth-form-side {
            padding: 56px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
            position: relative;
        }

        .form-top {
            margin-bottom: 32px;
        }

        .status-indicator {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 12px;
            background: rgba(16, 64, 66, 0.05);
            border-radius: 100px;
            font-size: 12px;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 16px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
            animation: pulse-dot 2s infinite;
        }

        @keyframes pulse-dot {
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4); }
            70% { box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        .form-heading {
            font-size: 28px;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -0.5px;
            margin-bottom: 8px;
        }

        .form-subtext {
            font-size: 14.5px;
            color: var(--text-muted);
            line-height: 1.5;
        }

        .input-group-custom {
            margin-bottom: 22px;
        }

        .input-group-custom label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            color: var(--text-muted);
            font-size: 16px;
            transition: var(--transition);
            pointer-events: none;
        }

        .input-wrapper input {
            width: 100%;
            padding: 14px 16px 14px 44px;
            font-size: 15px;
            font-weight: 500;
            color: var(--text-main);
            background: #fafcfc;
            border: 1.5px solid rgba(16, 64, 66, 0.16);
            border-radius: var(--radius-md);
            transition: var(--transition);
            outline: none;
        }

        .input-wrapper input:focus {
            background: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(16, 64, 66, 0.08);
        }

        .input-wrapper input:focus + .input-icon,
        .input-wrapper:focus-within .input-icon {
            color: var(--primary);
        }

        .input-wrapper .password-toggle-btn {
            position: absolute;
            right: 14px;
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 8px;
            font-size: 16px;
            transition: var(--transition);
        }

        .input-wrapper .password-toggle-btn:hover {
            color: var(--primary);
        }

        .form-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 26px;
            font-size: 13.5px;
        }

        .remember-checkbox {
            display: flex;
            align-items: center;
            gap: 9px;
            cursor: pointer;
            user-select: none;
            color: var(--text-main);
            font-weight: 500;
        }

        .remember-checkbox input[type="checkbox"] {
            width: 17px;
            height: 17px;
            accent-color: var(--primary);
            cursor: pointer;
            border-radius: 4px;
        }

        .forgot-link {
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
        }

        .forgot-link:hover {
            color: var(--primary-light);
            text-decoration: underline;
        }

        /* PRIMARY LOGIN BUTTON */
        .btn-submit-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--primary) 0%, #165255 100%);
            color: #ffffff;
            border: none;
            border-radius: var(--radius-md);
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.2px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: var(--transition);
            box-shadow: 0 6px 18px rgba(16, 64, 66, 0.22);
            position: relative;
            overflow: hidden;
        }

        .btn-submit-login::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(175, 255, 26, 0.2), transparent);
            transition: 0.5s;
        }

        .btn-submit-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(16, 64, 66, 0.32);
            background: linear-gradient(135deg, #134d50 0%, var(--primary) 100%);
        }

        .btn-submit-login:hover::after {
            left: 120%;
        }

        .btn-submit-login:active {
            transform: translateY(0);
        }

        .btn-submit-login i {
            font-size: 14px;
            color: var(--accent);
            transition: var(--transition);
        }

        .btn-submit-login:hover i {
            transform: scale(1.15);
        }

        .signup-prompt {
            text-align: center;
            margin-top: 28px;
            padding-top: 24px;
            border-top: 1px solid var(--border-light);
            font-size: 14px;
            color: var(--text-muted);
        }

        .signup-prompt a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
            margin-left: 5px;
            transition: var(--transition);
        }

        .signup-prompt a:hover {
            color: var(--primary-light);
            text-decoration: underline;
        }

        .security-footer-badge {
            margin-top: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            font-size: 12px;
            color: #8da3a4;
        }

        .security-footer-badge span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* RESPONSIVE DESIGN */
        @media (max-width: 992px) {
            .auth-wrapper {
                grid-template-columns: 1fr;
                max-width: 520px;
                border-radius: var(--radius-lg);
            }

            .auth-banner {
                padding: 40px 32px;
            }

            .glass-banking-card {
                display: none;
            }

            .banner-security-badges {
                grid-template-columns: 1fr;
            }

            .auth-form-side {
                padding: 40px 32px;
            }
        }

        @media (max-width: 540px) {
            body {
                padding: 12px;
            }

            .auth-banner {
                padding: 32px 20px;
            }

            .brand-title {
                font-size: 26px;
            }

            .auth-form-side {
                padding: 32px 20px;
            }

            .form-heading {
                font-size: 24px;
            }

            .form-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
        }
        /* ── LOGIN ERROR BANNER ── */
        .login-error-banner {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            background: #fff2f2;
            border: 1.5px solid #f87171;
            border-left: 4px solid #dc2626;
            border-radius: var(--radius-md);
            padding: 14px 16px;
            margin-bottom: 20px;
            animation: errorShake 0.45s cubic-bezier(.36,.07,.19,.97) both;
        }

        @keyframes errorShake {
            10%, 90% { transform: translateX(-3px); }
            20%, 80% { transform: translateX(4px); }
            30%, 50%, 70% { transform: translateX(-5px); }
            40%, 60% { transform: translateX(5px); }
        }

        .login-error-banner .err-icon {
            flex-shrink: 0;
            width: 34px;
            height: 34px;
            background: #fee2e2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #dc2626;
            font-size: 14px;
        }

        .login-error-banner .err-body {
            flex: 1;
        }

        .login-error-banner .err-title {
            font-weight: 700;
            font-size: 13.5px;
            color: #991b1b;
            margin-bottom: 3px;
        }

        .login-error-banner .err-msg {
            font-size: 13px;
            color: #b91c1c;
            line-height: 1.45;
        }

        .login-error-banner .err-close {
            background: none;
            border: none;
            color: #b91c1c;
            cursor: pointer;
            font-size: 16px;
            padding: 0;
            opacity: 0.7;
            transition: opacity 0.2s;
            align-self: flex-start;
        }

        .login-error-banner .err-close:hover { opacity: 1; }

        /* Highlight inputs on error */
        .input-error input {
            border-color: #f87171 !important;
            background: #fff5f5 !important;
        }
    </style>
</head>
<body>

    <div class="auth-wrapper">
        <!-- LEFT BRAND BANNER -->
        <div class="auth-banner">
            <div class="banner-header">
                <div class="brand-pill">
                    <div class="brand-icon">
                        <i class="fas fa-shield-halved"></i>
                    </div>
                    <span><?php echo WEB_TITLE; ?> Security Core</span>
                </div>

                <h1 class="brand-title">
                    Digital Banking <br>
                    <span class="accent-text">Engineered for You.</span>
                </h1>
                <p class="brand-desc">
                    Experience seamless financial management, real-time transfers, and institutional-grade protection with your online portal.
                </p>

                <!-- Simulated Glass Banking Card -->
                <div class="glass-banking-card">
                    <div class="glass-card-top">
                        <div class="glass-chip"></div>
                        <div class="glass-network">
                            <i class="fas fa-wifi"></i>
                            <span><?php echo strtoupper(substr(WEB_TITLE, 0, 8)); ?></span>
                        </div>
                    </div>
                    <div class="glass-balance-label">Total Liquid Assets</div>
                    <div class="glass-balance-amt">
                        $••••••••••
                        <span class="glass-balance-badge"><i class="fas fa-lock"></i> Protected</span>
                    </div>
                    <div class="glass-card-footer">
                        <span>Status: <strong>Active Online</strong></span>
                        <span>Tier: <strong>Premier Client</strong></span>
                    </div>
                </div>

                <!-- Security Highlights Grid -->
                <div class="banner-security-badges">
                    <div class="sec-item">
                        <i class="fas fa-fingerprint"></i>
                        <span>Biometric & 2FA Layer</span>
                    </div>
                    <div class="sec-item">
                        <i class="fas fa-lock"></i>
                        <span>256-Bit TLS Encryption</span>
                    </div>
                    <div class="sec-item">
                        <i class="fas fa-bolt"></i>
                        <span>Instant Domestic Wires</span>
                    </div>
                    <div class="sec-item">
                        <i class="fas fa-headset"></i>
                        <span>24/7 Dedicated Support</span>
                    </div>
                </div>
            </div>

            <!-- Helpline / Contact -->
            <div class="banner-contact">
                <span>Need immediate assistance?</span>
                <?php if(!empty($BANK_PHONE)): ?>
                    <a href="tel:<?php echo $BANK_PHONE; ?>">
                        <i class="fas fa-phone-volume"></i> <?php echo $BANK_PHONE; ?>
                    </a>
                <?php else: ?>
                    <a href="contact.php">
                        <i class="fas fa-envelope"></i> Contact Support
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- RIGHT LOGIN FORM -->
        <div class="auth-form-side">
            <div class="form-top">
                <div class="status-indicator">
                    <span class="status-dot"></span>
                    <span>Secure Gateway Active</span>
                </div>
                <h2 class="form-heading">Member Sign-In</h2>
                <p class="form-subtext">Access your credit union portal using your registered email address and password.</p>
            </div>

            <?php if (!empty($loginError)): ?>
            <div class="login-error-banner" id="loginErrorBanner" role="alert">
                <div class="err-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="err-body">
                    <div class="err-title">Authentication Failed</div>
                    <div class="err-msg"><?php echo htmlspecialchars($loginError); ?></div>
                </div>
                <button type="button" class="err-close" onclick="this.closest('.login-error-banner').remove()" aria-label="Dismiss">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <?php endif; ?>

            <form method="POST" id="loginForm" autocomplete="on" novalidate>
                <div class="input-group-custom <?php echo (!empty($loginError) && empty($_POST['login_email'])) ? 'input-error' : ''; ?>">
                    <label for="login_email">Email Address</label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope input-icon"></i>
                        <input 
                            type="email" 
                            id="login_email" 
                            name="login_email" 
                            placeholder="Enter your registered email" 
                            value="<?php echo isset($_POST['login_email']) ? htmlspecialchars($_POST['login_email']) : ''; ?>"
                            required 
                            autofocus
                            autocomplete="email"
                        >
                    </div>
                </div>

                <div class="input-group-custom">
                    <label for="acct_password">Secret Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input 
                            type="password" 
                            id="acct_password" 
                            name="acct_password" 
                            placeholder="Enter your password" 
                            required
                        >
                        <button type="button" class="password-toggle-btn" id="togglePasswordBtn" aria-label="Toggle password visibility">
                            <i class="far fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="form-meta">
                    <label class="remember-checkbox">
                        <input type="checkbox" id="rememberMe">
                        <span>Remember this device</span>
                    </label>
                    <a href="javascript:void(0);" onclick="swal({type:'info', title:'Account Recovery', text:'Please contact your relationship manager or reach out through our contact desk for instant credential recovery.', padding:'2em'});" class="forgot-link">Forgot password?</a>
                </div>

                <button type="submit" name="login" class="btn-submit-login" id="loginSubmitBtn">
                    <span>Sign In Securely</span>
                    <i class="fas fa-arrow-right"></i>
                </button>

                <div class="signup-prompt">
                    Don't have an online banking account yet?
                    <a href="signup/verify-registration.php">Open an Account</a>
                </div>

                <div class="security-footer-badge">
                    <span><i class="fas fa-certificate text-success"></i> ISO 27001 Certified</span>
                    <span>•</span>
                    <span><i class="fas fa-shield-alt"></i> FDIC Insured</span>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Password Visibility Toggle
        const toggleBtn = document.getElementById('togglePasswordBtn');
        const passwordInput = document.getElementById('acct_password');
        const toggleIcon = document.getElementById('toggleIcon');

        if (toggleBtn && passwordInput && toggleIcon) {
            toggleBtn.addEventListener('click', function() {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                
                if (isPassword) {
                    toggleIcon.classList.remove('fa-eye');
                    toggleIcon.classList.add('fa-eye-slash');
                } else {
                    toggleIcon.classList.remove('fa-eye-slash');
                    toggleIcon.classList.add('fa-eye');
                }
            });
        }

        // Add subtle loading state on submit
        const loginForm = document.getElementById('loginForm');
        const loginBtn = document.getElementById('loginSubmitBtn');
        if (loginForm && loginBtn) {
            loginForm.addEventListener('submit', function() {
                loginBtn.innerHTML = '<span>Verifying Credentials...</span> <i class="fas fa-circle-notch fa-spin"></i>';
                loginBtn.style.opacity = '0.9';
                loginBtn.style.pointerEvents = 'none';
            });
        }
    </script>

    <!-- Support & Translator Widgets -->
    <?php support_plugin(); ?>
    <?php if(function_exists('translator_script')) translator_script(); ?>
</body>
</html>
<?php
include_once("layout/footer.php");
?>
