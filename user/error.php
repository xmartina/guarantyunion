<?php
$pageName = "Account Status Notice";
include("../include/vendor/autoload.php");
include_once("layouts/header.php");
?>

<div id="content" class="main-content">
    <div class="layout-px-spacing">

        <div style="max-width: 640px; margin: 50px auto;">
            <div style="background: #fff; border-radius: 24px; box-shadow: 0 12px 45px rgba(16, 64, 66, 0.08); border: 1px solid rgba(16, 64, 66, 0.08); overflow: hidden; text-align: center;">
                
                <!-- Notice Banner -->
                <div style="background: linear-gradient(135deg, #2b1114 0%, #1a080a 100%); color: #fff; padding: 45px 30px; position: relative;">
                    <div style="width: 80px; height: 80px; border-radius: 50%; background: rgba(220, 53, 69, 0.2); border: 2px solid #dc3545; color: #dc3545; display: flex; align-items: center; justify-content: center; font-size: 36px; margin: 0 auto 18px;">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 2px; color: #ff6b6b; font-weight: 800; margin-bottom: 6px;">
                        Security & Compliance Notice
                    </div>
                    <h1 style="font-size: 24px; font-weight: 800; color: #fff; margin: 0 0 10px;">Account Under Verification Review</h1>
                    <p style="font-size: 14px; opacity: 0.85; margin: 0; max-width: 480px; margin: 0 auto; line-height: 1.5;">
                        Outbound transaction privileges for this account are temporarily held pending mandatory compliance or identity documentation renewal.
                    </p>
                </div>

                <!-- Guidance Body -->
                <div style="padding: 35px 30px; text-align: left;">
                    <h3 style="font-size: 16px; font-weight: 700; color: var(--primary); margin-bottom: 12px;">What does this mean?</h3>
                    <p style="font-size: 13px; color: var(--text-dark); line-height: 1.6; margin-bottom: 24px;">
                        In accordance with banking regulations and risk prevention measures, certain high-value features such as outbound wire transfers, card issuance, or balance withdrawals require manual authorization from our compliance officer.
                    </p>

                    <div style="background: rgba(16, 64, 66, 0.03); border: 1px solid rgba(16, 64, 66, 0.08); border-radius: 12px; padding: 18px; margin-bottom: 28px;">
                        <div style="font-size: 12px; font-weight: 700; color: var(--primary); margin-bottom: 8px;">Next Steps to Restore Full Access:</div>
                        <ul style="list-style: none; padding: 0; margin: 0; font-size: 13px; color: var(--text-muted); line-height: 1.6;">
                            <li style="margin-bottom: 6px;"><i class="fas fa-check-circle" style="color: var(--accent); margin-right: 8px;"></i> Contact our compliance desk via email or direct hotline.</li>
                            <li style="margin-bottom: 6px;"><i class="fas fa-check-circle" style="color: var(--accent); margin-right: 8px;"></i> Reference your account number: <strong style="color: var(--primary); font-family: monospace;"><?= $row['acct_no'] ?></strong></li>
                            <li><i class="fas fa-check-circle" style="color: var(--accent); margin-right: 8px;"></i> Submit any requested documentation for rapid tier-1 reinstatement.</li>
                        </ul>
                    </div>

                    <!-- Direct Support Channels -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                        <a href="mailto:<?= htmlspecialchars($url_email ?? WEB_EMAIL) ?>" class="btn-primary" style="padding: 14px; border-radius: 10px; font-weight: 700; font-size: 14px; text-decoration: none; text-align: center; display: flex; align-items: center; justify-content: center; gap: 8px;">
                            <i class="fas fa-envelope"></i> Email Compliance
                        </a>
                        <a href="./dashboard.php" class="btn-secondary" style="padding: 14px; border-radius: 10px; font-weight: 700; font-size: 14px; text-decoration: none; text-align: center; background: #fff; color: var(--primary); border: 1.5px solid rgba(16, 64, 66, 0.2); display: flex; align-items: center; justify-content: center; gap: 8px;">
                            <i class="fas fa-home"></i> Back to Dashboard
                        </a>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<?php
include_once('layouts/footer.php');
?>
