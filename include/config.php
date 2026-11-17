<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
define("WEB_TITLE","Luminous Capital PLC"); // Change Bank Name
define("WEB_URL","https://luminouscapitalplc.com"); // Change No "/" Ending splash
define("WEB_EMAIL","info@luminouscapitalplc.com"); // Change Your Website Email

if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__) . '/');
}
if (!defined('INCLUDE_PATH')) {
    define('INCLUDE_PATH', __DIR__ . '/');
}
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', BASE_PATH);
}

$web_url = WEB_URL;
$siteLink = WEB_URL;
$siteName = WEB_TITLE;
$siteEmail = WEB_EMAIL;
$siteTagline = "Secured Banking & Finance";
$siteLogo = WEB_URL . "/assets/img/logo.png";
$siteLogoDark = WEB_URL . "/assets/img/logo-dark.png";
$siteFavicon = WEB_URL . "/assets/img/favicon.png";
$sitePhone = "";
$siteAddress = "";

// ─────────────────────────────────────────────────────────────────────────────
// SMTP EMAIL SETTINGS — update these values to match your mail server / host
// ─────────────────────────────────────────────────────────────────────────────
define("SMTP_HOST", "mail.luminouscapitalplc.com");   // Your SMTP host / mail server
define("SMTP_PORT", 587);                          // Port: 465 (SSL) | 587 (TLS)
define("SMTP_USER", "info@luminouscapitalplc.com");    // SMTP login username / email
define("SMTP_PASS", "mYbnkPass@874G4");    // SMTP password — keep this private
define("SMTP_ENC",  "tls");                        // Encryption: "ssl" or "tls"
define("SMTP_FROM_NAME", WEB_TITLE);               // Sender display name (uses site name)

// ─────────────────────────────────────────────────────────────────────────────
// GOOGLE reCAPTCHA v2 KEYS
// Get your free keys at: https://www.google.com/recaptcha/admin/create
// Choose "reCAPTCHA v2 → I'm not a robot"
// ─────────────────────────────────────────────────────────────────────────────
define("RECAPTCHA_SITE_KEY",   "6LeLFiMuAAAAAKNQfyJcKjbFttNIpmLZWHGPyg9y");   // Public site key  (used in HTML)
define("RECAPTCHA_SECRET_KEY", "6LeLFiMuAAAAABD5sMH6R2toCuFP9j1BQnePduV2"); // Private secret key (used server-side)



// support_plugin() and translator_script() are defined as functions here
// so they can be called explicitly from page templates (header/footer).
// Do NOT auto-call them from config.php — they output HTML.
function support_plugin(){
    require_once INCLUDE_PATH . 'support_plugin.php';
}

function translator_script(){
    require_once INCLUDE_PATH . 'translator_script.php';
}


// NOTE: support_plugin() and translator_script() output HTML widgets.
// Call them ONLY from within page templates (e.g., in header/footer layouts),
// NOT here in config — calling them here corrupts HTTP headers and causes
// "headers already sent" errors on pages that do redirects.
// Example usage in a template: [php] if(function_exists('support_plugin')) support_plugin(); [/php]


function dbConnect(){
    $servername = "localhost";
    $username = "norwegia_luminouscapitalplc";//DATABASE USERNAME
    $password = "luminouscapitalplc";//DATABASE PASSWORD
    $database = "norwegia_luminouscapitalplc";//DATABASE NAME
    $dns = "mysql:host=$servername;dbname=$database";

    try {
        $conn = new PDO($dns, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        return $conn;
    } catch(PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
}
//return dbConnect();

function inputValidation($value): string
{
    return trim(htmlspecialchars(htmlentities($value)));
}
