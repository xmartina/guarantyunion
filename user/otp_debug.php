<?php
session_start();
require_once('../include/config.php');
$conn = dbConnect();

echo "<pre style='font-family:monospace;font-size:14px;padding:20px;'>";

// Show session
echo "=== SESSION ===\n";
echo "acct_no in session: " . var_export($_SESSION['acct_no'] ?? null, true) . "\n\n";

if (empty($_SESSION['acct_no'])) {
    echo "WARNING: No acct_no in session.\n";
    echo "Try logging in first, then visit this page.\n\n";
    // Try to get any user to test the DB update
    $any = $conn->query("SELECT id, acct_no, acct_email, acct_otp FROM users LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    if ($any) {
        echo "Testing with first user found:\n";
        $user = $any;
    } else {
        echo "No users found in DB.\n"; exit;
    }
} else {
    $stmt = $conn->prepare("SELECT id, acct_no, acct_email, acct_otp FROM users WHERE acct_no = :acct_no");
    $stmt->execute([':acct_no' => $_SESSION['acct_no']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) { echo "User not found in DB for acct_no=" . $_SESSION['acct_no']; exit; }
}

echo "=== USER ===\n";
echo "id:       " . $user['id'] . "\n";
echo "acct_no:  " . $user['acct_no'] . "\n";
echo "email:    " . $user['acct_email'] . "\n";
echo "acct_otp: " . var_export($user['acct_otp'], true) . " (type: " . gettype($user['acct_otp']) . ")\n\n";

// Test the UPDATE
$test_otp = random_int(100000, 999999);
echo "=== OTP UPDATE TEST ===\n";
echo "Generated OTP: $test_otp\n";

$upd = $conn->prepare("UPDATE users SET acct_otp = :otp WHERE id = :id");
$ok  = $upd->execute(['otp' => $test_otp, 'id' => $user['id']]);
echo "execute() returned: " . var_export($ok, true) . "\n";
echo "rowCount():         " . $upd->rowCount() . "\n\n";

// Read back
$chk = $conn->prepare("SELECT acct_otp FROM users WHERE id = :id");
$chk->execute(['id' => $user['id']]);
$after = $chk->fetch(PDO::FETCH_ASSOC);
echo "=== READ BACK ===\n";
echo "acct_otp after update: " . var_export($after['acct_otp'], true) . " (type: " . gettype($after['acct_otp']) . ")\n\n";

// Show column def
echo "=== COLUMN DEFINITION ===\n";
$cols = $conn->query("SHOW COLUMNS FROM users LIKE 'acct_otp'")->fetchAll(PDO::FETCH_ASSOC);
print_r($cols);

echo "</pre>";
