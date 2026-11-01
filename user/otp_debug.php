<?php
require_once('../session.php');
require_once('../include/config.php');
$conn = dbConnect();

if (empty($_SESSION['acct_no'])) { die('Not logged in'); }

$stmt = $conn->prepare("SELECT id, acct_no, acct_email, acct_otp FROM users WHERE acct_no = :acct_no");
$stmt->execute([':acct_no' => $_SESSION['acct_no']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

echo "<pre>";
echo "User ID:   " . $user['id'] . "\n";
echo "acct_otp:  " . var_export($user['acct_otp'], true) . "\n\n";

$test_otp = (string) random_int(100000, 999999);
echo "Test OTP: $test_otp\n";

$upd = $conn->prepare("UPDATE users SET acct_otp = :otp WHERE id = :id");
$result = $upd->execute(['otp' => $test_otp, 'id' => $user['id']]);
echo "UPDATE result: " . ($result ? "OK" : "FAIL") . " | rows: " . $upd->rowCount() . "\n";

$stmt2 = $conn->prepare("SELECT acct_otp FROM users WHERE id = :id");
$stmt2->execute(['id' => $user['id']]);
$check = $stmt2->fetch(PDO::FETCH_ASSOC);
echo "Read back: " . var_export($check['acct_otp'], true) . "\n\n";

$cols = $conn->query("SHOW COLUMNS FROM users LIKE 'acct_otp'")->fetchAll();
echo "Column def:\n"; print_r($cols);
echo "</pre>";
?>
