<?php
$pageName = "My Profile";
include_once("layouts/header.php");
require_once("../include/config.php");
require_once("../include/userFunction.php");

if (!$_SESSION['acct_no']) {
    header("location:../member-portal.php");
    die;
}
?>

<div id="content" class="main-content">
    <div class="layout-px-spacing">

        <!-- Page Header -->
        <div class="page-header-box">
            <div class="page-title">
                <h1>Account Profile & Security</h1>
                <p>Manage your verified personal identity, account credentials, and residential details.</p>
            </div>
            <div>
                <a href="./edit-profile.php" class="btn-primary" style="padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-user-edit"></i> Edit Credentials & Photo
                </a>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px;" id="profile-layout-grid">
            <!-- Left Profile Sidebar Card -->
            <div>
                <div style="background: #fff; border-radius: 20px; padding: 35px 25px; box-shadow: 0 6px 25px rgba(16, 64, 66, 0.07); border: 1px solid rgba(16, 64, 66, 0.08); text-align: center;">
                    <!-- Avatar -->
                    <div style="width: 120px; height: 120px; border-radius: 50%; margin: 0 auto 18px; overflow: hidden; border: 4px solid var(--accent); background: linear-gradient(135deg, var(--primary) 0%, #0d3436 100%); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 44px; font-weight: 700; box-shadow: 0 8px 24px rgba(16, 64, 66, 0.15);">
                        <?php if(!empty($row['image'])): ?>
                            <img src="../assets/profile/<?= htmlspecialchars($row['image']) ?>" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <?= strtoupper(substr($fullName, 0, 1)) ?>
                        <?php endif; ?>
                    </div>

                    <h2 style="font-size: 20px; font-weight: 800; color: var(--primary); margin: 0 0 4px;"><?= $fullName ?></h2>
                    <p style="font-size: 13px; color: var(--text-muted); margin: 0 0 16px; word-break: break-all;"><?= htmlspecialchars($row['acct_email']) ?></p>

                    <!-- Account Status Pill -->
                    <?php if($row['acct_status'] === 'active'): ?>
                        <div style="display: inline-flex; align-items: center; gap: 6px; background: rgba(175, 255, 26, 0.2); color: #0d4530; font-size: 12px; font-weight: 700; padding: 5px 14px; border-radius: 20px; margin-bottom: 20px;">
                            <i class="fas fa-check-circle" style="color: #28a745;"></i> Fully Verified Account
                        </div>
                    <?php else: ?>
                        <div style="display: inline-flex; align-items: center; gap: 6px; background: rgba(220, 53, 69, 0.1); color: #dc3545; font-size: 12px; font-weight: 700; padding: 5px 14px; border-radius: 20px; margin-bottom: 20px;">
                            <i class="fas fa-exclamation-triangle"></i> Account On Hold
                        </div>
                    <?php endif; ?>

                    <div style="background: rgba(16, 64, 66, 0.03); border: 1px solid rgba(16, 64, 66, 0.08); border-radius: 12px; padding: 14px; margin-bottom: 24px; text-align: left;">
                        <div style="font-size: 11px; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 4px;">Account Number</div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-family: monospace; font-size: 15px; font-weight: 700; color: var(--primary);"><?= $row['acct_no'] ?></span>
                            <button onclick="navigator.clipboard.writeText('<?= $row['acct_no'] ?>'); alert('Account number copied');" style="background: none; border: none; color: var(--primary); cursor: pointer; font-size: 13px;">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>

                    <a href="./edit-profile.php" class="btn-primary" style="width: 100%; padding: 12px; border-radius: 10px; font-size: 14px; font-weight: 700; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 8px;">
                        <i class="fas fa-user-cog"></i> Update Security Credentials
                    </a>
                </div>
            </div>

            <!-- Right Details Section -->
            <div style="display: flex; flex-direction: column; gap: 24px;">
                <!-- Personal Information -->
                <div style="background: #fff; border-radius: 20px; padding: 28px; box-shadow: 0 6px 25px rgba(16, 64, 66, 0.07); border: 1px solid rgba(16, 64, 66, 0.08);">
                    <div class="form-section-title" style="margin-bottom: 20px; font-size: 17px; font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-id-card" style="color: var(--accent);"></i>
                        Personal Identity Information
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px;">
                        <div class="profile-field-box">
                            <span class="field-label">Legal Name</span>
                            <span class="field-val"><?= $fullName ?></span>
                        </div>
                        <div class="profile-field-box">
                            <span class="field-label">Date of Birth</span>
                            <span class="field-val"><?= htmlspecialchars($row['acct_dob'] ?? 'N/A') ?></span>
                        </div>
                        <div class="profile-field-box">
                            <span class="field-label">Primary Email Address</span>
                            <span class="field-val"><?= htmlspecialchars($row['acct_email']) ?></span>
                        </div>
                        <div class="profile-field-box">
                            <span class="field-label">Verified Mobile Phone</span>
                            <span class="field-val"><?= htmlspecialchars($row['acct_phone'] ?? 'N/A') ?></span>
                        </div>
                        <div class="profile-field-box">
                            <span class="field-label">Gender</span>
                            <span class="field-val"><?= ucfirst(htmlspecialchars($row['acct_gender'] ?? 'N/A')) ?></span>
                        </div>
                        <div class="profile-field-box">
                            <span class="field-label">Profession / Occupation</span>
                            <span class="field-val"><?= htmlspecialchars($row['acct_occupation'] ?? 'Business Professional') ?></span>
                        </div>
                    </div>
                </div>

                <!-- Account & Banking Information -->
                <div style="background: #fff; border-radius: 20px; padding: 28px; box-shadow: 0 6px 25px rgba(16, 64, 66, 0.07); border: 1px solid rgba(16, 64, 66, 0.08);">
                    <div class="form-section-title" style="margin-bottom: 20px; font-size: 17px; font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-university" style="color: var(--accent);"></i>
                        Institutional Account Specifications
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px;">
                        <div class="profile-field-box">
                            <span class="field-label">Account Number</span>
                            <span class="field-val" style="font-family: monospace; font-size: 15px;"><?= $row['acct_no'] ?></span>
                        </div>
                        <div class="profile-field-box">
                            <span class="field-label">Account Classification</span>
                            <span class="field-val"><?= htmlspecialchars($row['acct_type'] ?? 'Standard Checking') ?></span>
                        </div>
                        <div class="profile-field-box">
                            <span class="field-label">Base Denomination</span>
                            <span class="field-val"><?= htmlspecialchars($row['acct_currency'] ?? 'USD ($)') ?></span>
                        </div>
                        <div class="profile-field-box">
                            <span class="field-label">Daily Transfer Limit</span>
                            <span class="field-val"><?= $currency . number_format($row['acct_limit'] ?? 100000, 2) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Residential Address -->
                <div style="background: #fff; border-radius: 20px; padding: 28px; box-shadow: 0 6px 25px rgba(16, 64, 66, 0.07); border: 1px solid rgba(16, 64, 66, 0.08);">
                    <div class="form-section-title" style="margin-bottom: 20px; font-size: 17px; font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-map-marker-alt" style="color: var(--accent);"></i>
                        Residential Address Information
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px;">
                        <div class="profile-field-box" style="grid-column: span 2;">
                            <span class="field-label">Street Address</span>
                            <span class="field-val"><?= htmlspecialchars($row['acct_address'] ?? 'N/A') ?></span>
                        </div>
                        <div class="profile-field-box">
                            <span class="field-label">State / Province</span>
                            <span class="field-val"><?= htmlspecialchars($row['state'] ?? 'N/A') ?></span>
                        </div>
                        <div class="profile-field-box">
                            <span class="field-label">Country</span>
                            <span class="field-val"><?= htmlspecialchars($row['country'] ?? 'N/A') ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
.profile-field-box {
    background: rgba(16, 64, 66, 0.02);
    border: 1px solid rgba(16, 64, 66, 0.06);
    border-radius: 12px;
    padding: 14px 16px;
}
.field-label {
    display: block;
    font-size: 12px;
    color: var(--text-muted);
    margin-bottom: 4px;
}
.field-val {
    display: block;
    font-size: 14px;
    font-weight: 700;
    color: var(--primary);
}
@media (max-width: 992px) {
    #profile-layout-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>

<?php
include_once("layouts/footer.php");
?>

