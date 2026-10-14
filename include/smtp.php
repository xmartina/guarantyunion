<?php
if (!defined('INCLUDE_PATH')) {
    define('INCLUDE_PATH', __DIR__ . '/');
}

// PHPMailer classes are loaded via vendor/autoload.php in userClass.php
// We only need the use statements if autoload hasn't been called yet.
// The /mailer/ folder is the fallback for direct includes.
if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
    require_once dirname(__DIR__) . '/mailer/Exception.php';
    require_once dirname(__DIR__) . '/mailer/PHPMailer.php';
    require_once dirname(__DIR__) . '/mailer/SMTP.php';
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

// ─────────────────────────────────────────────────────────────────────────────
// MESSAGE & EMAIL CLASS
// All SMTP credentials are pulled from include/config.php — update them there.
// ─────────────────────────────────────────────────────────────────────────────
class message {
    private $conn;

    public function send_mail($email, $message, $subject) {
        $mail = new PHPMailer(true);

        // Read SMTP settings from config constants (defined in include/config.php)
        $smtp_host      = defined('SMTP_HOST')      ? SMTP_HOST      : 'localhost';
        $smtp_port      = defined('SMTP_PORT')      ? SMTP_PORT      : 465;
        $smtp_user      = defined('SMTP_USER')      ? SMTP_USER      : (defined('WEB_EMAIL') ? WEB_EMAIL : '');
        $smtp_pass      = defined('SMTP_PASS')      ? SMTP_PASS      : '';
        $smtp_enc       = defined('SMTP_ENC')       ? SMTP_ENC       : 'ssl';
        $smtp_from_name = defined('SMTP_FROM_NAME') ? SMTP_FROM_NAME : (defined('WEB_TITLE') ? WEB_TITLE : 'Banking Portal');

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = $smtp_host;
            $mail->SMTPAuth   = true;
            $mail->Username   = $smtp_user;
            $mail->Password   = $smtp_pass;
            $mail->SMTPSecure = $smtp_enc;
            $mail->Port       = $smtp_port;

            // Recipients
            $mail->setFrom($smtp_user, $smtp_from_name);
            $mail->addAddress($email);
            $mail->addReplyTo($smtp_user, $smtp_from_name);

            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $message;
            $mail->AltBody = strip_tags($message);

            $mail->send();
            return true;
        } catch (\Exception $e) {
            error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
            return false;
        }
    }
}
