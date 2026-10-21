<?php
$pageName = "Edit Account";
include_once("layouts/header.php");
$acct_id = userDetails('id');

if (!$_SESSION['acct_no']) {
    header("location:../member-portal.php");
    die;
}

// Avatar upload
if(isset($_POST['upload_picture'])){
    if (isset($_FILES['image']) && !empty($_FILES['image']['name'])) {
        $file = $_FILES['image'];
        $name = $file['name'];
        $path = pathinfo($name, PATHINFO_EXTENSION);
        $allowed = array('jpg', 'png', 'jpeg');

        if(in_array(strtolower($path), $allowed)) {
            $folder = "../assets/profile/";
            $cleanName = preg_replace("/[^a-zA-Z0-9.]/", "", $name);
            $n = time() . '_' . $cleanName;
            $destination = $folder . $n;

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $sql = "UPDATE users SET image=:image WHERE id =:id";
                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    'image' => $n,
                    'id' => $user_id
                ]);

                toast_alert("success", "Profile picture updated successfully.", "Updated");
                echo "<script>window.location.href = window.location.pathname;</script>";
            } else {
                toast_alert("error", "Failed to save uploaded image.");
            }
        } else {
            toast_alert("error", "Invalid image format. Only JPG, PNG, and JPEG allowed.");
        }
    }
}

// Change Password
if(isset($_POST['change_password'])) {
    $old_password = inputValidation($_POST['old_password']);
    $new_password = inputValidation($_POST['new_password']);
    $confirm_password = inputValidation($_POST['confirm_password']);

    if (empty($old_password)) {
        notify_alert('Enter Old Password', 'danger', '2000', 'Close');
    } elseif(empty($new_password) || empty($confirm_password)) {
        notify_alert('Enter New Password & Confirm Password', 'danger', '2000', 'Close');
    } else {
        $verification = password_verify($old_password, $row['acct_password']);

        if ($verification === false) {
            toast_alert("error", "Incorrect current password");
        } else if ($new_password !== $confirm_password) {
            toast_alert("error", "New passwords do not match");
        } else if ($new_password === $old_password) {
            toast_alert('error', 'New password must be different from current password');
        } else {
            $new_password2 = password_hash((string)$new_password, PASSWORD_BCRYPT);
            $sql2 = "UPDATE users SET acct_password=:acct_password WHERE id =:id";
            $passwordUpdate = $conn->prepare($sql2);
            $passwordUpdate->execute([
                'acct_password' => $new_password2,
                'id' => $user_id
            ]);

            $full_name = $user['firstname']. " ". $user['lastname'];
            $APP_NAME = WEB_TITLE;
            $APP_EMAIL = WEB_EMAIL;
            $user_email = $user['acct_email'];

            $message = $sendMail->PassChange($full_name, $APP_EMAIL, $APP_NAME);
            $subject = "[SECURITY ALERT] Password Changed - " . $APP_NAME;
            $email_message->send_mail($user_email, $message, $subject);
            $email_message->send_mail(WEB_EMAIL, $message, $subject);

            toast_alert('success', 'Your password has been changed successfully.', 'Updated');
        }
    }
}

// Change PIN
if(isset($_POST['change_pin'])) {
    $current_pin = inputValidation($_POST['current_pin']);
    $new_pin = inputValidation($_POST['new_pin']);
    $confirm_pin = inputValidation($_POST['confirm_pin']);

    if(empty($current_pin) || empty($new_pin) || empty($confirm_pin)) {
        toast_alert('error', 'All PIN fields are required');
    } elseif($current_pin !== $row['acct_pin']) {
        toast_alert('error', 'Current transaction PIN is incorrect');
    } elseif($new_pin !== $confirm_pin) {
        toast_alert('error', 'New PIN and Confirmation PIN do not match');
    } else {
        $sqlPin = "UPDATE users SET acct_pin=:acct_pin WHERE id =:id";
        $pinUpdate = $conn->prepare($sqlPin);
        $pinUpdate->execute([
            'acct_pin' => $new_pin,
            'id' => $user_id
        ]);

        toast_alert('success', 'Your transaction PIN has been successfully changed.', 'Updated');
    }
}
?>

<div id="content" class="main-content">
    <div class="layout-px-spacing">

        <!-- Page Header -->
        <div class="page-header-box">
            <div class="page-title">
                <h1>Edit Profile & Security Credentials</h1>
                <p>Update your display photo, change account login password, and update your transfer authorization PIN.</p>
            </div>
            <div>
                <a href="./profile.php" class="btn-secondary" style="background: #fff; color: var(--primary); border: 1.5px solid rgba(16, 64, 66, 0.2); padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fas fa-arrow-left"></i> View Profile
                </a>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1.6fr; gap: 30px;" id="edit-profile-grid">
            <!-- Left: Avatar Upload Card & Read-only Info -->
            <div style="display: flex; flex-direction: column; gap: 24px;">
                <!-- Avatar Card -->
                <div style="background: #fff; border-radius: 20px; padding: 30px; box-shadow: 0 6px 25px rgba(16, 64, 66, 0.07); border: 1px solid rgba(16, 64, 66, 0.08); text-align: center;">
                    <div style="position: relative; width: 130px; height: 130px; margin: 0 auto 16px; cursor: pointer;" onclick="document.getElementById('avatar-file-input').click()">
                        <div style="width: 100%; height: 100%; border-radius: 50%; overflow: hidden; border: 4px solid var(--accent); background: linear-gradient(135deg, var(--primary) 0%, #0d3436 100%); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 48px; font-weight: 700; box-shadow: 0 8px 24px rgba(16, 64, 66, 0.15);">
                            <?php if(!empty($row['image'])): ?>
                                <img src="../assets/profile/<?= htmlspecialchars($row['image']) ?>" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <?= strtoupper(substr($fullName, 0, 1)) ?>
                            <?php endif; ?>
                        </div>
                        <div style="position: absolute; bottom: 0; right: 0; background: var(--primary); color: var(--accent); width: 38px; height: 38px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.15);">
                            <i class="fas fa-camera" style="font-size: 14px;"></i>
                        </div>
                    </div>

                    <h3 style="font-size: 18px; font-weight: 800; color: var(--primary); margin: 0 0 4px;"><?= $fullName ?></h3>
                    <p style="font-size: 13px; color: var(--text-muted); margin: 0 0 16px;">Click photo to upload new avatar (PNG/JPG, max 5MB)</p>

                    <form method="POST" enctype="multipart/form-data" id="avatarForm" style="display: none;">
                        <input type="file" name="image" id="avatar-file-input" accept="image/*" onchange="document.getElementById('avatar-submit-btn').click()">
                        <button type="submit" name="upload_picture" id="avatar-submit-btn"></button>
                    </form>

                    <button type="button" class="btn-primary" onclick="document.getElementById('avatar-file-input').click()" style="padding: 10px 18px; font-size: 13px; border-radius: 8px;">
                        <i class="fas fa-upload"></i> Upload New Picture
                    </button>
                </div>

                <!-- Read-only KYC Info -->
                <div style="background: #fff; border-radius: 20px; padding: 25px; box-shadow: 0 6px 25px rgba(16, 64, 66, 0.07); border: 1px solid rgba(16, 64, 66, 0.08);">
                    <div style="font-size: 14px; font-weight: 700; color: var(--primary); margin-bottom: 14px; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-lock" style="color: var(--accent);"></i> Locked Verified Records
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 10px; font-size: 13px;">
                        <div style="display: flex; justify-content: space-between; border-bottom: 1px solid rgba(16,64,66,0.06); padding-bottom: 8px;">
                            <span style="color: var(--text-muted);">Account No:</span>
                            <strong style="color: var(--primary); font-family: monospace;"><?= $row['acct_no'] ?></strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; border-bottom: 1px solid rgba(16,64,66,0.06); padding-bottom: 8px;">
                            <span style="color: var(--text-muted);">Email:</span>
                            <span style="font-weight: 600; color: var(--primary);"><?= htmlspecialchars($row['acct_email']) ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; border-bottom: 1px solid rgba(16,64,66,0.06); padding-bottom: 8px;">
                            <span style="color: var(--text-muted);">Account Type:</span>
                            <span style="font-weight: 600; color: var(--primary);"><?= htmlspecialchars($row['acct_type']) ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--text-muted);">Status:</span>
                            <span style="font-weight: 700; color: #28a745; text-transform: uppercase;"><?= $row['acct_status'] ?></span>
                        </div>
                    </div>
                    <small style="display: block; margin-top: 14px; font-size: 11px; color: var(--text-muted); line-height: 1.4;">
                        To modify legal identification data, please contact customer compliance.
                    </small>
                </div>
            </div>

            <!-- Right: Password & PIN Update Forms -->
            <div style="display: flex; flex-direction: column; gap: 24px;">
                <!-- Password Change Form -->
                <div class="transfer-form-container">
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-key"></i>
                            Update Login Password
                        </div>

                        <form method="POST">
                            <div class="form-group">
                                <label for="old_password">Current Login Password</label>
                                <input type="password" class="form-control" name="old_password" id="old_password" placeholder="Enter current password" required>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="new_password">New Password</label>
                                    <input type="password" class="form-control" name="new_password" id="new_password" placeholder="Min. 8 characters" required>
                                </div>

                                <div class="form-group">
                                    <label for="confirm_password">Confirm New Password</label>
                                    <input type="password" class="form-control" name="confirm_password" id="confirm_password" placeholder="Repeat new password" required>
                                </div>
                            </div>

                            <button type="submit" name="change_password" class="btn-primary" style="padding: 12px 24px; border-radius: 8px; font-size: 14px; font-weight: 700;">
                                <i class="fas fa-shield-alt"></i> Update Password
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Transaction PIN Form -->
                <div class="transfer-form-container">
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-lock"></i>
                            Change Transfer Authorization PIN
                        </div>

                        <form method="POST">
                            <div class="form-group">
                                <label for="current_pin">Current 4-Digit PIN</label>
                                <input type="password" maxlength="6" class="form-control" name="current_pin" id="current_pin" placeholder="Enter existing PIN" required style="letter-spacing: 4px; font-weight: 700;">
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="new_pin">New Security PIN</label>
                                    <input type="password" maxlength="6" class="form-control" name="new_pin" id="new_pin" placeholder="••••" required style="letter-spacing: 4px; font-weight: 700;">
                                </div>

                                <div class="form-group">
                                    <label for="confirm_pin">Confirm New Security PIN</label>
                                    <input type="password" maxlength="6" class="form-control" name="confirm_pin" id="confirm_pin" placeholder="••••" required style="letter-spacing: 4px; font-weight: 700;">
                                </div>
                            </div>

                            <button type="submit" name="change_pin" class="btn-primary" style="padding: 12px 24px; border-radius: 8px; font-size: 14px; font-weight: 700;">
                                <i class="fas fa-check-circle"></i> Save New PIN
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
@media (max-width: 992px) {
    #edit-profile-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>

<?php
include_once("layouts/footer.php");
?>

