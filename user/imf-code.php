<?php
$pageName = "IMF Code";
include_once("layouts/header.php");
include("./userPinfunction.php");
?>

<div id="content" class="main-content">
    <div class="layout-px-spacing">

        <div class="verification-container" style="max-width: 580px; margin: 40px auto;">
            <!-- Progress Tracker -->
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 25px; padding: 0 10px;">
                <div style="text-align: center; flex: 1;">
                    <div style="width: 32px; height: 32px; border-radius: 50%; background: #28a745; color: #fff; font-weight: 700; font-size: 13px; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px;"><i class="fas fa-check" style="font-size: 11px;"></i></div>
                    <span style="font-size: 11px; font-weight: 600; color: #28a745;">COT Cleared</span>
                </div>
                <div style="flex: 1; height: 2px; background: #28a745; margin-top: -16px;"></div>
                <div style="text-align: center; flex: 1;">
                    <div style="width: 32px; height: 32px; border-radius: 50%; background: #28a745; color: #fff; font-weight: 700; font-size: 13px; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px;"><i class="fas fa-check" style="font-size: 11px;"></i></div>
                    <span style="font-size: 11px; font-weight: 600; color: #28a745;">Tax Cleared</span>
                </div>
                <div style="flex: 1; height: 2px; background: #28a745; margin-top: -16px;"></div>
                <div style="text-align: center; flex: 1;">
                    <div style="width: 32px; height: 32px; border-radius: 50%; background: var(--primary); color: var(--accent); font-weight: 700; font-size: 13px; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px; box-shadow: 0 0 0 3px rgba(175, 255, 26, 0.4);">3</div>
                    <span style="font-size: 11px; font-weight: 700; color: var(--primary);">IMF Code</span>
                </div>
                <div style="flex: 1; height: 2px; background: rgba(16, 64, 66, 0.15); margin-top: -16px;"></div>
                <div style="text-align: center; flex: 1;">
                    <div style="width: 32px; height: 32px; border-radius: 50%; background: #e0e0e0; color: #888; font-weight: 700; font-size: 13px; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px;">4</div>
                    <span style="font-size: 11px; font-weight: 600; color: #888;">Final PIN</span>
                </div>
            </div>

            <!-- Card -->
            <div class="verification-card" style="background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 40px rgba(16, 64, 66, 0.1); border: 1px solid rgba(16, 64, 66, 0.08);">
                <?php if(!empty($_SESSION['wire-transfer'])): ?>
                
                <div class="verification-header" style="background: linear-gradient(135deg, var(--primary) 0%, #0d3436 100%); color: #fff; padding: 35px 25px; text-align: center;">
                    <div style="width: 72px; height: 72px; border-radius: 50%; background: rgba(255, 210, 0, 0.15); border: 2px solid var(--gold); color: var(--gold); display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 16px;">
                        <i class="fas fa-globe-americas"></i>
                    </div>
                    <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--gold); font-weight: 700; margin-bottom: 4px;">Security Gate 03</div>
                    <h2 style="font-size: 22px; font-weight: 800; color: #fff; margin: 0 0 8px;">IMF Clearance Code</h2>
                    <p style="font-size: 13px; opacity: 0.9; margin: 0; max-width: 440px; margin: 0 auto;">Enter your International Monetary Fund (IMF) anti-money laundering clearance certificate code.</p>
                </div>

                <div class="verification-body" style="padding: 30px;">
                    <!-- Transfer Snapshot -->
                    <div style="background: rgba(16, 64, 66, 0.03); border: 1px solid rgba(16, 64, 66, 0.08); border-radius: 12px; padding: 14px 18px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <span style="font-size: 11px; color: var(--text-muted); text-transform: uppercase; font-weight: 700; display: block;">Transfer Amount</span>
                            <strong style="font-size: 18px; color: var(--primary);"><?= $currency . number_format($temp_trans['amount'], 2) ?></strong>
                        </div>
                        <div style="text-align: right;">
                            <span style="font-size: 11px; color: var(--text-muted); text-transform: uppercase; font-weight: 700; display: block;">Beneficiary</span>
                            <strong style="font-size: 14px; color: var(--primary);"><?= htmlspecialchars($temp_trans['acct_name_id']) ?></strong>
                        </div>
                    </div>

                    <form class="verification-form" action="" method="post">
                        <div class="form-group" style="margin-bottom: 24px;">
                            <label for="imf-code" style="font-size: 13px; font-weight: 700; color: var(--primary); display: block; text-align: center; margin-bottom: 10px;">Enter 6-Digit IMF Code</label>
                            <input type="password" id="imf-code" name="imf_code" placeholder="• • • • • •" maxlength="8" autocomplete="off" required style="width: 100%; padding: 16px; border: 2px solid rgba(16, 64, 66, 0.2); border-radius: 12px; font-size: 24px; letter-spacing: 8px; text-align: center; font-weight: 800; color: var(--primary); background: #fafbfc;">
                        </div>

                        <!-- Hidden Inputs -->
                        <input type="number" value="<?= $temp_trans['amount'] ?>" name="amount" hidden>
                        <input type="text" value="<?= $temp_trans['bank_name'] ?>" name="bank_name" hidden>
                        <input type="text" value="<?= $temp_trans['acct_name_id']?>" name="acct_name" hidden>
                        <input type="number" value="<?= $temp_trans['acct_number'] ?>" name="acct_number" hidden>
                        <input type="text" value="<?= $temp_trans['acct_type'] ?>" name="acct_type" hidden>
                        <input type="text" value="<?= $temp_trans['acct_country'] ?>" name="acct_country" hidden>
                        <input type="text" value="<?= $temp_trans['acct_swift']?>" name="acct_swift" hidden>
                        <input type="number" value="<?= $temp_trans['acct_routing'] ?>" name="acct_routing" hidden>
                        <input type="text" value="<?= $temp_trans['acct_remarks'] ?>" name="acct_remarks" hidden>
                        <input type="number" value="<?= $temp_trans['acct_id'] ?>" name="account_id" hidden>

                        <div style="display: grid; grid-template-columns: 1fr 1.6fr; gap: 14px;">
                            <button type="button" class="btn-secondary" onclick="window.location.href='./dashboard.php'" style="padding: 14px; border-radius: 10px; font-weight: 700; font-size: 14px; background: #fff; color: var(--primary); border: 1.5px solid rgba(16, 64, 66, 0.2); cursor: pointer;">
                                Cancel
                            </button>
                            <button type="submit" class="btn-primary" name="imf_submit" style="padding: 14px; border-radius: 10px; font-weight: 700; font-size: 14px; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 15px rgba(16, 64, 66, 0.2);">
                                Validate & Continue <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <?php elseif(!empty($_SESSION['dom-transfer'])): ?>

                <div class="verification-header" style="background: linear-gradient(135deg, var(--primary) 0%, #0d3436 100%); color: #fff; padding: 35px 25px; text-align: center;">
                    <div style="width: 72px; height: 72px; border-radius: 50%; background: rgba(255, 210, 0, 0.15); border: 2px solid var(--gold); color: var(--gold); display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 16px;">
                        <i class="fas fa-globe-americas"></i>
                    </div>
                    <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--gold); font-weight: 700; margin-bottom: 4px;">Security Gate 03</div>
                    <h2 style="font-size: 22px; font-weight: 800; color: #fff; margin: 0 0 8px;">IMF / Regulatory Code</h2>
                    <p style="font-size: 13px; opacity: 0.9; margin: 0; max-width: 440px; margin: 0 auto;">Please provide your registered central monetary regulatory code.</p>
                </div>

                <div class="verification-body" style="padding: 30px;">
                    <!-- Transfer Snapshot -->
                    <div style="background: rgba(16, 64, 66, 0.03); border: 1px solid rgba(16, 64, 66, 0.08); border-radius: 12px; padding: 14px 18px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <span style="font-size: 11px; color: var(--text-muted); text-transform: uppercase; font-weight: 700; display: block;">Transfer Amount</span>
                            <strong style="font-size: 18px; color: var(--primary);"><?= $currency . number_format($temp_trans['amount'], 2) ?></strong>
                        </div>
                        <div style="text-align: right;">
                            <span style="font-size: 11px; color: var(--text-muted); text-transform: uppercase; font-weight: 700; display: block;">Beneficiary</span>
                            <strong style="font-size: 14px; color: var(--primary);"><?= htmlspecialchars($temp_trans['acct_name_id']) ?></strong>
                        </div>
                    </div>

                    <form class="verification-form" action="" method="post">
                        <div class="form-group" style="margin-bottom: 24px;">
                            <label for="acct-imf" style="font-size: 13px; font-weight: 700; color: var(--primary); display: block; text-align: center; margin-bottom: 10px;">Enter 6-Digit IMF Code</label>
                            <input type="password" id="acct-imf" name="acct_imf" placeholder="• • • • • •" maxlength="8" autocomplete="off" required style="width: 100%; padding: 16px; border: 2px solid rgba(16, 64, 66, 0.2); border-radius: 12px; font-size: 24px; letter-spacing: 8px; text-align: center; font-weight: 800; color: var(--primary); background: #fafbfc;">
                        </div>

                        <!-- Hidden Inputs -->
                        <input type="number" value="<?= $temp_trans['amount'] ?>" name="amount" hidden>
                        <input type="text" value="<?= $temp_trans['bank_name'] ?>" name="bank_name" hidden>
                        <input type="text" value="<?= $temp_trans['acct_name_id']?>" name="acct_name" hidden>
                        <input type="number" value="<?= $temp_trans['acct_number'] ?>" name="acct_number" hidden>
                        <input type="text" value="<?= $temp_trans['acct_type'] ?>" name="acct_type" hidden>
                        <input type="text" value="<?= $temp_trans['trans_type'] ?>" name="trans_type" hidden>
                        <input type="text" value="<?= $temp_trans['acct_remarks'] ?>" name="acct_remarks" hidden>
                        <input type="number" value="<?= $temp_trans['acct_id'] ?>" name="account_id" hidden>

                        <div style="display: grid; grid-template-columns: 1fr 1.6fr; gap: 14px;">
                            <button type="button" class="btn-secondary" onclick="window.location.href='./dashboard.php'" style="padding: 14px; border-radius: 10px; font-weight: 700; font-size: 14px; background: #fff; color: var(--primary); border: 1.5px solid rgba(16, 64, 66, 0.2); cursor: pointer;">
                                Cancel
                            </button>
                            <button type="submit" class="btn-primary" name="imf_submit" style="padding: 14px; border-radius: 10px; font-weight: 700; font-size: 14px; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 15px rgba(16, 64, 66, 0.2);">
                                Validate & Continue <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <?php else: ?>
                <div style="padding: 40px 25px; text-align: center;">
                    <div style="font-size: 36px; color: var(--primary); margin-bottom: 15px;"><i class="fas fa-info-circle"></i></div>
                    <h3 style="font-size: 18px; font-weight: 700; color: var(--primary); margin-bottom: 8px;">No Active Transfer In Session</h3>
                    <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 20px;">Please initiate a wire or domestic transfer to continue.</p>
                    <a href="./dashboard.php" class="btn-primary" style="padding: 10px 20px; border-radius: 8px; font-size: 13px; text-decoration: none;">Return to Dashboard</a>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<?php
include_once("layouts/footer.php");
?>
