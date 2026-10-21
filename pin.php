<?php
ob_start();
session_start();
require_once("./include/config.php");
require_once("./include/userClass.php");
require_once("./include/userFunction.php");
require_once("./session.php");

$conn = dbConnect();

$pageName = "PIN Verification";
$siteName = defined('WEB_TITLE') ? WEB_TITLE : "Finca Unity Bank Plc";
$sitePhone = isset($sitePhone) ? $sitePhone : "+1 (800) 492-3820";
$siteLogo = "assets/img/logo.png";
$siteFavicon = "assets/img/favicon.png";

// Auth guard
if (empty($_SESSION['login'])) {
    header("Location: ./member-portal.php");
    exit;
}
if (!empty($_SESSION['acct_no'])) {
    header("Location: ./user/dashboard.php");
    exit;
}

$viesConn = "SELECT * FROM users WHERE acct_no = :acct_no";
$stmt = $conn->prepare($viesConn);
$stmt->execute([':acct_no' => $_SESSION['login']]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    header("Location: ./member-portal.php");
    exit;
}

$user_id = $row['id'];
$fullName = trim(($row['firstname'] ?? '') . " " . ($row['lastname'] ?? ''));
$acct_no = $row['acct_no'];
$errorMessage = "";

if (isset($_POST['pin_submit'])) {
    $pinVerified = isset($_POST['pin']) ? trim($_POST['pin']) : '';
    $old_otp = $row['acct_pin'] ?? '';

    if (empty($pinVerified)) {
        $errorMessage = "Please enter your 4-digit security PIN.";
    } elseif ($pinVerified !== $old_otp) {
        $errorMessage = "Invalid PIN code. Please verify and try again.";
        if (function_exists('notify_alert')) {
            notify_alert('Invalid PIN Code', 'danger', '3000', 'Close');
        }
    } else {
        $_SESSION['acct_no'] = $acct_no;
        setcookie("firstVisit", $acct_no, time() + 3600, "/");
        header("Location: ./user/dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>PIN Verification - <?= htmlspecialchars($siteName) ?></title>
    
    <link rel="icon" type="image/png" href="<?= $siteFavicon ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --c-primary: #C3F63C;
            --c-primary-hover: #b4ea2b;
            --c-bg-dark: #02170c;
            --c-bg-card: #072615;
            --c-bg-surface: #0a331c;
            --c-border: rgba(195, 246, 60, 0.18);
            --c-border-subtle: rgba(255, 255, 255, 0.1);
            --c-text-main: #FFFFFF;
            --c-text-muted: #ABC6B7;
            --c-text-dim: #769685;
            --c-danger: #EF4444;
            --font-main: 'Outfit', 'Plus Jakarta Sans', system-ui, sans-serif;
            --radius-md: 14px;
            --radius-lg: 22px;
            --radius-pill: 9999px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-main);
            background: radial-gradient(circle at 50% 20%, #09381f 0%, #02170c 70%, #010f07 100%);
            min-height: 100vh;
            color: var(--c-text-main);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            position: relative;
            overflow-x: hidden;
        }

        /* Ambient Glow Circles */
        .ambient-glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(120px);
            pointer-events: none;
            z-index: 0;
            opacity: 0.25;
        }

        /* Main Container Card */
        .pin-wrapper {
            width: 100%;
            max-width: 440px;
            position: relative;
            z-index: 2;
        }

        .pin-brand-header {
            text-align: center;
            margin-bottom: 24px;
        }

        .pin-logo {
            max-height: 48px;
            width: auto;
            margin: 0 auto 12px auto;
            display: block;
            object-fit: contain;
        }

        .pin-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            background: rgba(195, 246, 60, 0.12);
            color: var(--c-primary);
            border: 1px solid rgba(195, 246, 60, 0.25);
            border-radius: var(--radius-pill);
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .pin-card {
            background: rgba(7, 38, 21, 0.85);
            backdrop-filter: blur(20px);
            border: 1px solid var(--c-border);
            border-radius: var(--radius-lg);
            padding: 36px 30px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6);
            position: relative;
        }

        .pin-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 20px;
            right: 20px;
            height: 3px;
            background: linear-gradient(90deg, transparent 0%, var(--c-primary) 50%, transparent 100%);
            border-radius: 3px;
        }

        /* User Profile Pill */
        .user-pill {
            display: flex;
            align-items: center;
            gap: 14px;
            background: rgba(2, 23, 12, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: var(--radius-md);
            padding: 12px 16px;
            margin-bottom: 24px;
        }

        .user-avatar-wrap {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 2px solid var(--c-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            background: #002C14;
            color: var(--c-primary);
            font-weight: 700;
            font-size: 1.15rem;
            overflow: hidden;
            flex-shrink: 0;
        }

        .user-avatar-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .user-meta-name {
            font-size: 1.05rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
        }

        .user-meta-acct {
            font-size: 0.82rem;
            color: var(--c-text-muted);
            margin-top: 2px;
            font-family: monospace;
        }

        .pin-title-block {
            text-align: center;
            margin-bottom: 22px;
        }

        .pin-title-block h2 {
            font-size: 1.4rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 6px;
        }

        .pin-title-block p {
            color: var(--c-text-muted);
            font-size: 0.88rem;
        }

        /* Error Alert Box */
        .pin-alert-error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.4);
            border-radius: var(--radius-md);
            padding: 12px 16px;
            color: #FCA5A5;
            font-size: 0.88rem;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            animation: shake 0.3s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-5px); }
            40%, 80% { transform: translateX(5px); }
        }

        /* PIN Digit Display Boxes */
        .pin-boxes-row {
            display: flex;
            justify-content: center;
            gap: 14px;
            margin-bottom: 20px;
            cursor: pointer;
        }

        .pin-box {
            width: 58px;
            height: 64px;
            background: rgba(2, 23, 12, 0.8);
            border: 2px solid var(--c-border-subtle);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--c-primary);
            transition: all 0.2s ease;
            user-select: none;
        }

        .pin-box.active {
            border-color: var(--c-primary);
            box-shadow: 0 0 16px rgba(195, 246, 60, 0.3);
            background: rgba(4, 34, 18, 0.9);
        }

        .pin-box.filled {
            border-color: rgba(195, 246, 60, 0.5);
            color: var(--c-primary);
        }

        /* Hidden but accessible form input */
        .pin-real-input {
            position: absolute;
            opacity: 0;
            width: 1px;
            height: 1px;
            pointer-events: none;
        }

        /* Keypad Grid */
        .pin-keypad {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 24px;
        }

        .key-btn {
            background: rgba(2, 23, 12, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: var(--radius-md);
            height: 56px;
            color: #fff;
            font-size: 1.4rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s ease;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }

        .key-btn:hover {
            background: rgba(195, 246, 60, 0.15);
            border-color: var(--c-primary);
            color: var(--c-primary);
            transform: translateY(-2px);
        }

        .key-btn:active {
            transform: scale(0.96);
            background: var(--c-primary);
            color: #002C14;
        }

        .key-btn.action-btn {
            font-size: 1.1rem;
            color: var(--c-text-muted);
            background: rgba(0, 0, 0, 0.2);
        }

        .key-btn.action-btn:hover {
            color: var(--c-danger);
            border-color: var(--c-danger);
            background: rgba(239, 68, 68, 0.1);
        }

        /* Submit Action Button */
        .pin-btn-submit {
            width: 100%;
            padding: 16px;
            background: var(--c-primary);
            color: #002C14;
            border: none;
            border-radius: var(--radius-pill);
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 6px 20px rgba(195, 246, 60, 0.35);
            transition: all 0.25s ease;
        }

        .pin-btn-submit:hover:not(:disabled) {
            background: var(--c-primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(195, 246, 60, 0.45);
        }

        .pin-btn-submit:disabled {
            opacity: 0.45;
            cursor: not-allowed;
            box-shadow: none;
            transform: none;
        }

        .pin-footer-links {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 22px;
            font-size: 0.85rem;
        }

        .pin-footer-links a {
            color: var(--c-text-muted);
            text-decoration: none;
            transition: color 0.2s;
        }

        .pin-footer-links a:hover {
            color: var(--c-primary);
        }

        /* Responsive Tweaks */
        @media (max-width: 480px) {
            .pin-card {
                padding: 26px 20px;
            }
            .pin-box {
                width: 52px;
                height: 58px;
                font-size: 1.6rem;
            }
            .key-btn {
                height: 52px;
                font-size: 1.3rem;
            }
            .pin-boxes-row {
                gap: 10px;
            }
        }
    </style>
</head>
<body>

    <!-- Ambient Background Glows -->
    <div class="ambient-glow" style="width: 450px; height: 450px; background: rgba(195, 246, 60, 0.2); top: 10%; left: 15%;"></div>
    <div class="ambient-glow" style="width: 500px; height: 500px; background: rgba(9, 69, 36, 0.5); bottom: 10%; right: 15%;"></div>

    <div class="pin-wrapper">
        <!-- Logo Header -->
        <div class="pin-brand-header">
            <a href="index.php">
                <img src="<?= $siteLogo ?>" alt="<?= htmlspecialchars($siteName) ?>" class="pin-logo" onerror="this.style.display='none'; document.getElementById('fallbackLogoText').style.display='block';">
                <div id="fallbackLogoText" style="display:none; font-size:1.4rem; font-weight:800; color:#fff;">
                    <span style="color:var(--c-primary);">FINCA</span> UNITY BANK
                </div>
            </a>
            <div class="pin-badge">
                <i class="fa-solid fa-shield-halved"></i> 256-Bit Authenticated Access
            </div>
        </div>

        <!-- Main PIN Verification Card -->
        <div class="pin-card">
            <!-- User Profile Pill -->
            <div class="user-pill">
                <div class="user-avatar-wrap">
                    <?php if (!empty($row['image']) && $row['image'] !== 'null'): ?>
                        <img src="assets/profile/<?= htmlspecialchars($row['image']) ?>" alt="User Avatar">
                    <?php else: ?>
                        <?= strtoupper(substr($row['firstname'] ?? 'U', 0, 1) . substr($row['lastname'] ?? 'B', 0, 1)) ?>
                    <?php endif; ?>
                </div>
                <div>
                    <div class="user-meta-name"><?= htmlspecialchars($fullName) ?></div>
                    <div class="user-meta-acct">Account: <?= substr($acct_no, 0, 4) . '****' . substr($acct_no, -4) ?></div>
                </div>
            </div>

            <!-- Title -->
            <div class="pin-title-block">
                <h2>Security Authorization</h2>
                <p>Enter your 4-digit banking PIN to access your portal</p>
            </div>

            <?php if (!empty($errorMessage)): ?>
                <div class="pin-alert-error" id="pinErrorMessage">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span><?= htmlspecialchars($errorMessage) ?></span>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form action="pin.php" method="POST" id="pinAuthForm" autocomplete="off">
                <!-- 4 Interactive Digit Boxes -->
                <div class="pin-boxes-row" id="pinBoxesContainer" title="Click to enter PIN">
                    <div class="pin-box active" data-index="0" id="box0">&bull;</div>
                    <div class="pin-box" data-index="1" id="box1">&bull;</div>
                    <div class="pin-box" data-index="2" id="box2">&bull;</div>
                    <div class="pin-box" data-index="3" id="box3">&bull;</div>
                </div>

                <!-- Hidden Real Input synced with keypad & keyboard -->
                <input type="password" name="pin" id="pinRealInput" class="pin-real-input" maxlength="4" pattern="[0-9]{4}" inputmode="numeric" autofocus required>

                <!-- On-Screen Touch / Click Keypad -->
                <div class="pin-keypad" id="pinKeypad">
                    <button type="button" class="key-btn" data-val="1">1</button>
                    <button type="button" class="key-btn" data-val="2">2</button>
                    <button type="button" class="key-btn" data-val="3">3</button>
                    <button type="button" class="key-btn" data-val="4">4</button>
                    <button type="button" class="key-btn" data-val="5">5</button>
                    <button type="button" class="key-btn" data-val="6">6</button>
                    <button type="button" class="key-btn" data-val="7">7</button>
                    <button type="button" class="key-btn" data-val="8">8</button>
                    <button type="button" class="key-btn" data-val="9">9</button>
                    <button type="button" class="key-btn action-btn" id="keyClear" title="Clear All">
                        <i class="fa-solid fa-rotate-left"></i>
                    </button>
                    <button type="button" class="key-btn" data-val="0">0</button>
                    <button type="button" class="key-btn action-btn" id="keyBackspace" title="Backspace">
                        <i class="fa-solid fa-delete-left"></i>
                    </button>
                </div>

                <!-- Submit CTA -->
                <button type="submit" name="pin_submit" id="pinSubmitBtn" class="pin-btn-submit" disabled>
                    <i class="fa-solid fa-lock-open"></i>
                    <span>Verify & Unlock Portal</span>
                </button>

                <div class="pin-footer-links">
                    <a href="member-portal.php">
                        <i class="fa-solid fa-arrow-left"></i> Switch Account
                    </a>
                    <a href="tel:<?= preg_replace('/[^0-9+]/', '', $sitePhone) ?>">
                        <i class="fa-solid fa-headset"></i> Need Help?
                    </a>
                </div>
            </form>
        </div>

        <div style="text-align: center; margin-top: 20px; font-size: 0.8rem; color: var(--c-text-dim);">
            &copy; <?= date('Y') ?> <?= htmlspecialchars($siteName) ?>. Protected by Multi-Factor Security.
        </div>
    </div>

    <!-- Interactive Script -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const realInput = document.getElementById('pinRealInput');
        const boxes = [
            document.getElementById('box0'),
            document.getElementById('box1'),
            document.getElementById('box2'),
            document.getElementById('box3')
        ];
        const submitBtn = document.getElementById('pinSubmitBtn');
        const keypad = document.getElementById('pinKeypad');
        const boxesContainer = document.getElementById('pinBoxesContainer');

        let pinValue = '';

        function renderBoxes() {
            boxes.forEach((box, i) => {
                if (i < pinValue.length) {
                    box.textContent = pinValue[i]; // or '•'
                    box.classList.add('filled');
                } else {
                    box.textContent = '•';
                    box.classList.remove('filled');
                }

                if (i === pinValue.length) {
                    box.classList.add('active');
                } else {
                    box.classList.remove('active');
                }
            });

            realInput.value = pinValue;
            submitBtn.disabled = (pinValue.length !== 4);
        }

        // Keypad button handling
        keypad.addEventListener('click', function (e) {
            const btn = e.target.closest('.key-btn');
            if (!btn) return;

            const val = btn.getAttribute('data-val');
            if (val !== null) {
                if (pinValue.length < 4) {
                    pinValue += val;
                    renderBoxes();
                    if (pinValue.length === 4) {
                        // Optional auto-submit when 4 digits reached
                        setTimeout(() => submitBtn.focus(), 50);
                    }
                }
            } else if (btn.id === 'keyBackspace') {
                if (pinValue.length > 0) {
                    pinValue = pinValue.slice(0, -1);
                    renderBoxes();
                }
            } else if (btn.id === 'keyClear') {
                pinValue = '';
                renderBoxes();
            }
        });

        // Click on boxes focuses and enables keyboard typing
        boxesContainer.addEventListener('click', function () {
            realInput.focus();
        });

        // Direct Physical / Mobile Keyboard listener
        document.addEventListener('keydown', function (e) {
            if (e.key >= '0' && e.key <= '9') {
                if (pinValue.length < 4) {
                    pinValue += e.key;
                    renderBoxes();
                }
            } else if (e.key === 'Backspace') {
                if (pinValue.length > 0) {
                    pinValue = pinValue.slice(0, -1);
                    renderBoxes();
                }
            } else if (e.key === 'Enter') {
                if (pinValue.length === 4) {
                    document.getElementById('pinAuthForm').submit();
                }
            }
        });

        renderBoxes();
    });
    </script>
</body>
</html>


