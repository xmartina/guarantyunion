<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
if (!defined('INCLUDE_PATH')) {
    define('INCLUDE_PATH', dirname(__DIR__) . '/include/');
}
require_once('../include/config.php');
require_once('../include/smtp.php');
require_once('../include/userClass.php');

// Initialize database connection BEFORE header
$conn = dbConnect();

$pageName  = "Registration";
require_once './layout/header.php';

// Countries available at signup (admin-managed via Admin > Settings > Signup Countries).
// Falls back to the original hardcoded list if the countries table does not exist yet.
$signup_countries = [
    'United States of America', 'United Kingdom', 'Canada', 'Australia',
    'Germany', 'France', 'Switzerland', 'Singapore', 'United Arab Emirates',
    'Japan', 'Brazil', 'South Africa', 'Other',
];
try {
    $signup_countries_stmt = $conn->query("SELECT country_name FROM countries WHERE status = 'active' ORDER BY country_name = 'United States of America' DESC, country_name");
    $db_signup_countries = $signup_countries_stmt->fetchAll(PDO::FETCH_COLUMN);
    if (!empty($db_signup_countries)) {
        $signup_countries = $db_signup_countries;
    }
} catch (Exception $e) {
    // countries table not created yet (run safe_update_banks_countries.sql) — fallback list used
}

// Initialize email classes
$email_message = new message();
$sendMail = new emailMessage();

if(isset($_POST['regSubmit'])){
    // ── Google reCAPTCHA v2 server-side verification ──────────────────────────
    $captchaOk = false;
    if (defined('RECAPTCHA_SECRET_KEY') && RECAPTCHA_SECRET_KEY !== 'YOUR_RECAPTCHA_SECRET_KEY_HERE') {
        $recaptchaResponse = isset($_POST['g-recaptcha-response']) ? $_POST['g-recaptcha-response'] : '';
        if (!empty($recaptchaResponse)) {
            $verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';
            $verifyData = http_build_query([
                'secret'   => RECAPTCHA_SECRET_KEY,
                'response' => $recaptchaResponse,
                'remoteip' => $_SERVER['REMOTE_ADDR']
            ]);
            $context = stream_context_create(['http' => [
                'method'  => 'POST',
                'header'  => 'Content-Type: application/x-www-form-urlencoded',
                'content' => $verifyData
            ]]);
            $result = @file_get_contents($verifyUrl, false, $context);
            if ($result !== false) {
                $resultJson = json_decode($result, true);
                $captchaOk = isset($resultJson['success']) && $resultJson['success'] === true;
            }
        }
        if (!$captchaOk) {
            notify_alert('reCAPTCHA verification failed. Please confirm you are not a robot.', 'danger', '4000', 'close');
        }
    } else {
        // reCAPTCHA key not yet configured — skip verification (dev/test mode)
        $captchaOk = true;
    }

    if ($captchaOk) {
    // Initialize variables
    $acct_no = "9909" . substr(number_format(time() * rand(), 0, '', ''), 0, 6);
    $acct_type = isset($_POST['acct_type']) ? $_POST['acct_type'] : null;
    $acct_currency = isset($_POST['acct_currency']) ? $_POST['acct_currency'] : null;
    $firstname = isset($_POST['firstname']) ? $_POST['firstname'] : null;
    $lastname = isset($_POST['lastname']) ? $_POST['lastname'] : null;
    $acct_occupation = isset($_POST['occupation']) ? $_POST['occupation'] : null;
    $acct_status = "hold"; // Default value
    $country = isset($_POST['country']) ? $_POST['country'] : null;
    $acct_gender = isset($_POST['radio-name']) ? $_POST['radio-name'] : 'male';
    $address = isset($_POST['address']) ? $_POST['address'] : null;
    $suite = isset($_POST['suite']) ? $_POST['suite'] : null;
    $city = isset($_POST['city']) ? $_POST['city'] : null;
    $state = isset($_POST['state']) ? $_POST['state'] : null;
    $zipcode = isset($_POST['zipcode']) ? $_POST['zipcode'] : null;
    $acct_address = "$address $suite $city $state $zipcode";
    $acct_email = isset($_POST['acct_email']) ? $_POST['acct_email'] : null;
    $acct_phone = isset($_POST['phoneNumber']) ? $_POST['phoneNumber'] : null;
    $acct_username = isset($_POST['username']) ? $_POST['username'] : null;
    $acct_password = isset($_POST['acct_password']) ? $_POST['acct_password'] : null;
    $confirmPassword = isset($_POST['confirmPassword']) ? $_POST['confirmPassword'] : null;
    $acct_pin = 1234;

    // Handle profile photo upload
    $profileImage = 'null';
    if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $uploadDir = '../assets/profile/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $fileName = $_FILES['profile_pic']['name'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        if(in_array($fileExt, $allowedTypes)) {
            $newFileName = preg_replace('/[^a-zA-Z0-9]/', '', $acct_username) . time() . '.' . $fileExt;
            $uploadPath = $uploadDir . $newFileName;
            
            if(move_uploaded_file($_FILES['profile_pic']['tmp_name'], $uploadPath)) {
                $profileImage = $newFileName;
            }
        }
    }

    // Validation
    if(empty($firstname) || empty($lastname) || empty($acct_email) || empty($acct_password)){
        notify_alert('Please fill in all required fields','danger','3000','close');
    } elseif($acct_password !== $confirmPassword){
        notify_alert('Passwords do not match','danger','3000','close');
    } else {
        // Query duplicate email or username
        $usersVerified = "SELECT * FROM users WHERE acct_email=:acct_email or acct_username=:acct_username";
        $stmt = $conn->prepare($usersVerified);
        $stmt->execute([
            'acct_email' => $acct_email,
            'acct_username' => $acct_username
        ]);

        if ($stmt->rowCount() > 0) {
            notify_alert('Email or Username already exists. Please choose another or login.', 'danger', '3500', 'close');
        } else {
            // INSERT INTO DATABASE
            $registered = "INSERT INTO users (acct_username, firstname, lastname, acct_email, acct_password, acct_no, acct_type, acct_gender, acct_currency, acct_status, acct_phone, acct_occupation, country, state, acct_address, acct_dob, acct_pin, ssn, frontID, backID, image) VALUES(:acct_username, :firstname, :lastname, :acct_email, :acct_password, :acct_no, :acct_type, :acct_gender, :acct_currency, :acct_status, :acct_phone, :acct_occupation, :country, :state, :acct_address, :acct_dob, :acct_pin, :ssn, :frontID, :backID, :image)";
            $reg = $conn->prepare($registered);
            $reg->execute([
                'acct_username' => $acct_username,
                'firstname' => $firstname,
                'lastname' => $lastname,
                'acct_email' => $acct_email,
                'acct_password' => password_hash($acct_password, PASSWORD_BCRYPT),
                'acct_no' => $acct_no,
                'acct_type' => $acct_type,
                'acct_gender' => $acct_gender,
                'acct_currency' => $acct_currency,
                'acct_status' => $acct_status,
                'acct_phone' => $acct_phone,
                'acct_occupation' => $acct_occupation,
                'country' => $country,
                'state' => $state,
                'acct_address' => $acct_address,
                'acct_dob' => 0,
                'acct_pin' => $acct_pin,
                'ssn' => 0,
                'frontID' => 'null',
                'backID' => 'null',
                'image' => $profileImage
            ]);

            if ($reg->rowCount() > 0) {
                $parts = explode('.', WEB_URL);
                if (count($parts) === 3) {
                    $mainDomain = $parts[1] . '.' . $parts[2];
                } else {
                    $mainDomain = WEB_URL;
                }
                $contactUrl = 'https://' . $mainDomain . '/contact.php';
                $fullName = "$firstname $lastname";
                $APP_NAME = isset($pageTitle) ? $pageTitle : WEB_TITLE;
                $APP_URL = WEB_URL;
                $message = $sendMail->regMsgUser($fullName, $acct_no, $acct_status, $acct_email, $acct_phone, $acct_type, $acct_pin, $APP_NAME, $APP_URL, $contactUrl);

                // User Email
                $subject = "Welcome to $APP_NAME - Account Created";
                try {
                    $email_message->send_mail($acct_email, $message, $subject);
                } catch (Exception $e) {
                    error_log("Failed to send user email: " . $e->getMessage());
                }

                // Admin Email
                $subject = "[NEW REGISTRATION ALERT] - $APP_NAME";
                try {
                    $email_message->send_mail(WEB_EMAIL, $message, $subject);
                } catch (Exception $e) {
                    error_log("Failed to send admin email: " . $e->getMessage());
                }

                // Redirect to dedicated success page
                    header("Location: ./account-created.php");
                    exit;
            } else {
                toast_alert('error', 'Sorry, an error occurred while processing your registration. Please try again.');
            }
        }
    } // end validation
    } // end captchaOk
} // end regSubmit
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<?php if (defined('RECAPTCHA_SITE_KEY') && RECAPTCHA_SITE_KEY !== 'YOUR_RECAPTCHA_SITE_KEY_HERE'): ?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<?php endif; ?>

<style>
    :root {
        --reg-primary: #104042;
        --reg-primary-dark: #071f20;
        --reg-primary-light: #165e61;
        --reg-accent: #afff1a;
        --reg-accent-glow: rgba(175, 255, 26, 0.35);
        --reg-gold: #FFD200;
        --reg-bg: #f5f8f8;
        --reg-card: #ffffff;
        --reg-text: #0c2b2d;
        --reg-muted: #5e797a;
        --reg-border: rgba(16, 64, 66, 0.12);
        --reg-radius-xl: 24px;
        --reg-radius-lg: 16px;
        --reg-radius-md: 12px;
        --reg-shadow: 0 20px 45px -12px rgba(16, 64, 66, 0.12);
        --reg-transition: all 0.28s cubic-bezier(0.4, 0, 0.2, 1);
    }

    body {
        background-color: var(--reg-bg) !important;
        font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
        color: var(--reg-text);
        min-height: 100vh;
        margin: 0;
        padding: 30px 16px !important;
        display: flex;
        align-items: center;
        justify-content: center;
        background-image: 
            radial-gradient(at 0% 0%, rgba(16, 64, 66, 0.05) 0px, transparent 50%),
            radial-gradient(at 100% 100%, rgba(175, 255, 26, 0.07) 0px, transparent 50%) !important;
    }

    .signup-master-wrapper {
        width: 100%;
        max-width: 1260px;
        background: var(--reg-card);
        border-radius: var(--reg-radius-xl);
        box-shadow: var(--reg-shadow);
        border: 1px solid var(--reg-border);
        overflow: hidden;
        display: grid;
        grid-template-columns: 420px 1fr;
        min-height: 780px;
        position: relative;
        margin: auto;
    }

    /* LEFT HERO BANNER */
    .signup-sidebar-banner {
        background: linear-gradient(150deg, #071f20 0%, #104042 60%, #0d383a 100%);
        padding: 48px 40px;
        color: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }

    .signup-sidebar-banner::before {
        content: '';
        position: absolute;
        top: -120px;
        right: -100px;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(175, 255, 26, 0.22) 0%, transparent 70%);
        filter: blur(40px);
        pointer-events: none;
    }

    .signup-sidebar-banner::after {
        content: '';
        position: absolute;
        bottom: -80px;
        left: -80px;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 210, 0, 0.15) 0%, transparent 70%);
        filter: blur(45px);
        pointer-events: none;
    }

    .banner-top-content {
        position: relative;
        z-index: 2;
    }

    .brand-tag {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 8px 16px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(175, 255, 26, 0.25);
        border-radius: 100px;
        backdrop-filter: blur(12px);
        margin-bottom: 28px;
    }

    .brand-tag i {
        color: var(--reg-accent);
        font-size: 14px;
    }

    .brand-tag span {
        font-size: 13px;
        font-weight: 600;
        color: #ffffff;
    }

    .banner-main-title {
        font-size: 32px;
        font-weight: 800;
        line-height: 1.25;
        margin-bottom: 14px;
        letter-spacing: -0.5px;
    }

    .banner-main-title .highlight {
        color: var(--reg-accent);
        text-shadow: 0 0 20px rgba(175, 255, 26, 0.3);
    }

    .banner-subtext {
        font-size: 14.5px;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.82);
        margin-bottom: 36px;
    }

    /* STEP PROGRESS INDICATORS */
    .journey-timeline {
        display: flex;
        flex-direction: column;
        gap: 24px;
        position: relative;
        margin-bottom: 40px;
    }

    .journey-timeline::before {
        content: '';
        position: absolute;
        top: 22px;
        left: 21px;
        bottom: 22px;
        width: 2px;
        background: rgba(255, 255, 255, 0.15);
        z-index: 1;
    }

    .timeline-step {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        position: relative;
        z-index: 2;
        cursor: pointer;
    }

    .step-badge {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
        border: 2px solid rgba(255, 255, 255, 0.2);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 15px;
        transition: var(--reg-transition);
        flex-shrink: 0;
    }

    .timeline-step.active .step-badge {
        background: var(--reg-accent);
        border-color: var(--reg-accent);
        color: var(--reg-primary);
        box-shadow: 0 0 16px rgba(175, 255, 26, 0.5);
        transform: scale(1.05);
    }

    .timeline-step.completed .step-badge {
        background: #10b981;
        border-color: #10b981;
        color: #ffffff;
    }

    .step-info {
        padding-top: 3px;
    }

    .step-info .step-label {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: rgba(255, 255, 255, 0.55);
        margin-bottom: 2px;
    }

    .timeline-step.active .step-info .step-label {
        color: var(--reg-accent);
    }

    .step-info .step-name {
        font-size: 15px;
        font-weight: 700;
        color: #ffffff;
    }

    /* Trust highlights */
    .trust-bullets {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .trust-bullets li {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 13.5px;
        color: rgba(255, 255, 255, 0.85);
        font-weight: 500;
    }

    .trust-bullets li i {
        color: var(--reg-accent);
        font-size: 14px;
        width: 18px;
        text-align: center;
    }

    .banner-bottom-support {
        margin-top: 32px;
        padding-top: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 13px;
        color: rgba(255, 255, 255, 0.7);
        position: relative;
        z-index: 2;
    }

    .banner-bottom-support a {
        color: var(--reg-accent);
        text-decoration: none;
        font-weight: 600;
    }

    /* RIGHT WIZARD FORM CONTAINER */
    .signup-form-wrapper {
        padding: 48px 56px;
        background: #ffffff;
        overflow-y: auto;
        max-height: 850px;
    }

    .form-header-bar {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 32px;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--reg-border);
    }

    .form-header-bar h2 {
        font-size: 26px;
        font-weight: 800;
        color: var(--reg-primary);
        letter-spacing: -0.5px;
        margin-bottom: 6px;
    }

    .form-header-bar p {
        font-size: 14.5px;
        color: var(--reg-muted);
        margin: 0;
    }

    .login-shortcut {
        text-align: right;
        font-size: 13.5px;
        color: var(--reg-muted);
    }

    .login-shortcut a {
        color: var(--reg-primary);
        font-weight: 700;
        text-decoration: none;
    }

    .login-shortcut a:hover {
        color: var(--reg-primary-light);
        text-decoration: underline;
    }

    /* WIZARD SECTIONS */
    .wizard-step-pane {
        display: none;
        animation: fadeSlideIn 0.35s ease forwards;
    }

    .wizard-step-pane.active {
        display: block;
    }

    @keyframes fadeSlideIn {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .section-divider-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--reg-primary);
        text-transform: uppercase;
        letter-spacing: 0.6px;
        margin: 28px 0 16px 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-divider-title::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--reg-border);
    }

    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }

    .form-grid-3 {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 18px;
        margin-bottom: 20px;
    }

    .reg-input-group {
        margin-bottom: 20px;
        position: relative;
    }

    .reg-input-group.full {
        grid-column: 1 / -1;
    }

    .reg-input-group label {
        display: block;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--reg-text);
        margin-bottom: 8px;
    }

    .reg-input-group label .req {
        color: #e53e3e;
        margin-left: 3px;
    }

    .input-field-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-field-wrap .field-icon {
        position: absolute;
        left: 15px;
        color: var(--reg-muted);
        font-size: 15px;
        pointer-events: none;
        transition: var(--reg-transition);
    }

    .input-field-wrap input,
    .input-field-wrap select {
        width: 100%;
        padding: 13px 16px 13px 44px;
        font-size: 14.5px;
        font-weight: 500;
        color: var(--reg-text);
        background: #fbfdfd;
        border: 1.5px solid rgba(16, 64, 66, 0.15);
        border-radius: var(--reg-radius-md);
        outline: none;
        transition: var(--reg-transition);
        appearance: none;
    }

    .input-field-wrap select {
        padding-right: 36px;
        cursor: pointer;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23104042' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
    }

    .input-field-wrap input:focus,
    .input-field-wrap select:focus {
        background: #ffffff;
        border-color: var(--reg-primary);
        box-shadow: 0 0 0 4px rgba(16, 64, 66, 0.08);
    }

    .input-field-wrap input:focus + .field-icon,
    .input-field-wrap:focus-within .field-icon {
        color: var(--reg-primary);
    }

    .input-field-wrap .pwd-toggle {
        position: absolute;
        right: 12px;
        background: none;
        border: none;
        color: var(--reg-muted);
        cursor: pointer;
        padding: 6px;
        font-size: 15px;
    }

    .input-field-wrap .pwd-toggle:hover {
        color: var(--reg-primary);
    }

    /* GENDER RADIO PILLS */
    .gender-pill-group {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-top: 6px;
    }

    .gender-pill-option {
        position: relative;
    }

    .gender-pill-option input[type="radio"] {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .gender-pill-label {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px;
        background: #fbfdfd;
        border: 1.5px solid rgba(16, 64, 66, 0.15);
        border-radius: var(--reg-radius-md);
        font-size: 14px;
        font-weight: 600;
        color: var(--reg-text);
        cursor: pointer;
        transition: var(--reg-transition);
        text-align: center;
    }

    .gender-pill-option input[type="radio"]:checked + .gender-pill-label {
        background: rgba(16, 64, 66, 0.06);
        border-color: var(--reg-primary);
        color: var(--reg-primary);
        box-shadow: 0 0 0 3px rgba(16, 64, 66, 0.08);
    }

    /* FILE UPLOAD DROPZONE */
    .avatar-dropzone {
        border: 2px dashed rgba(16, 64, 66, 0.2);
        border-radius: var(--reg-radius-lg);
        padding: 24px;
        text-align: center;
        background: #fafcfc;
        cursor: pointer;
        transition: var(--reg-transition);
        position: relative;
    }

    .avatar-dropzone:hover {
        border-color: var(--reg-primary);
        background: rgba(16, 64, 66, 0.02);
    }

    .avatar-dropzone input[type="file"] {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    .dropzone-inner {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        pointer-events: none;
    }

    .dropzone-icon {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: rgba(16, 64, 66, 0.06);
        color: var(--reg-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 4px;
        transition: var(--reg-transition);
    }

    .avatar-dropzone:hover .dropzone-icon {
        background: var(--reg-primary);
        color: var(--reg-accent);
        transform: scale(1.08);
    }

    .dropzone-text strong {
        color: var(--reg-primary);
    }

    .dropzone-hint {
        font-size: 12px;
        color: var(--reg-muted);
    }

    .avatar-preview-badge {
        display: none;
        align-items: center;
        gap: 14px;
        padding: 12px 18px;
        background: rgba(16, 64, 66, 0.06);
        border-radius: var(--reg-radius-md);
        margin-top: 12px;
        border: 1px solid rgba(16, 64, 66, 0.12);
    }

    .avatar-preview-thumb {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--reg-primary);
    }

    /* PASSWORD STRENGTH */
    .pwd-meter-bar {
        height: 4px;
        width: 100%;
        background: #e2e8f0;
        border-radius: 4px;
        margin-top: 8px;
        overflow: hidden;
    }

    .pwd-meter-fill {
        height: 100%;
        width: 0%;
        transition: width 0.3s ease, background-color 0.3s ease;
    }

    .pwd-hint {
        font-size: 12px;
        color: var(--reg-muted);
        margin-top: 4px;
        display: flex;
        justify-content: space-between;
    }

    /* TERMS CHECKBOX */
    .terms-box {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin: 24px 0 32px 0;
        font-size: 13.5px;
        color: var(--reg-text);
        line-height: 1.5;
    }

    .terms-box input[type="checkbox"] {
        width: 18px;
        height: 18px;
        margin-top: 2px;
        accent-color: var(--reg-primary);
        cursor: pointer;
    }

    /* WIZARD NAVIGATION BUTTONS */
    .wizard-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 32px;
        padding-top: 24px;
        border-top: 1px solid var(--reg-border);
    }

    .btn-step-prev {
        padding: 14px 28px;
        background: #f1f5f5;
        color: var(--reg-primary);
        border: 1px solid rgba(16, 64, 66, 0.15);
        border-radius: var(--reg-radius-md);
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: var(--reg-transition);
    }

    .btn-step-prev:hover {
        background: #e4ecec;
    }

    .btn-step-next {
        padding: 14px 32px;
        background: var(--reg-primary);
        color: #ffffff;
        border: none;
        border-radius: var(--reg-radius-md);
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: var(--reg-transition);
        box-shadow: 0 6px 16px rgba(16, 64, 66, 0.2);
    }

    .btn-step-next:hover {
        background: var(--reg-primary-light);
        transform: translateY(-2px);
        box-shadow: 0 10px 22px rgba(16, 64, 66, 0.28);
    }

    .btn-step-next i {
        color: var(--reg-accent);
        transition: var(--reg-transition);
    }

    .btn-step-next:hover i {
        transform: translateX(4px);
    }

    .btn-step-finish {
        padding: 14px 36px;
        background: linear-gradient(135deg, var(--reg-accent) 0%, #9be215 100%);
        color: var(--reg-primary);
        border: none;
        border-radius: var(--reg-radius-md);
        font-weight: 800;
        font-size: 15.5px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: var(--reg-transition);
        box-shadow: 0 6px 20px rgba(175, 255, 26, 0.4);
    }

    .btn-step-finish:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 28px rgba(175, 255, 26, 0.55);
    }

    .input-error-msg {
        font-size: 12px;
        color: #e53e3e;
        margin-top: 5px;
        display: none;
        font-weight: 500;
    }

    .field-invalid input,
    .field-invalid select {
        border-color: #e53e3e !important;
        background: #fff8f8 !important;
    }

    /* RESPONSIVE */
    @media (max-width: 1024px) {
        .signup-master-wrapper {
            grid-template-columns: 1fr;
            max-width: 680px;
        }

        .signup-sidebar-banner {
            padding: 36px 30px;
        }

        .journey-timeline {
            flex-direction: row;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .journey-timeline::before {
            display: none;
        }

        .signup-form-wrapper {
            padding: 36px 30px;
            max-height: none;
        }
    }

    @media (max-width: 600px) {
        body {
            padding: 12px !important;
        }

        .signup-sidebar-banner {
            padding: 28px 20px;
        }

        .banner-main-title {
            font-size: 24px;
        }

        .signup-form-wrapper {
            padding: 28px 18px;
        }

        .form-grid-2,
        .form-grid-3 {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .gender-pill-group {
            grid-template-columns: 1fr;
        }

        .wizard-actions {
            flex-direction: column-reverse;
            gap: 12px;
        }

        .wizard-actions button {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="signup-master-wrapper">
    <!-- LEFT SIDEBAR BRAND & JOURNEY -->
    <div class="signup-sidebar-banner">
        <div class="banner-top-content">
            <div class="brand-tag">
                <i class="fas fa-shield-halved"></i>
                <span><?php echo WEB_TITLE; ?> Onboarding</span>
            </div>

            <h1 class="banner-main-title">
                Open Your Account <br>
                in <span class="highlight">Minutes.</span>
            </h1>
            <p class="banner-subtext">
                Experience next-generation financial technology with enterprise encryption, zero maintenance fees, and instant global connectivity.
            </p>

            <!-- 2-Step Journey -->
            <div class="journey-timeline">
                <div class="timeline-step active" id="indicator-step-1" onclick="jumpToStep(1)">
                    <div class="step-badge">1</div>
                    <div class="step-info">
                        <div class="step-label">Step 01</div>
                        <div class="step-name">Personal & Profile</div>
                    </div>
                </div>

                <div class="timeline-step" id="indicator-step-2" onclick="jumpToStep(2)">
                    <div class="step-badge">2</div>
                    <div class="step-info">
                        <div class="step-label">Step 02</div>
                        <div class="step-name">Security & Photo</div>
                    </div>
                </div>
            </div>

            <!-- Value Highlights -->
            <ul class="trust-bullets">
                <li><i class="fas fa-check-circle"></i> Instant account number generation</li>
                <li><i class="fas fa-check-circle"></i> Multi-currency wallet access</li>
                <li><i class="fas fa-check-circle"></i> Virtual debit card on approval</li>
                <li><i class="fas fa-check-circle"></i> High-yield savings options</li>
            </ul>
        </div>

        <div class="banner-bottom-support">
            <span>Already registered?</span>
            <a href="../member-portal.php"><i class="fas fa-arrow-right"></i> Sign In to Portal</a>
        </div>
    </div>

    <!-- RIGHT FORM WIZARD -->
    <div class="signup-form-wrapper">
        <div class="form-header-bar">
            <div>
                <h2 id="step-header-title">Personal Information</h2>
                <p id="step-header-desc">Please provide your legal name, preferred currency, and residential address.</p>
            </div>
            <div class="login-shortcut">
                <div>Have an account?</div>
                <a href="../member-portal.php">Log In</a>
            </div>
        </div>

        <form method="POST" enctype="multipart/form-data" id="mainRegistrationForm" novalidate>

            <!-- STEP 1: PERSONAL & ADDRESS -->
            <div class="wizard-step-pane active" id="wizard-pane-1">
                <div class="section-divider-title">
                    <i class="fas fa-user-circle"></i> Identity Information
                </div>

                <div class="form-grid-2">
                    <div class="reg-input-group" id="grp-firstname">
                        <label for="firstname">First Name <span class="req">*</span></label>
                        <div class="input-field-wrap">
                            <i class="fas fa-user field-icon"></i>
                            <input type="text" id="firstname" name="firstname" placeholder="e.g. Alexander" required>
                        </div>
                        <div class="input-error-msg">Please enter your first name</div>
                    </div>

                    <div class="reg-input-group" id="grp-lastname">
                        <label for="lastname">Last Name <span class="req">*</span></label>
                        <div class="input-field-wrap">
                            <i class="fas fa-user field-icon"></i>
                            <input type="text" id="lastname" name="lastname" placeholder="e.g. Sterling" required>
                        </div>
                        <div class="input-error-msg">Please enter your last name</div>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="reg-input-group" id="grp-currency">
                        <label for="acct_currency">Account Base Currency <span class="req">*</span></label>
                        <div class="input-field-wrap">
                            <i class="fas fa-coins field-icon"></i>
                            <select id="acct_currency" name="acct_currency" required>
                                <option value="">Select Currency</option>
                                <option value="USD" selected>USD - United States Dollar ($)</option>
                                <option value="Euro">EUR - Euro (€)</option>
                                <option value="GBP">GBP - British Pound (£)</option>
                                <option value="CAD">CAD - Canadian Dollar (¢)</option>
                                <option value="Yuan">CNY - Chinese Yuan (¥)</option>
                            </select>
                        </div>
                        <div class="input-error-msg">Please choose your base currency</div>
                    </div>

                    <div class="reg-input-group" id="grp-type">
                        <label for="acct_type">Account Type <span class="req">*</span></label>
                        <div class="input-field-wrap">
                            <i class="fas fa-landmark field-icon"></i>
                            <select id="acct_type" name="acct_type" required>
                                <option value="">Select Account Type</option>
                                <option value="Savings" selected>Savings Account (High-Yield)</option>
                                <option value="Current">Current / Checking Account</option>
                            </select>
                        </div>
                        <div class="input-error-msg">Please choose an account type</div>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="reg-input-group" id="grp-occupation">
                        <label for="occupation">Occupation / Profession</label>
                        <div class="input-field-wrap">
                            <i class="fas fa-briefcase field-icon"></i>
                            <input type="text" id="occupation" name="occupation" placeholder="e.g. Software Engineer, Business Owner">
                        </div>
                    </div>

                    <div class="reg-input-group" id="grp-country">
                        <label for="country">Country of Residence <span class="req">*</span></label>
                        <div class="input-field-wrap">
                            <i class="fas fa-earth-americas field-icon"></i>
                            <select id="country" name="country" required>
                                <option value="">Select Country</option>
                                <?php foreach ($signup_countries as $signup_country):
                                    $is_default = (strcasecmp($signup_country, 'United States of America') === 0); ?>
                                    <option value="<?=htmlspecialchars($signup_country)?>" <?= $is_default ? 'selected' : '' ?>><?=htmlspecialchars($signup_country)?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="input-error-msg">Please select your country</div>
                    </div>
                </div>

                <div class="reg-input-group">
                    <label>Gender</label>
                    <div class="gender-pill-group">
                        <div class="gender-pill-option">
                            <input type="radio" name="radio-name" id="gender-male" value="male" checked>
                            <label for="gender-male" class="gender-pill-label">
                                <i class="fas fa-mars"></i> Male
                            </label>
                        </div>
                        <div class="gender-pill-option">
                            <input type="radio" name="radio-name" id="gender-female" value="female">
                            <label for="gender-female" class="gender-pill-label">
                                <i class="fas fa-venus"></i> Female
                            </label>
                        </div>
                        <div class="gender-pill-option">
                            <input type="radio" name="radio-name" id="gender-other" value="other">
                            <label for="gender-other" class="gender-pill-label">
                                <i class="fas fa-genderless"></i> Prefer not to say
                            </label>
                        </div>
                    </div>
                </div>

                <div class="section-divider-title">
                    <i class="fas fa-location-dot"></i> Residential Address
                </div>

                <div class="reg-input-group full" id="grp-address">
                    <label for="address">Street Address <span class="req">*</span></label>
                    <div class="input-field-wrap">
                        <i class="fas fa-house field-icon"></i>
                        <input type="text" id="address" name="address" placeholder="e.g. 1044 Wall Street, Suite 400" required>
                    </div>
                    <div class="input-error-msg">Please enter your street address</div>
                </div>

                <div class="form-grid-3">
                    <div class="reg-input-group" id="grp-suite">
                        <label for="suite">Apt / Suite / Unit</label>
                        <div class="input-field-wrap">
                            <i class="fas fa-building field-icon"></i>
                            <input type="text" id="suite" name="suite" placeholder="e.g. Apt 4B">
                        </div>
                    </div>

                    <div class="reg-input-group" id="grp-city">
                        <label for="city">City <span class="req">*</span></label>
                        <div class="input-field-wrap">
                            <i class="fas fa-city field-icon"></i>
                            <input type="text" id="city" name="city" placeholder="e.g. New York" required>
                        </div>
                        <div class="input-error-msg">City is required</div>
                    </div>

                    <div class="reg-input-group" id="grp-state">
                        <label for="state">State / Province <span class="req">*</span></label>
                        <div class="input-field-wrap">
                            <i class="fas fa-map field-icon"></i>
                            <input type="text" id="state" name="state" placeholder="e.g. NY" required>
                        </div>
                        <div class="input-error-msg">State is required</div>
                    </div>
                </div>

                <div class="reg-input-group" id="grp-zip">
                    <label for="zipcode">Postal / Zip Code <span class="req">*</span></label>
                    <div class="input-field-wrap">
                        <i class="fas fa-mail-bulk field-icon"></i>
                        <input type="text" id="zipcode" name="zipcode" placeholder="e.g. 10005" required>
                    </div>
                    <div class="input-error-msg">Zip code is required</div>
                </div>

                <div class="wizard-actions">
                    <div></div>
                    <button type="button" class="btn-step-next" id="btnGoToStep2">
                        <span>Continue to Security & Credentials</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 2: CREDENTIALS, PASSWORDS & AVATAR -->
            <div class="wizard-step-pane" id="wizard-pane-2">
                <div class="section-divider-title">
                    <i class="fas fa-shield-alt"></i> Account Credentials
                </div>

                <div class="reg-input-group full" id="grp-email">
                    <label for="acct_email">Email Address <span class="req">*</span></label>
                    <div class="input-field-wrap">
                        <i class="fas fa-envelope field-icon"></i>
                        <input type="email" id="acct_email" name="acct_email" placeholder="name@example.com" required>
                    </div>
                    <div class="input-error-msg">Please enter a valid email address</div>
                </div>

                <div class="form-grid-2">
                    <div class="reg-input-group" id="grp-phone">
                        <label for="phoneNumber">Mobile Phone Number <span class="req">*</span></label>
                        <div class="input-field-wrap">
                            <i class="fas fa-phone field-icon"></i>
                            <input type="tel" id="phoneNumber" name="phoneNumber" placeholder="+1 (555) 000-0000" required>
                        </div>
                        <div class="input-error-msg">Please enter your contact phone number</div>
                    </div>

                    <div class="reg-input-group" id="grp-username">
                        <label for="username">Preferred Username <span class="req">*</span></label>
                        <div class="input-field-wrap">
                            <i class="fas fa-at field-icon"></i>
                            <input type="text" id="username" name="username" placeholder="Choose unique username" required>
                        </div>
                        <div class="input-error-msg">Please choose a username</div>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="reg-input-group" id="grp-password">
                        <label for="acct_password">Account Password <span class="req">*</span></label>
                        <div class="input-field-wrap">
                            <i class="fas fa-lock field-icon"></i>
                            <input type="password" id="acct_password" name="acct_password" placeholder="Create strong password" required>
                            <button type="button" class="pwd-toggle" onclick="toggleFieldPassword('acct_password', this)">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                        <div class="pwd-meter-bar">
                            <div class="pwd-meter-fill" id="pwdStrengthFill"></div>
                        </div>
                        <div class="pwd-hint">
                            <span id="pwdStrengthText">Use at least 8 characters with numbers</span>
                        </div>
                        <div class="input-error-msg">Password must be at least 6 characters</div>
                    </div>

                    <div class="reg-input-group" id="grp-confirm-pwd">
                        <label for="confirmPassword">Confirm Password <span class="req">*</span></label>
                        <div class="input-field-wrap">
                            <i class="fas fa-lock-open field-icon"></i>
                            <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm your password" required>
                            <button type="button" class="pwd-toggle" onclick="toggleFieldPassword('confirmPassword', this)">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                        <div class="input-error-msg">Passwords do not match</div>
                    </div>
                </div>

                <div class="section-divider-title">
                    <i class="fas fa-camera"></i> Profile Identification
                </div>

                <div class="reg-input-group full">
                    <label>Profile Avatar / Identification Photo <span class="req">*</span></label>
                    <div class="avatar-dropzone" id="avatarDropzone">
                        <input type="file" name="profile_pic" id="profile_pic" accept="image/*" required>
                        <div class="dropzone-inner">
                            <div class="dropzone-icon">
                                <i class="fas fa-cloud-arrow-up"></i>
                            </div>
                            <div class="dropzone-text">
                                <strong>Click to upload photo</strong> or drag & drop file here
                            </div>
                            <div class="dropzone-hint">
                                JPG, PNG, WEBP or GIF (Maximum file size: 10MB)
                            </div>
                        </div>
                    </div>

                    <div class="avatar-preview-badge" id="avatarPreviewContainer">
                        <img src="" id="avatarImgPreview" class="avatar-preview-thumb" alt="Profile preview">
                        <div>
                            <div id="avatarFileName" style="font-weight: 700; font-size: 13.5px; color: var(--reg-primary);">filename.jpg</div>
                            <div style="font-size: 12px; color: #10b981;"><i class="fas fa-check-circle"></i> Photo ready for upload</div>
                        </div>
                    </div>
                    <div class="input-error-msg" id="avatar-error">Please upload a profile photo</div>
                </div>

                <div class="terms-box">
                    <input type="checkbox" id="termsCheck" required checked>
                    <label for="termsCheck">
                        I certify that all information provided is accurate and I agree to the 
                        <strong>Terms of Service</strong>, <strong>Privacy Policy</strong>, and Electronic Banking Disclosures of <?php echo WEB_TITLE; ?>.
                    </label>
                </div>

                <?php if (defined('RECAPTCHA_SITE_KEY') && RECAPTCHA_SITE_KEY !== 'YOUR_RECAPTCHA_SITE_KEY_HERE'): ?>
                <div class="reg-input-group full" style="margin-top: 10px;">
                    <label style="margin-bottom: 10px;"><i class="fas fa-robot" style="color: var(--reg-primary);"></i> Security Verification <span class="req">*</span></label>
                    <div class="g-recaptcha" data-sitekey="<?php echo htmlspecialchars(RECAPTCHA_SITE_KEY); ?>" data-theme="light" data-size="normal"></div>
                    <div class="input-error-msg" id="recaptcha-error" style="margin-top: 8px;">Please complete the reCAPTCHA verification</div>
                </div>
                <?php endif; ?>

                <div class="wizard-actions">
                    <button type="button" class="btn-step-prev" id="btnBackToStep1">
                        <i class="fas fa-arrow-left"></i>
                        <span>Previous Step</span>
                    </button>
                    <button type="submit" name="regSubmit" class="btn-step-finish" id="btnSubmitRegistration">
                        <i class="fas fa-check-circle"></i>
                        <span>Complete Registration</span>
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
    let activeWizardStep = 1;

    const pane1 = document.getElementById('wizard-pane-1');
    const pane2 = document.getElementById('wizard-pane-2');
    const ind1 = document.getElementById('indicator-step-1');
    const ind2 = document.getElementById('indicator-step-2');
    const headerTitle = document.getElementById('step-header-title');
    const headerDesc = document.getElementById('step-header-desc');

    function jumpToStep(step) {
        if (step === 2 && !validateStep1()) {
            return;
        }
        activeWizardStep = step;
        updateStepUI();
    }

    function updateStepUI() {
        if (activeWizardStep === 1) {
            pane1.classList.add('active');
            pane2.classList.remove('active');
            ind1.classList.add('active');
            ind1.classList.remove('completed');
            ind2.classList.remove('active', 'completed');
            headerTitle.textContent = "Personal Information";
            headerDesc.textContent = "Please provide your legal name, preferred currency, and residential address.";
        } else {
            pane1.classList.remove('active');
            pane2.classList.add('active');
            ind1.classList.remove('active');
            ind1.classList.add('completed');
            ind2.classList.add('active');
            headerTitle.textContent = "Security & Credentials";
            headerDesc.textContent = "Create your secure sign-in credentials and upload your profile avatar.";
        }
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Step 1 Validation
    function validateStep1() {
        let valid = true;
        const requiredFields = ['firstname', 'lastname', 'acct_currency', 'acct_type', 'country', 'address', 'city', 'state', 'zipcode'];
        
        requiredFields.forEach(id => {
            const el = document.getElementById(id);
            const parent = el.closest('.reg-input-group');
            const errorMsg = parent.querySelector('.input-error-msg');
            
            if (!el.value.trim()) {
                parent.classList.add('field-invalid');
                if (errorMsg) errorMsg.style.display = 'block';
                valid = false;
            } else {
                parent.classList.remove('field-invalid');
                if (errorMsg) errorMsg.style.display = 'none';
            }
        });

        return valid;
    }

    // Step 2 Validation
    function validateStep2() {
        let valid = true;
        const email = document.getElementById('acct_email');
        const phone = document.getElementById('phoneNumber');
        const user = document.getElementById('username');
        const pwd = document.getElementById('acct_password');
        const confPwd = document.getElementById('confirmPassword');
        const pic = document.getElementById('profile_pic');
        const terms = document.getElementById('termsCheck');

        // Email
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const emailGrp = email.closest('.reg-input-group');
        if (!email.value.trim() || !emailRegex.test(email.value)) {
            emailGrp.classList.add('field-invalid');
            emailGrp.querySelector('.input-error-msg').style.display = 'block';
            valid = false;
        } else {
            emailGrp.classList.remove('field-invalid');
            emailGrp.querySelector('.input-error-msg').style.display = 'none';
        }

        // Phone & Username
        [phone, user].forEach(el => {
            const grp = el.closest('.reg-input-group');
            if (!el.value.trim()) {
                grp.classList.add('field-invalid');
                grp.querySelector('.input-error-msg').style.display = 'block';
                valid = false;
            } else {
                grp.classList.remove('field-invalid');
                grp.querySelector('.input-error-msg').style.display = 'none';
            }
        });

        // Passwords
        const pwdGrp = pwd.closest('.reg-input-group');
        if (pwd.value.length < 6) {
            pwdGrp.classList.add('field-invalid');
            pwdGrp.querySelector('.input-error-msg').style.display = 'block';
            valid = false;
        } else {
            pwdGrp.classList.remove('field-invalid');
            pwdGrp.querySelector('.input-error-msg').style.display = 'none';
        }

        const confGrp = confPwd.closest('.reg-input-group');
        if (pwd.value !== confPwd.value || !confPwd.value) {
            confGrp.classList.add('field-invalid');
            confGrp.querySelector('.input-error-msg').style.display = 'block';
            valid = false;
        } else {
            confGrp.classList.remove('field-invalid');
            confGrp.querySelector('.input-error-msg').style.display = 'none';
        }

        // File
        const picError = document.getElementById('avatar-error');
        if (!pic.files || pic.files.length === 0) {
            picError.style.display = 'block';
            valid = false;
        } else {
            picError.style.display = 'none';
        }

        if (!terms.checked) {
            alert('Please agree to the Terms of Service and Disclosures to complete registration.');
            valid = false;
        }

        return valid;
    }

    // Realtime error clearing
    document.querySelectorAll('.reg-input-group input, .reg-input-group select').forEach(input => {
        input.addEventListener('input', function() {
            const parent = this.closest('.reg-input-group');
            if (parent && this.value.trim()) {
                parent.classList.remove('field-invalid');
                const err = parent.querySelector('.input-error-msg');
                if (err) err.style.display = 'none';
            }
        });
    });

    document.getElementById('btnGoToStep2').addEventListener('click', function() {
        if (validateStep1()) {
            activeWizardStep = 2;
            updateStepUI();
        }
    });

    document.getElementById('btnBackToStep1').addEventListener('click', function() {
        activeWizardStep = 1;
        updateStepUI();
    });

    // Password strength check
    const pwdInput = document.getElementById('acct_password');
    const pwdFill = document.getElementById('pwdStrengthFill');
    const pwdText = document.getElementById('pwdStrengthText');

    pwdInput.addEventListener('input', function() {
        const val = this.value;
        let score = 0;
        if (val.length >= 6) score += 25;
        if (val.length >= 10) score += 25;
        if (/[A-Z]/.test(val)) score += 25;
        if (/[0-9!@#$%^&*]/.test(val)) score += 25;

        pwdFill.style.width = score + '%';

        if (score <= 25) {
            pwdFill.style.backgroundColor = '#e53e3e';
            pwdText.textContent = 'Weak password';
        } else if (score <= 50) {
            pwdFill.style.backgroundColor = '#e2a03f';
            pwdText.textContent = 'Fair password';
        } else if (score <= 75) {
            pwdFill.style.backgroundColor = '#3182ce';
            pwdText.textContent = 'Good password';
        } else {
            pwdFill.style.backgroundColor = '#10b981';
            pwdText.textContent = 'Strong password - Excellent';
        }
    });

    // Toggle password
    function toggleFieldPassword(fieldId, btn) {
        const field = document.getElementById(fieldId);
        const icon = btn.querySelector('i');
        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            field.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Avatar preview
    const fileInput = document.getElementById('profile_pic');
    const previewContainer = document.getElementById('avatarPreviewContainer');
    const previewImg = document.getElementById('avatarImgPreview');
    const previewName = document.getElementById('avatarFileName');
    const avatarError = document.getElementById('avatar-error');

    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            if (file.size > 10 * 1024 * 1024) {
                alert('File size must not exceed 10MB');
                this.value = '';
                return;
            }
            previewName.textContent = file.name;
            const reader = new FileReader();
            reader.onload = function(evt) {
                previewImg.src = evt.target.result;
                previewContainer.style.display = 'flex';
                avatarError.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    });

    // Form submit check
    const regForm = document.getElementById('mainRegistrationForm');
    const submitBtn = document.getElementById('btnSubmitRegistration');

    regForm.addEventListener('submit', function(e) {
        if (!validateStep2()) {
            e.preventDefault();
            return false;
        }

        // reCAPTCHA client-side check (only if widget is present)
        const recaptchaWidget = document.querySelector('.g-recaptcha');
        if (recaptchaWidget) {
            const recaptchaResponse = typeof grecaptcha !== 'undefined' ? grecaptcha.getResponse() : '';
            const recaptchaError = document.getElementById('recaptcha-error');
            if (!recaptchaResponse) {
                e.preventDefault();
                if (recaptchaError) recaptchaError.style.display = 'block';
                recaptchaWidget.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return false;
            }
            if (recaptchaError) recaptchaError.style.display = 'none';
        }

        submitBtn.innerHTML = '<span>Creating Account...</span> <i class="fas fa-circle-notch fa-spin"></i>';
        submitBtn.style.opacity = '0.85';
        submitBtn.style.pointerEvents = 'none';
    });
</script>

<?php
require_once './layout/footer.php';
?>
