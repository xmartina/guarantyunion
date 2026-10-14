<?php
include_once("./layout/header.php");

// Null-safe HTML output helper (avoids PHP 8.1+ deprecation warnings on NULL)
if (!function_exists('esc')) {
    function esc($value)
    {
        return htmlspecialchars((string)($value === null ? '' : $value), ENT_QUOTES, 'UTF-8');
    }
}

// Validate the user id BEFORE using it (prevents warnings + SQL injection)
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header("Location:./users.php");
    exit;
}

$sql = "SELECT * FROM users WHERE id = :id";
$data = $conn->prepare($sql);
$data->execute(['id' => $id]);
$row = $data->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    header("Location:./users.php");
    exit;
}

$billing  = ((string)($row['billing_code'] ?? '0') === '1') ? "ACTIVE" : "DEACTIVATE";
$transfer = ((string)($row['transfer'] ?? '1') === '1') ? "ACTIVE" : "DEACTIVATE";

$imgName  = isset($row['image']) ? $row['image'] : '';
$hasImg   = !empty($imgName) && $imgName !== 'null';
$initials = strtoupper(substr($row['firstname'] ?? 'U', 0, 1) . substr($row['lastname'] ?? '', 0, 1));

if (isset($_POST['upload_picture'])) {
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['image'];
        $path = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        $allowed = array('jpg', 'jpeg', 'png', 'gif', 'webp');

        if (in_array($path, $allowed, true)) {
            $folder = "../assets/profile/";
            if (!is_dir($folder)) {
                @mkdir($folder, 0777, true);
            }
            $n = preg_replace('/[^a-zA-Z0-9]/', '', (string)$row['acct_no']) . time() . '.' . $path;
            $destination = $folder . $n;

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $sql = "UPDATE users SET image = :image WHERE id = :acct_id";
                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    'image'   => $n,
                    'acct_id' => $id,
                ]);

                toast_alert("success", "Your Image Uploaded Successfully", "Thanks!");
                header("Location:./view_users.php?id=" . $id);
                exit;
            }
        }
        toast_alert('error', 'Invalid image. Allowed formats: jpg, jpeg, png, gif, webp');
    } else {
        toast_alert('error', 'Please choose a valid image file to upload');
    }
}

if (isset($_POST['profile_save'])) {
    $acct_no           = $_POST['acct_no'] ?? $row['acct_no'];
    $acct_type         = $_POST['acct_type'] ?? $row['acct_type'];
    $acct_email        = $_POST['acct_email'] ?? $row['acct_email'];
    $acct_dob          = $_POST['acct_dob'] ?? $row['acct_dob'];
    $acct_occupation   = $_POST['acct_occupation'] ?? $row['acct_occupation'];
    $acct_phone        = $_POST['acct_phone'] ?? $row['acct_phone'];
    $acct_gender       = $_POST['acct_gender'] ?? $row['acct_gender'];
    $marital_status    = $_POST['marital_status'] ?? $row['marital_status'];
    $acct_limit        = isset($_POST['acct_limit']) && $_POST['acct_limit'] !== '' ? $_POST['acct_limit'] : $row['acct_limit'];
    $acct_balance      = isset($_POST['acct_balance']) && $_POST['acct_balance'] !== '' ? $_POST['acct_balance'] : $row['acct_balance'];
    $acct_transfer_limit = isset($_POST['acct_transfer_limit']) && $_POST['acct_transfer_limit'] !== '' ? $_POST['acct_transfer_limit'] : $row['limit_remain'];

    // Use the posted values directly, falling back to the DB value when empty
    $acct_cot = isset($_POST['acct_cot']) && $_POST['acct_cot'] !== '' ? $_POST['acct_cot'] : $row['acct_cot'];
    $acct_tax = isset($_POST['acct_tax']) && $_POST['acct_tax'] !== '' ? $_POST['acct_tax'] : $row['acct_tax'];
    $acct_imf = isset($_POST['acct_imf']) && $_POST['acct_imf'] !== '' ? $_POST['acct_imf'] : $row['acct_imf'];
    $acct_otp = isset($_POST['acct_otp']) && $_POST['acct_otp'] !== '' ? $_POST['acct_otp'] : $row['acct_otp'];

    $sql = "UPDATE users SET acct_no=:acct_no, acct_type=:acct_type, acct_email=:acct_email, acct_dob=:acct_dob, acct_occupation=:acct_occupation, acct_phone=:acct_phone, acct_gender=:acct_gender, marital_status=:marital_status, acct_limit=:acct_limit, acct_otp=:acct_otp, acct_cot=:acct_cot, acct_tax=:acct_tax, acct_imf=:acct_imf, acct_balance=:acct_balance, limit_remain=:limit_remain WHERE id=:id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        'acct_no'          => $acct_no,
        'acct_type'        => $acct_type,
        'acct_email'       => $acct_email,
        'acct_dob'         => $acct_dob,
        'acct_occupation'  => $acct_occupation,
        'acct_phone'       => $acct_phone,
        'acct_gender'      => $acct_gender,
        'acct_tax'         => $acct_tax,
        'acct_otp'         => $acct_otp,
        'acct_cot'         => $acct_cot,
        'acct_imf'         => $acct_imf,
        'marital_status'   => $marital_status,
        'acct_limit'       => $acct_limit,
        'acct_balance'     => $acct_balance,
        'limit_remain'     => $acct_transfer_limit,
        'id'               => $id,
    ]);

    toast_alert('success', 'Account updated successfully', 'Approved');
    header("Location:./view_users.php?id=" . $id);
    exit;
}

if (isset($_POST['status_delete'])) {
    $sql = "DELETE FROM users WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['id' => $id]);

    toast_alert('success', 'Account Deleted Successfully');
    header("Location:./users.php");
    exit;
}

if (isset($_POST['change_pin'])) {
    $new_pin     = trim((string)($_POST['new_pin'] ?? ''));
    $confirm_pin = trim((string)($_POST['confirm_pin'] ?? ''));

    if ($new_pin === '' || !preg_match('/^[0-9]{4}$/', $new_pin)) {
        toast_alert('error', 'Pin must be exactly 4 digits');
    } elseif ($new_pin !== $confirm_pin) {
        toast_alert('error', 'Confirm Pin not Matched');
    } else {
        $sql2 = "UPDATE users SET acct_pin=:acct_pin WHERE id =:acct_id";
        $passwordUpdate = $conn->prepare($sql2);
        $passwordUpdate->execute([
            'acct_pin' => $new_pin,
            'acct_id'  => $id,
        ]);

        toast_alert('success', 'Account Pin Change Successfully', 'Approved');
        header("Location:./users.php");
        exit;
    }
}

if (isset($_POST['change_password'])) {
    $new_password     = (string)($_POST['new_password'] ?? '');
    $confirm_password = (string)($_POST['confirm_password'] ?? '');

    if ($new_password === '' || strlen($new_password) < 6) {
        toast_alert('error', 'Password must be at least 6 characters');
    } elseif ($new_password !== $confirm_password) {
        toast_alert("error", "Confirm Password not matched");
    } else {
        $new_password2 = password_hash($new_password, PASSWORD_BCRYPT);
        $sql2 = "UPDATE users SET acct_password=:acct_password WHERE id =:acct_id";
        $passwordUpdate = $conn->prepare($sql2);
        $passwordUpdate->execute([
            'acct_password' => $new_password2,
            'acct_id'       => $id,
        ]);

        toast_alert('success', 'Your Password Change Successfully !', 'Approved');
        header("Location:./view_users.php?id=" . $id);
        exit;
    }
}

if (isset($_POST['status_submit'])) {
    $acct_status = $_POST['acct_status'] ?? $row['acct_status'];

    $sql = "UPDATE users SET acct_status=:acct_status WHERE id =:acct_id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        'acct_status' => $acct_status,
        'acct_id'     => $id,
    ]);

    header("Location:./users.php");
    exit;
}

if (isset($_POST['billing_code'])) {
    $billing_type = $_POST['billing_type'] ?? '0';
    $type = ($billing_type == '1') ? "Active" : "Deactivate";

    $sql2 = "UPDATE users SET billing_code=:billing_code WHERE id=:acct_id";
    $stmt = $conn->prepare($sql2);
    $stmt->execute([
        'billing_code' => $billing_type,
        'acct_id'      => $id,
    ]);

    toast_alert('success', 'Billing Code Successfully ' . $type, 'success');
    header("Location:./users.php");
    exit;
}

if (isset($_POST['transfer'])) {
    $transfer_type = $_POST['transfer_type'] ?? '0';
    $type = ($transfer_type == '1') ? "Active" : "Deactivate";

    $sql2 = "UPDATE users SET transfer=:transfer WHERE id=:acct_id";
    $stmt = $conn->prepare($sql2);
    $stmt->execute([
        'transfer' => $transfer_type,
        'acct_id'  => $id,
    ]);

    toast_alert('success', 'Transfer Status Successfully Changed ' . $type, 'success');
    header("Location:./users.php");
    exit;
}

if (isset($_POST['update_kyc_status'])) {
    $newKycStatus = $_POST['kyc_status'] ?? 'unsubmitted';
    $kycNotes = trim($_POST['kyc_notes'] ?? '');

    $sql = "UPDATE users SET kyc_status=:kstatus, kyc_notes=:knotes, kyc_reviewed_at=NOW() WHERE id=:id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':kstatus' => $newKycStatus,
        ':knotes'  => $kycNotes !== '' ? $kycNotes : NULL,
        ':id'      => $id
    ]);

    // Also sync latest record in kyc_applications if present
    try {
        $kApp = $conn->prepare("UPDATE kyc_applications SET status=:kstatus, admin_remark=:remark, reviewed_at=NOW() WHERE user_id=:uid ORDER BY id DESC LIMIT 1");
        $kApp->execute([
            ':kstatus' => $newKycStatus,
            ':remark'  => $kycNotes !== '' ? $kycNotes : NULL,
            ':uid'     => $id
        ]);
    } catch (Exception $e) {}

    // Send email alert to customer
    try {
        if (!empty($row['acct_email'])) {
            $customerName = esc($row['firstname'] . ' ' . $row['lastname']);
            if ($newKycStatus === 'approved') {
                $subj = "[APPROVED] Identity Verification (KYC) Approved - " . ($pageTitle ?? WEB_TITLE);
                $body = "<p>Dear {$customerName},</p><p>Your Identity Verification has been approved. You now have full transfer access.</p>";
            } elseif ($newKycStatus === 'rejected') {
                $subj = "[ACTION REQUIRED] Identity Verification Update - " . ($pageTitle ?? WEB_TITLE);
                $body = "<p>Dear {$customerName},</p><p>Your verification was not approved. Reason: " . htmlspecialchars($kycNotes) . "</p><p>Please log in to re-submit clear documents.</p>";
            }
            if (isset($body) && isset($email_message) && is_object($email_message)) {
                $email_message->send_mail($row['acct_email'], $body, $subj);
            }
        }
    } catch (Exception $e) {}

    toast_alert('success', 'User KYC status updated to ' . strtoupper($newKycStatus), 'KYC Updated');
    header("Location:./view_users.php?id=" . $id);
    exit;
}

?>
<!--  BEGIN CONTENT AREA  -->
<div id="content" class="main-content">
    <div class="layout-px-spacing">
        <div class="account-settings-container layout-top-spacing">

            <div class="account-content">
                <div class="scrollspy-example" data-spy="scroll" data-target="#account-settings-scroll" data-offset="-100">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 layout-spacing">

                            <div class="row">
                                <div class="col-xl-2 col-lg-12 col-md-4 text-center">
                                    <!-- Profile Picture Area -->
                                    <div class="avatar-wrapper mb-3">
                                        <?php if ($hasImg): ?>
                                            <img src="../assets/profile/<?= esc($imgName) ?>" class="profile-img" alt="User Avatar" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                            <div class="profile-initials" style="display:none;"><?= esc($initials) ?></div>
                                        <?php else: ?>
                                            <div class="profile-initials"><?= esc($initials) ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <form method="POST" enctype="multipart/form-data">
                                        <input type="file" name="image" accept="image/*" class="form-control mb-2">
                                        <button type="submit" name="upload_picture" class="btn btn-primary btn-block">
                                            <i class="fas fa-upload"></i> Upload Picture
                                        </button>
                                    </form>
                                </div>

                                <div class="col-xl-10 col-lg-12 col-md-8 mt-md-0 mt-4">
                                    <form id="general-info" class="section general-info" method="POST">
                                        <div class="info">
                                            <h6 class="">General Information</h6>
                                            <div class="row">
                                                <div class="col-lg-12 mx-auto">
                                                    <div class="form">
                                                        <div class="row">
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="acct_no">Account Number</label>
                                                                    <input type="text" class="form-control mb-4" id="acct_no" placeholder="Enter Account Number" value="<?= esc($row['acct_no'] ?? '') ?>" name="acct_no" required>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="acct_type">Account Type</label>
                                                                    <select name="acct_type" id="acct_type" class="form-control basic" required>
                                                                        <option value="<?= esc($row['acct_type'] ?? '') ?>"><?= esc($row['acct_type'] ?? '') ?></option>
                                                                        <option value="Savings">Savings Account</option>
                                                                        <option value="Current">Current Account</option>
                                                                        <option value="Checking">Checking Account</option>
                                                                        <option value="Fixed Deposit">Fixed Deposit</option>
                                                                        <option value="Non Resident">Non Resident Account</option>
                                                                        <option value="Online Banking">Online Banking</option>
                                                                        <option value="Domicilary Account">Domicilary Account</option>
                                                                        <option value="Joint Account">Joint Account</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="acct_email">Email Address</label>
                                                                    <input type="email" class="form-control mb-4" id="acct_email" placeholder="Enter Email Address" value="<?= esc($row['acct_email'] ?? '') ?>" name="acct_email" required>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="acct_dob">Date Of Birth</label>
                                                                    <input type="date" class="form-control mb-4" id="acct_dob" placeholder="Select Date of Birth" value="<?= esc($row['acct_dob'] ?? '') ?>" name="acct_dob">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="acct_occupation">Occupation</label>
                                                                    <input type="text" class="form-control mb-4" id="acct_occupation" placeholder="Enter Occupation" value="<?= esc($row['acct_occupation'] ?? '') ?>" name="acct_occupation">
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="acct_phone">Phone Number</label>
                                                                    <input type="text" class="form-control mb-4" id="acct_phone" placeholder="Enter Phone Number" value="<?= esc($row['acct_phone'] ?? '') ?>" name="acct_phone">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="acct_otp">Transaction PIN Code (OTP)</label>
                                                                    <input type="text" class="form-control mb-4" id="acct_otp" placeholder="Enter Transaction PIN" value="<?= esc($row['acct_otp'] ?? '') ?>" name="acct_otp">
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="acct_cot">COT Code</label>
                                                                    <input type="text" class="form-control mb-4" id="acct_cot" placeholder="Enter COT Code" value="<?= esc($row['acct_cot'] ?? '') ?>" name="acct_cot">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="acct_imf">IMF Code</label>
                                                                    <input type="text" class="form-control mb-4" id="acct_imf" placeholder="Enter IMF Code" value="<?= esc($row['acct_imf'] ?? '') ?>" name="acct_imf">
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="acct_transfer_limit">Transfer Limit Remaining</label>
                                                                    <input type="text" class="form-control mb-4" id="acct_transfer_limit" placeholder="Enter Transfer Limit" value="<?= esc($row['limit_remain'] ?? '') ?>" name="acct_transfer_limit">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="acct_gender">Gender</label>
                                                                    <select name="acct_gender" id="acct_gender" class="form-control basic">
                                                                        <option value="<?= esc($row['acct_gender'] ?? '') ?>"><?= esc(ucfirst((string)($row['acct_gender'] ?? ''))) ?></option>
                                                                        <option value="male">Male</option>
                                                                        <option value="female">Female</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="marital_status">Marital Status</label>
                                                                    <input type="text" class="form-control mb-4 text-capitalize" id="marital_status" placeholder="Enter Marital Status" value="<?= esc($row['marital_status'] ?? '') ?>" name="marital_status">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="acct_balance">Account Balance</label>
                                                                            <input type="text" class="form-control mb-4" id="acct_balance" name="acct_balance" placeholder="Enter Account Balance" value="<?= esc($row['acct_balance'] ?? '') ?>">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-8">
                                                                        <div class="form-group">
                                                                            <label for="acct_limit">Account Limit</label>
                                                                            <input type="text" class="form-control mb-4" id="acct_limit" name="acct_limit" placeholder="Enter Account Limit" value="<?= esc($row['acct_limit'] ?? '') ?>">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="acct_tax">TAX Code</label>
                                                                    <input type="text" class="form-control mb-4" id="acct_tax" placeholder="Enter TAX Code" value="<?= esc($row['acct_tax'] ?? '') ?>" name="acct_tax">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <button type="submit" class="btn btn-primary" name="profile_save"><i class="fas fa-save"></i> Save Changes</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        </div>

                        <div class="col-xl-12 col-lg-12 col-md-12 layout-spacing">
                            <div class="row">
                                <div class="col-xl-12">
                                    <h5 class="mb-3">Account Status, Billing Code &amp; Transfer Settings</h5>
                                </div>

                                <div class="col-md-4 mx-auto">
                                    <form class="section about" method="post">
                                        <div class="info">
                                            <div class="form-group">
                                                <button type="button" class="btn btn-danger mb-4 disabled col-md-12">CURRENT STATUS: <b><?= strtoupper(esc($row['acct_status'] ?? '')) ?></b></button>
                                                <label for="acct_status">Select Account Status</label>
                                                <select name="acct_status" id="acct_status" class="form-control basic" required>
                                                    <option value="">-- Select Status --</option>
                                                    <option value="active" <?= ($row['acct_status'] ?? '') == 'active' ? 'selected' : '' ?>>ACTIVE</option>
                                                    <option value="hold" <?= ($row['acct_status'] ?? '') == 'hold' ? 'selected' : '' ?>>HOLD</option>
                                                </select>
                                            </div>
                                            <div class="text-center mb-3">
                                                <button type="submit" class="btn btn-primary" name="status_submit"><i class="fas fa-check-circle"></i> Update Status</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="col-md-4 mx-auto">
                                    <form class="section about" method="post">
                                        <div class="info">
                                            <div class="form-group">
                                                <button type="button" class="btn btn-danger mb-4 disabled col-md-12">BILLING CODE: <b><?= esc($billing) ?></b></button>
                                                <label for="billing_type">Select Billing Code Status</label>
                                                <select name="billing_type" id="billing_type" class="form-control basic" required>
                                                    <option value="">-- Select Billing Status --</option>
                                                    <option value="1" <?= ($row['billing_code'] ?? '') == 1 ? 'selected' : '' ?>>ACTIVE</option>
                                                    <option value="0" <?= ($row['billing_code'] ?? '') == 0 ? 'selected' : '' ?>>DEACTIVATE</option>
                                                </select>
                                            </div>
                                            <div class="text-center">
                                                <button type="submit" class="btn btn-primary" name="billing_code"><i class="fas fa-receipt"></i> Update Billing Code</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="col-md-4 mx-auto">
                                    <form class="section about" method="post">
                                        <div class="info">
                                            <div class="form-group">
                                                <button type="button" class="btn btn-danger mb-4 disabled col-md-12">TRANSFER STATUS: <b><?= esc($transfer) ?></b></button>
                                                <label for="transfer_type">Select Transfer Status</label>
                                                <select name="transfer_type" id="transfer_type" class="form-control basic" required>
                                                    <option value="">-- Select Transfer Status --</option>
                                                    <option value="1" <?= ($row['transfer'] ?? '') == 1 ? 'selected' : '' ?>>ACTIVE</option>
                                                    <option value="0" <?= ($row['transfer'] ?? '') == 0 ? 'selected' : '' ?>>DEACTIVATE</option>
                                                </select>
                                            </div>
                                            <div class="text-center">
                                                <button type="submit" class="btn btn-primary" name="transfer"><i class="fas fa-exchange-alt"></i> Update Transfer Status</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <!-- KYC Identity Verification Management Panel -->
                                <div class="col-xl-12 mt-4">
                                    <div class="card" style="border:1.5px solid #104042; border-radius:12px; overflow:hidden; box-shadow:0 6px 18px rgba(16,64,66,0.08);">
                                        <div class="card-header d-flex justify-content-between align-items-center" style="background:#104042; color:#fff;">
                                            <h5 class="m-0 text-white"><i class="fas fa-id-card" style="color:#afff1a;"></i> Identity Verification (KYC) Dossier</h5>
                                            <?php 
                                            $uKyc = strtolower($row['kyc_status'] ?? 'unsubmitted');
                                            if ($uKyc === 'approved'):
                                            ?>
                                                <span class="badge badge-success px-3 py-1" style="font-size:13px;"><i class="fas fa-check-circle"></i> VERIFIED &amp; APPROVED</span>
                                            <?php elseif ($uKyc === 'pending'): ?>
                                                <span class="badge badge-warning px-3 py-1" style="font-size:13px;"><i class="fas fa-clock"></i> PENDING COMPLIANCE REVIEW</span>
                                            <?php elseif ($uKyc === 'rejected'): ?>
                                                <span class="badge badge-danger px-3 py-1" style="font-size:13px;"><i class="fas fa-times-circle"></i> REJECTED / ACTION NEEDED</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary px-3 py-1" style="font-size:13px;"><i class="fas fa-circle-exclamation"></i> NOT SUBMITTED</span>
                                            <?php endif; ?>
                                        </div>

                                        <div class="card-body p-4" style="background:#fff;">
                                            <div class="row mb-4">
                                                <div class="col-md-3 mb-2">
                                                    <span class="text-muted d-block" style="font-size:12px; text-transform:uppercase; font-weight:700;">SSN / Tax Identification:</span>
                                                    <strong style="font-size:16px; font-family:monospace; color:#104042;"><?= !empty($row['ssn']) && $row['ssn'] !== '0' && $row['ssn'] !== 'null' ? esc($row['ssn']) : 'Not Provided' ?></strong>
                                                </div>
                                                <div class="col-md-3 mb-2">
                                                    <span class="text-muted d-block" style="font-size:12px; text-transform:uppercase; font-weight:700;">Submitted Date:</span>
                                                    <strong><?= !empty($row['kyc_submitted_at']) ? date('M d, Y h:i A', strtotime($row['kyc_submitted_at'])) : 'N/A' ?></strong>
                                                </div>
                                                <div class="col-md-3 mb-2">
                                                    <span class="text-muted d-block" style="font-size:12px; text-transform:uppercase; font-weight:700;">Reviewed Date:</span>
                                                    <strong><?= !empty($row['kyc_reviewed_at']) ? date('M d, Y h:i A', strtotime($row['kyc_reviewed_at'])) : 'N/A' ?></strong>
                                                </div>
                                                <div class="col-md-3 mb-2">
                                                    <a href="./kyc.php" class="btn btn-outline-primary btn-sm btn-block mt-2">
                                                        <i class="fas fa-list"></i> View All KYC Queue
                                                    </a>
                                                </div>
                                            </div>

                                            <!-- Document Thumbnails -->
                                            <div class="row mb-4">
                                                <!-- Front ID -->
                                                <div class="col-md-4 mb-3">
                                                    <div style="border:1px solid #cbd5e1; border-radius:10px; padding:12px; background:#f8fafc; text-align:center;">
                                                        <strong class="d-block mb-2" style="font-size:13px; color:#104042;"><i class="fas fa-id-card"></i> ID Card (Front)</strong>
                                                        <?php if(!empty($row['frontID']) && $row['frontID'] !== 'null'): ?>
                                                            <a href="../assets/idcard/<?= esc($row['frontID']) ?>" target="_blank">
                                                                <img src="../assets/idcard/<?= esc($row['frontID']) ?>" alt="Front ID" style="max-height:160px; max-width:100%; border-radius:6px; object-fit:contain; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                                                            </a>
                                                            <div class="mt-2"><small><a href="../assets/idcard/<?= esc($row['frontID']) ?>" target="_blank" class="text-primary font-weight-bold">View Full Size &rarr;</a></small></div>
                                                        <?php else: ?>
                                                            <p class="text-muted py-4 mb-0" style="font-size:13px;">No front ID uploaded</p>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>

                                                <!-- Back ID -->
                                                <div class="col-md-4 mb-3">
                                                    <div style="border:1px solid #cbd5e1; border-radius:10px; padding:12px; background:#f8fafc; text-align:center;">
                                                        <strong class="d-block mb-2" style="font-size:13px; color:#104042;"><i class="fas fa-id-card"></i> ID Card (Back)</strong>
                                                        <?php if(!empty($row['backID']) && $row['backID'] !== 'null'): ?>
                                                            <a href="../assets/idcard/<?= esc($row['backID']) ?>" target="_blank">
                                                                <img src="../assets/idcard/<?= esc($row['backID']) ?>" alt="Back ID" style="max-height:160px; max-width:100%; border-radius:6px; object-fit:contain; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                                                            </a>
                                                            <div class="mt-2"><small><a href="../assets/idcard/<?= esc($row['backID']) ?>" target="_blank" class="text-primary font-weight-bold">View Full Size &rarr;</a></small></div>
                                                        <?php else: ?>
                                                            <p class="text-muted py-4 mb-0" style="font-size:13px;">No back ID uploaded</p>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>

                                                <!-- Live Selfie -->
                                                <div class="col-md-4 mb-3">
                                                    <div style="border:1px solid #cbd5e1; border-radius:10px; padding:12px; background:#f8fafc; text-align:center;">
                                                        <strong class="d-block mb-2" style="font-size:13px; color:#104042;"><i class="fas fa-camera"></i> Live Passport Photo / Selfie</strong>
                                                        <?php 
                                                        $selfieFile = !empty($row['image']) && $row['image'] !== 'null' ? $row['image'] : '';
                                                        $selfiePath = file_exists("../assets/idcard/" . $selfieFile) ? "../assets/idcard/" . $selfieFile : "../assets/profile/" . $selfieFile;
                                                        ?>
                                                        <?php if(!empty($selfieFile)): ?>
                                                            <a href="<?= esc($selfiePath) ?>" target="_blank">
                                                                <img src="<?= esc($selfiePath) ?>" alt="Selfie" style="max-height:160px; max-width:100%; border-radius:6px; object-fit:contain; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                                                            </a>
                                                            <div class="mt-2"><small><a href="<?= esc($selfiePath) ?>" target="_blank" class="text-primary font-weight-bold">View Full Size &rarr;</a></small></div>
                                                        <?php else: ?>
                                                            <p class="text-muted py-4 mb-0" style="font-size:13px;">No selfie uploaded</p>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Manual Approval / Rejection Controls -->
                                            <form method="POST" style="background:#f1f5f9; padding:20px; border-radius:10px; border:1px solid #e2e8f0;">
                                                <h6 style="font-weight:800; color:#104042; margin-bottom:14px;"><i class="fas fa-gavel"></i> Manual Compliance Decision</h6>
                                                <div class="row align-items-end">
                                                    <div class="col-md-4 mb-2">
                                                        <label for="kyc_status" style="font-size:13px; font-weight:700;">Set KYC Verification Status:</label>
                                                        <select name="kyc_status" id="kyc_status" class="form-control" required>
                                                            <option value="approved" <?= ($row['kyc_status'] ?? '') === 'approved' ? 'selected' : '' ?>>APPROVED (Enable Transfers)</option>
                                                            <option value="pending" <?= ($row['kyc_status'] ?? '') === 'pending' ? 'selected' : '' ?>>PENDING (Under Review)</option>
                                                            <option value="rejected" <?= ($row['kyc_status'] ?? '') === 'rejected' ? 'selected' : '' ?>>REJECTED (Require Re-submission)</option>
                                                            <option value="unsubmitted" <?= ($row['kyc_status'] ?? '') === 'unsubmitted' || empty($row['kyc_status']) ? 'selected' : '' ?>>UNSUBMITTED</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-5 mb-2">
                                                        <label for="kyc_notes" style="font-size:13px; font-weight:700;">Officer Remark / Feedback:</label>
                                                        <input type="text" name="kyc_notes" id="kyc_notes" class="form-control" placeholder="Optional notes or rejection reason" value="<?= esc($row['kyc_notes'] ?? '') ?>">
                                                    </div>
                                                    <div class="col-md-3 mb-2">
                                                        <button type="submit" name="update_kyc_status" class="btn btn-primary btn-block" style="padding:10px;">
                                                            <i class="fas fa-save"></i> Save Decision
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-xl-6 col-lg-6 col-md-6 layout-spacing">
                            <form class="section about" method="post">
                                <div class="info">
                                    <h5 class="">Change Password</h5>
                                    <div class="row">
                                        <div class="col-md-11 mx-auto">
                                            <div class="form-group">
                                                <label for="new_password">New Password</label>
                                                <input type="password" class="form-control mb-4" id="new_password" name="new_password" placeholder="Enter New Password" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="confirm_password">Confirm Password</label>
                                                <input type="password" class="form-control mb-4" id="confirm_password" name="confirm_password" placeholder="Re-enter New Password" required>
                                            </div>

                                            <div class="form-group">
                                                <button type="submit" class="btn btn-primary" name="change_password"><i class="fas fa-lock"></i> Change Password</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 layout-spacing">
                            <form class="section about" method="post" autocomplete="off">
                                <div class="info">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h5 class="">Change Pin</h5>
                                        </div>
                                        <div class="col-md-6">
                                            <button type="button" class="btn btn-danger text-center col-md-12 disabled">Current Pin: <?= esc($row['acct_pin'] ?? '') ?></button>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-11 mx-auto">
                                            <div class="form-group">
                                                <label for="new_pin">New Pin</label>
                                                <input type="password" class="form-control mb-4" id="new_pin" name="new_pin" placeholder="Enter New 4-Digit Pin" maxlength="4" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="confirm_pin">Confirm Pin</label>
                                                <input type="password" class="form-control mb-4" id="confirm_pin" name="confirm_pin" placeholder="Re-enter New Pin" maxlength="4" required>
                                            </div>
                                            <div class="form-group">
                                                <button type="submit" class="btn btn-primary" name="change_pin"><i class="fas fa-key"></i> Change Pin</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            <!-- Separate Delete User Form -->
                            <form class="section about mt-3" method="POST" onsubmit="return confirm('Are you sure you want to DELETE this user? This action cannot be undone!');">
                                <div class="info">
                                    <div class="row">
                                        <div class="col-md-11 mx-auto">
                                            <div class="form-group">
                                                <h6 class="text-danger">Danger Zone</h6>
                                                <button type="submit" class="btn btn-danger" name="status_delete"><i class="fas fa-trash-alt"></i> Delete User Permanently</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>




                    </div>
                </div>
            </div>


            <style>
                .avatar-wrapper {
                    width: 130px;
                    height: 130px;
                    margin: 0 auto;
                    border-radius: 50%;
                    overflow: hidden;
                    border: 3px solid #C3F63C;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: #072615;
                }
                .avatar-wrapper .profile-img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                }
                .avatar-wrapper .profile-initials {
                    width: 100%;
                    height: 100%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 2.4rem;
                    font-weight: 800;
                    color: #C3F63C;
                }
            </style>

            <?php
include_once("./layout/footer.php");
?>
