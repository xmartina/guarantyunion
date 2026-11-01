<?php

$email = $row['acct_email'];
$account_id = $row['id'];

// ─────────────────────────────────────────────────────────────────────────────
// Helper: generate a legit-looking 8 alphanumeric Transaction/Reference ID
// ─────────────────────────────────────────────────────────────────────────────
function generateTxnRef() {
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // no I/O/0/1 to avoid confusion
    $ref = '';
    for ($i = 0; $i < 8; $i++) {
        $ref .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $ref;
}

// ─────────────────────────────────────────────────────────────────────────────
// WIRE TRANSFER — initial form submission
// Routes: billing_code='0' → OTP/PIN page ; else → COT page
// ─────────────────────────────────────────────────────────────────────────────
if (isset($_POST['wire_transfer'])) {

    if (session_status() === PHP_SESSION_NONE) { session_start(); }

    $amount       = inputValidation($_POST['amount'] ?? '');
    $acct_name    = inputValidation($_POST['acct_name'] ?? '');
    $bank_name    = inputValidation($_POST['bank_name'] ?? '');
    $acct_number  = inputValidation($_POST['acct_number'] ?? '');
    $acct_country = inputValidation($_POST['acct_country'] ?? '');
    $acct_swift   = inputValidation($_POST['acct_swift'] ?? '');
    $acct_routing = inputValidation($_POST['acct_routing'] ?? '');
    $acct_type    = inputValidation($_POST['acct_type'] ?? '');
    $acct_remarks = inputValidation($_POST['acct_remarks'] ?? '');

    $acct_amount = $row['acct_balance'];

    // ── Validation & error flash ──────────────────────────────────────────────
    $userKycStat = strtolower($row['kyc_status'] ?? 'unsubmitted');

    if ($userKycStat !== 'approved') {
        $_SESSION['flash_error'] = 'Identity Verification (KYC) is required before initiating wire transfers. Please complete your KYC before proceeding.';
        header('Location: ./wire-transfer.php');
        exit;
    } elseif ($acct_stat !== 'active') {
        $_SESSION['flash_error'] = 'Your account is currently on HOLD. Wire transfers are unavailable. Please contact support to restore your account.';
        header('Location: ./wire-transfer.php');
        exit;
    } elseif (empty($amount) || !is_numeric($amount) || (float)$amount <= 0) {
        $_SESSION['flash_error'] = 'Invalid transfer amount. Please enter a valid amount greater than zero.';
        header('Location: ./wire-transfer.php');
        exit;
    } elseif ((float)$amount < (float)($page['trans_limit_min'] ?? 0)) {
        $_SESSION['flash_error'] = 'Transfer amount is below the minimum allowed limit of ' . number_format((float)($page['trans_limit_min'] ?? 0), 2) . '.';
        header('Location: ./wire-transfer.php');
        exit;
    } elseif (isset($page['trans_limit_max']) && $page['trans_limit_max'] > 0 && (float)$amount > (float)$page['trans_limit_max']) {
        $_SESSION['flash_error'] = 'Transfer amount exceeds the maximum single-transaction limit of ' . number_format((float)$page['trans_limit_max'], 2) . '.';
        header('Location: ./wire-transfer.php');
        exit;
    } elseif (empty($acct_country)) {
        $_SESSION['flash_error'] = 'Please select the recipient country.';
        header('Location: ./wire-transfer.php');
        exit;
    } elseif (empty($bank_name)) {
        $_SESSION['flash_error'] = 'Please enter or select the beneficiary bank name.';
        header('Location: ./wire-transfer.php');
        exit;
    } elseif (empty($acct_type)) {
        $_SESSION['flash_error'] = 'Please select the beneficiary account classification.';
        header('Location: ./wire-transfer.php');
        exit;
    } elseif (empty($acct_number)) {
        $_SESSION['flash_error'] = 'Please enter the beneficiary account number or IBAN.';
        header('Location: ./wire-transfer.php');
        exit;
    } elseif (empty($acct_name)) {
        $_SESSION['flash_error'] = 'Please enter the beneficiary full legal name as registered on their account.';
        header('Location: ./wire-transfer.php');
        exit;
    } elseif (empty($acct_swift)) {
        $_SESSION['flash_error'] = 'Please enter the SWIFT / BIC code (8 or 11 characters).';
        header('Location: ./wire-transfer.php');
        exit;
    } elseif (strlen(preg_replace('/\s+/', '', $acct_swift)) < 8) {
        $_SESSION['flash_error'] = 'Invalid SWIFT / BIC code. A valid SWIFT code must be 8 or 11 characters.';
        header('Location: ./wire-transfer.php');
        exit;
    } elseif (empty($acct_routing)) {
        $_SESSION['flash_error'] = 'Please enter the routing number or sort code.';
        header('Location: ./wire-transfer.php');
        exit;
    } elseif ((float)$amount > (float)$acct_amount) {
        $_SESSION['flash_error'] = 'Insufficient account balance. Your available balance is ' . number_format((float)$acct_amount, 2) . '. The requested transfer of ' . number_format((float)$amount, 2) . ' cannot be processed.';
        header('Location: ./wire-transfer.php');
        exit;
    } else {
        $transferLimit = (float)($row['limit_remain'] ?? 0);

        if ((float)$amount > $transferLimit) {
            $_SESSION['flash_error'] = 'Transfer amount exceeds your remaining daily transfer limit of ' . number_format($transferLimit, 2) . '. Please contact your relationship manager to adjust your limit.';
            header('Location: ./wire-transfer.php');
            exit;
        }

        // ── All validations passed — proceed ──────────────────────────────────
        try {
            // Fetch current OTP from DB
            $stmt = $conn->prepare("SELECT acct_otp FROM users WHERE id = :id");
            $stmt->execute(['id' => $account_id]);
            $acct_otp_row = $stmt->fetch(PDO::FETCH_ASSOC);
            $acct_otp = $acct_otp_row['acct_otp'] ?? '';

            // Save to temp_trans
            $trans_id  = generateTxnRef();
            $trans_opt = $acct_otp;

            $sql = "INSERT INTO temp_trans (amount,trans_id,acct_id,bank_name,acct_name_id,acct_number,acct_type,acct_country,acct_swift,acct_routing,acct_remarks,trans_otp)
                    VALUES(:amount,:trans_id,:acct_id,:bank_name,:acct_name,:acct_number,:acct_type,:acct_country,:acct_swift,:acct_routing,:acct_remarks,:trans_otp)";
            $tranfered = $conn->prepare($sql);
            $tranfered->execute([
                'amount'      => $amount,
                'trans_id'    => $trans_id,
                'acct_id'     => $account_id,
                'bank_name'   => $bank_name,
                'acct_name'   => $acct_name,
                'acct_number' => $acct_number,
                'acct_type'   => $acct_type,
                'acct_country'=> $acct_country,
                'acct_swift'  => $acct_swift,
                'acct_routing'=> $acct_routing,
                'acct_remarks'=> $acct_remarks,
                'trans_otp'   => $trans_opt
            ]);

            // Route based on billing_code
            if ($page['billing_code'] == '0') {
                // Send OTP email
                $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
                $stmt->execute(['id' => $account_id]);
                $resultCode = $stmt->fetch(PDO::FETCH_ASSOC);
                $code = $resultCode['acct_otp'];

                $APP_NAME = $pageTitle;
                $number   = $resultCode['acct_phone'];

                if ($page['twillio_status'] == '1') {
                    $messageText = "Dear " . $resultCode['firstname'] . ", you initiated a Wire Transfer of " . $currency . $amount . " on your " . $APP_NAME . " account. Use this OTP to authorize: " . $code . ". Valid for 10 minutes. Never share this code.";
                    $sendSms->sendSmsCode($number, $messageText);
                }

                $message = $sendMail->pinRequestTransfer($currency, $amount, $fullName, $code, $APP_NAME, 'Wire Transfer');
                $subject  = "[Wire Transfer OTP] Your Authorization Code - $APP_NAME";
                $email_message->send_mail($email, $message, $subject);

                $_SESSION['wire-transfer'] = $code;
                header("Location: ./pin.php");
                exit;
            } else {
                // Go to COT
                $_SESSION['wire-transfer'] = $account_id;
                header("Location: ./cot.php");
                exit;
            }
        } catch (Exception $e) {
            $_SESSION['flash_error'] = 'A system error occurred while processing your transfer request. Please try again or contact support if the issue persists.';
            header('Location: ./wire-transfer.php');
            exit;
        }
    }
}


// ─────────────────────────────────────────────────────────────────────────────
// COT CODE VERIFICATION (Wire Transfer path)
// ─────────────────────────────────────────────────────────────────────────────
if (isset($_POST['cot_submit'])) {
    $cotCode  = $_POST['cot_code'];
    $acct_cot = $row['acct_cot'];

    if (empty($cotCode)) {
        notify_alert('Please enter your COT code.', 'danger', '3000', 'Close');
    } elseif ($cotCode !== $acct_cot) {
        notify_alert('Invalid COT Code. Please check and try again.', 'danger', '3000', 'Close');
    } else {
        session_start();
        $_SESSION['wire-transfer'] = $account_id;
        header("Location: ./tax.php");
        exit;
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// TAX CODE VERIFICATION
// ─────────────────────────────────────────────────────────────────────────────
if (isset($_POST['tax_submit'])) {
    $taxCode  = $_POST['tax_code'];
    $acct_tax = $row['acct_tax'];

    if (empty($taxCode)) {
        notify_alert('Please enter your Tax code.', 'danger', '3000', 'Close');
    } elseif ($taxCode !== $acct_tax) {
        notify_alert('Invalid Tax Code. Please check and try again.', 'danger', '3000', 'Close');
    } else {
        session_start();
        $_SESSION['wire-transfer'] = $account_id;
        header("Location: ./imf-code.php");
        exit;
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// IMF CODE VERIFICATION
// ─────────────────────────────────────────────────────────────────────────────
if (isset($_POST['imf_submit'])) {
    $imf_code = $_POST['imf_code'];
    $imf      = $row['acct_imf'];
    $amount   = $temp_trans['amount'];

    if (empty($imf_code)) {
        notify_alert('Please enter your IMF code.', 'danger', '3000', 'Close');
    } elseif ($imf_code !== $imf) {
        notify_alert('Invalid IMF Code. Please check and try again.', 'danger', '3000', 'Close');
    } else {
        // Send final OTP before PIN page
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $account_id]);
        $resultCode = $stmt->fetch(PDO::FETCH_ASSOC);
        $code = $resultCode['acct_otp'];

        $number  = $resultCode['acct_phone'];
        $smsText = "Dear " . $resultCode['firstname'] . ", your Wire Transfer OTP is " . $code . ". Valid for 10 minutes. Do not share this code with anyone.";

        if ($page['twillio_status'] == '1') {
            twilioController::sendSmsCode($number, $smsText);
        }

        $APP_NAME = $pageTitle;
        $message  = $sendMail->pinRequestTransfer($currency, $amount, $fullName, $code, $APP_NAME, 'Wire Transfer');
        $subject  = "[Wire Transfer OTP] Your Authorization Code - $APP_NAME";
        $email_message->send_mail($email, $message, $subject);

        session_start();
        $_SESSION['wire-transfer'] = $account_id;
        header("Location: ./pin.php");
        exit;
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// FINAL PIN / OTP VERIFICATION — Wire Transfer
// Form button: name="pin_submit" (for wire-transfer session)
// ─────────────────────────────────────────────────────────────────────────────
if (isset($_POST['pin_submit']) && !empty($_SESSION['wire-transfer'])) {

    $pin          = inputValidation($_POST['pin']);
    $oldPin       = inputValidation($row['acct_otp']);
    $acct_amount  = $row['acct_balance'];
    $account_id   = inputValidation($_POST['account_id']);
    $amount       = inputValidation($_POST['amount']);
    $bank_name    = inputValidation($_POST['bank_name']);
    $acct_name    = inputValidation($_POST['acct_name']);
    $acct_number  = inputValidation($_POST['acct_number']);
    $acct_type    = inputValidation($_POST['acct_type']);
    $acct_country = inputValidation($_POST['acct_country']);
    $acct_swift   = inputValidation($_POST['acct_swift']);
    $acct_routing = inputValidation($_POST['acct_routing']);
    $acct_remarks = inputValidation($_POST['acct_remarks']);

    $transferLimit = $row['limit_remain'];

    if (empty($pin)) {
        toast_alert('error', 'Please enter your OTP / PIN.');
    } elseif ($pin !== $oldPin) {
        toast_alert('error', 'Incorrect OTP / PIN entered. Please try again.');
    } elseif ($acct_amount < $amount) {
        toast_alert('error', 'Insufficient account balance.');
    } else {
        $tBalance = $transferLimit - $amount;
        $aBalance = $acct_amount - $amount;

        // Deduct from balance
        $stmt = $conn->prepare("UPDATE users SET limit_remain = :limit_remain, acct_balance = :acct_balance WHERE id = :id");
        $stmt->execute([
            'limit_remain' => $tBalance,
            'acct_balance' => $aBalance,
            'id'           => $account_id
        ]);

        // Insert wire transfer record
        $wire_status  = 0;
        $reference_id = generateTxnRef();

        $sql = "INSERT INTO wire_transfer (amount,acct_id,refrence_id,bank_name,acct_name,acct_number,acct_type,acct_country,acct_swift,acct_routing,acct_remarks,wire_status)
                VALUES(:amount,:acct_id,:refrence_id,:bank_name,:acct_name,:acct_number,:acct_type,:acct_country,:acct_swift,:acct_routing,:acct_remarks,:wire_status)";
        $tranfered = $conn->prepare($sql);
        $tranfered->execute([
            'amount'      => $amount,
            'acct_id'     => $account_id,
            'refrence_id' => $reference_id,
            'bank_name'   => $bank_name,
            'acct_name'   => $acct_name,
            'acct_number' => $acct_number,
            'acct_type'   => $acct_type,
            'acct_country'=> $acct_country,
            'acct_swift'  => $acct_swift,
            'acct_routing'=> $acct_routing,
            'acct_remarks'=> $acct_remarks,
            'wire_status' => $wire_status
        ]);

        session_start();
        $_SESSION['wire_transfer'] = $reference_id;
        unset($_SESSION['wire-transfer']);
        header("Location: ./success.php");
        exit;
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// DOMESTIC TRANSFER — initial form submission
// Routes: billing_code='0' → OTP/PIN ; else → COT → TAX → IMF → PIN
// ─────────────────────────────────────────────────────────────────────────────
if (isset($_POST['domestic-transfer'])) {

    $amount       = $_POST['amount'];
    $acct_name    = $_POST['acct_name'];
    $bank_name    = $_POST['bank_name'];
    $acct_number  = $_POST['acct_number'];
    $acct_type    = $_POST['acct_type'];
    $acct_remarks = $_POST['acct_remarks'];

    $acct_amount = $row['acct_balance'];
    $account_id  = $row['id'];

    $userKycStat = strtolower($row['kyc_status'] ?? 'unsubmitted');
    if ($userKycStat !== 'approved') {
        toast_alert('error', 'Identity Verification (KYC) is required before initiating domestic transfers. Please complete your verification first.', 'KYC Required');
    } elseif (empty($amount) || $amount <= 0) {
        toast_alert('error', 'Please enter a valid transfer amount.');
    } elseif (empty($acct_name)) {
        toast_alert('error', 'Please enter the beneficiary full name.');
    } elseif (empty($bank_name)) {
        toast_alert('error', 'Please enter the beneficiary bank name.');
    } elseif (empty($acct_number)) {
        toast_alert('error', 'Please enter the beneficiary account number.');
    } elseif (empty($acct_type)) {
        toast_alert('error', 'Please select the account type.');
    } elseif ($acct_stat === 'hold') {
        toast_alert('error', 'Your account is on Hold. Please contact support.');
    } elseif ($amount > $acct_amount) {
        toast_alert('error', 'Insufficient account balance for this transfer.');
    } else {
        // Fetch current OTP
        $stmt = $conn->prepare("SELECT acct_otp FROM users WHERE id = :id");
        $stmt->execute(['id' => $account_id]);
        $acct_otp_row = $stmt->fetch(PDO::FETCH_ASSOC);
        $acct_otp = $acct_otp_row['acct_otp'];

        $trans_id   = generateTxnRef();
        $trans_opt  = $acct_otp;
        $trans_type = "domestic transfer";

        $sql = "INSERT INTO temp_trans (amount,trans_id,acct_id,bank_name,acct_name_id,acct_number,acct_type,acct_remarks,trans_otp,trans_type)
                VALUES(:amount,:trans_id,:acct_id,:bank_name,:acct_name,:acct_number,:acct_type,:acct_remarks,:trans_otp,:trans_type)";
        $tranfered = $conn->prepare($sql);
        $tranfered->execute([
            'amount'     => $amount,
            'trans_id'   => $trans_id,
            'acct_id'    => $account_id,
            'bank_name'  => $bank_name,
            'acct_name'  => $acct_name,
            'acct_number'=> $acct_number,
            'acct_type'  => $acct_type,
            'acct_remarks'=> $acct_remarks,
            'trans_otp'  => $trans_opt,
            'trans_type' => $trans_type
        ]);

        // Route based on billing_code
        if ($page['billing_code'] == '0') {
            // Send OTP email
            $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
            $stmt->execute(['id' => $account_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $code = $result['acct_otp'];

            $number  = $result['acct_phone'];
            $smsText = "Dear " . $result['firstname'] . ", your Domestic Transfer OTP is " . $code . ". Valid for 10 minutes. Do not share this code with anyone.";

            if ($page['twillio_status'] == '1') {
                twilioController::sendSmsCode($number, $smsText);
            }

            $APP_NAME = $pageTitle;
            $message  = $sendMail->pinRequestTransfer($currency, $amount, $fullName, $code, $APP_NAME, 'Domestic Transfer');
            $subject  = "[Domestic Transfer OTP] Your Authorization Code - $APP_NAME";
            $email_message->send_mail($email, $message, $subject);

            session_start();
            $_SESSION['dom-transfer'] = $code;
            header("Location: ./pin.php");
            exit;
        } else {
            // Go to COT for domestic
            session_start();
            $_SESSION['dom-transfer'] = $account_id;
            header("Location: ./cot.php");
            exit;
        }
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// DOMESTIC TRANSFER — Final PIN / OTP Verification
// Form button: name="pin_submit" (for dom-transfer session)
// ─────────────────────────────────────────────────────────────────────────────
if (isset($_POST['pin_submit']) && !empty($_SESSION['dom-transfer'])) {

    $pin         = inputValidation($_POST['acct_pin'] ?? $_POST['pin'] ?? '');
    $oldPin      = inputValidation($row['acct_otp']);
    $acct_amount = $row['acct_balance'];
    $account_id  = inputValidation($_POST['account_id']);
    $amount      = inputValidation($_POST['amount']);
    $bank_name   = inputValidation($_POST['bank_name']);
    $acct_name   = inputValidation($_POST['acct_name']);
    $acct_number = inputValidation($_POST['acct_number']);
    $acct_type   = inputValidation($_POST['acct_type']);
    $acct_remarks = isset($_POST['acct_remarks']) ? inputValidation($_POST['acct_remarks']) : '';
    $trans_type  = isset($_POST['trans_type']) ? inputValidation($_POST['trans_type']) : 'domestic transfer';

    if (empty($pin)) {
        toast_alert('error', 'Please enter your OTP / PIN.');
    } elseif ($pin !== $oldPin) {
        toast_alert('error', 'Incorrect OTP / PIN entered. Please try again.');
    } elseif ($acct_amount < $amount) {
        toast_alert('error', 'Insufficient account balance.');
    } else {
        $aBalance = $acct_amount - $amount;

        // Deduct balance
        $stmt = $conn->prepare("UPDATE users SET acct_balance = :acct_balance WHERE id = :id");
        $stmt->execute([
            'acct_balance' => $aBalance,
            'id'           => $account_id
        ]);

        // Insert domestic transfer record
        $dom_status   = 0;
        $reference_id = generateTxnRef();

        $sql = "INSERT INTO domestic_transfer (amount,acct_id,refrence_id,bank_name,acct_name,acct_number,acct_type,acct_remarks,trans_type,dom_status)
                VALUES(:amount,:acct_id,:refrence_id,:bank_name,:acct_name,:acct_number,:acct_type,:acct_remarks,:trans_type,:dom_status)";
        $tranfered = $conn->prepare($sql);
        $tranfered->execute([
            'amount'      => $amount,
            'acct_id'     => $account_id,
            'refrence_id' => $reference_id,
            'bank_name'   => $bank_name,
            'acct_name'   => $acct_name,
            'acct_number' => $acct_number,
            'acct_type'   => $acct_type,
            'acct_remarks'=> $acct_remarks,
            'trans_type'  => $trans_type,
            'dom_status'  => $dom_status
        ]);

        session_start();
        $_SESSION['wire_transfer'] = $reference_id;
        unset($_SESSION['dom-transfer']);
        header("Location: ./success.php");
        exit;
    }
}