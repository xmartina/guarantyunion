<?php
$pageName = "Account Manager";
include_once("layouts/header.php");

if($acct_stat != 'active'){
    header("Location:./error.php");
    exit();
}

$mgr_name = !empty($row['mgr_name']) ? $row['mgr_name'] : 'Alexander Vance';
$mgr_no = !empty($row['mgr_no']) ? $row['mgr_no'] : '+1 (800) 492-9102';
$mgr_email = !empty($row['mgr_email']) ? $row['mgr_email'] : 'privatebanking@' . ($_SERVER['HTTP_HOST'] ?? 'fincaunitybank.com');
$mgr_image = $row['mgr_image'] ?? null;
?>

<div id="content" class="main-content">
    <div class="layout-px-spacing">

        <!-- Page Header -->
        <div class="page-header-box">
            <div class="page-title">
                <h1>Private Wealth & Account Manager</h1>
                <p>Your designated institutional relationship officer assigned to handle portfolio inquiries and advisory.</p>
            </div>
            <div class="page-badge">
                <i class="fas fa-certificate" style="color: var(--accent);"></i> Dedicated Representative
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1.4fr; gap: 30px;" id="manager-layout-grid">
            <!-- Left: Officer Profile Card -->
            <div>
                <div style="background: #fff; border-radius: 20px; box-shadow: 0 6px 25px rgba(16, 64, 66, 0.07); border: 1px solid rgba(16, 64, 66, 0.08); overflow: hidden; text-align: center; padding: 35px 25px;">
                    <!-- Officer Avatar -->
                    <div style="width: 130px; height: 130px; border-radius: 50%; margin: 0 auto 20px; overflow: hidden; border: 4px solid var(--accent); box-shadow: 0 8px 24px rgba(16, 64, 66, 0.15); background: linear-gradient(135deg, var(--primary) 0%, #0d3436 100%); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 48px; font-weight: 700;">
                        <?php if(!empty($mgr_image)): ?>
                            <img src="../assets/profile/<?= htmlspecialchars($mgr_image) ?>" alt="Manager Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <?= strtoupper(substr($mgr_name, 0, 1)) ?>
                        <?php endif; ?>
                    </div>

                    <h2 style="font-size: 22px; font-weight: 800; color: var(--primary); margin: 0 0 6px;"><?= htmlspecialchars($mgr_name) ?></h2>
                    <div style="display: inline-block; background: rgba(175, 255, 26, 0.2); color: #0d4530; font-size: 12px; font-weight: 700; padding: 4px 14px; border-radius: 20px; margin-bottom: 20px;">
                        Senior Relationship Vice President
                    </div>

                    <p style="font-size: 13px; color: var(--text-muted); line-height: 1.6; margin-bottom: 25px;">
                        Assigned exclusively to oversee your account operations, wire validations, credit lines, and high-volume treasury activities.
                    </p>

                    <!-- Direct Channels -->
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <a href="tel:<?= htmlspecialchars($mgr_no) ?>" class="btn-primary" style="padding: 12px; border-radius: 10px; font-size: 14px; font-weight: 700; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 12px rgba(16, 64, 66, 0.15);">
                            <i class="fas fa-phone-alt" style="color: var(--accent);"></i> Direct Line: <?= htmlspecialchars($mgr_no) ?>
                        </a>
                        <a href="mailto:<?= htmlspecialchars($mgr_email) ?>" style="background: rgba(16, 64, 66, 0.05); color: var(--primary); padding: 12px; border-radius: 10px; font-size: 14px; font-weight: 700; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 8px; border: 1.5px solid rgba(16, 64, 66, 0.15); transition: all 0.2s;">
                            <i class="fas fa-envelope"></i> Send Secure Message
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right: Account Portfolio Specs & Consultation Form -->
            <div>
                <!-- Portfolio Specifications -->
                <div style="background: #fff; border-radius: 20px; padding: 30px; box-shadow: 0 6px 25px rgba(16, 64, 66, 0.07); border: 1px solid rgba(16, 64, 66, 0.08); margin-bottom: 24px;">
                    <div class="form-section-title" style="margin-bottom: 20px; font-size: 17px; font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-university" style="color: var(--accent);"></i>
                        Managed Portfolio Specifications
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px;">
                        <div style="background: rgba(16, 64, 66, 0.02); padding: 15px; border-radius: 12px; border: 1px solid rgba(16, 64, 66, 0.06);">
                            <span style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 4px;">Account Classification</span>
                            <strong style="font-size: 15px; color: var(--primary);"><?= htmlspecialchars($row['acct_type'] ?? 'Premier Checking') ?></strong>
                        </div>

                        <div style="background: rgba(16, 64, 66, 0.02); padding: 15px; border-radius: 12px; border: 1px solid rgba(16, 64, 66, 0.06);">
                            <span style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 4px;">Portfolio Status</span>
                            <span style="color: #28a745; font-weight: 700; font-size: 14px; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fas fa-check-circle"></i> Active & In Good Standing
                            </span>
                        </div>

                        <div style="background: rgba(16, 64, 66, 0.02); padding: 15px; border-radius: 12px; border: 1px solid rgba(16, 64, 66, 0.06);">
                            <span style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 4px;">Daily Transaction Ceiling</span>
                            <strong style="font-size: 15px; color: var(--primary);"><?= $currency . number_format($row['acct_limit'] ?? 100000, 2) ?></strong>
                        </div>

                        <div style="background: rgba(16, 64, 66, 0.02); padding: 15px; border-radius: 12px; border: 1px solid rgba(16, 64, 66, 0.06);">
                            <span style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 4px;">Assigned Desk</span>
                            <strong style="font-size: 15px; color: var(--primary);">Global Wealth Division</strong>
                        </div>
                    </div>
                </div>

                <!-- Instant Inquiry Form -->
                <div style="background: #fff; border-radius: 20px; padding: 30px; box-shadow: 0 6px 25px rgba(16, 64, 66, 0.07); border: 1px solid rgba(16, 64, 66, 0.08);">
                    <div class="form-section-title" style="margin-bottom: 16px; font-size: 17px; font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-paper-plane" style="color: var(--accent);"></i>
                        Direct Officer Consultation Request
                    </div>
                    <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 20px;">
                        Submit an expedited advisory ticket directly to <?= htmlspecialchars($mgr_name) ?>. Guaranteed response within 2 business hours.
                    </p>

                    <form onsubmit="handleManagerInquiry(event)">
                        <div class="form-group" style="margin-bottom: 16px;">
                            <label for="inq_subject" style="font-size: 13px; font-weight: 600; color: var(--primary); margin-bottom: 6px; display: block;">Inquiry Subject</label>
                            <select id="inq_subject" class="form-control" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1.5px solid rgba(16, 64, 66, 0.15);">
                                <option value="Wire Limit Increase Request">Wire Limit Increase Request</option>
                                <option value="Commercial Credit Advisory">Commercial Credit & Loan Advisory</option>
                                <option value="International Wire Clearance">International Wire Clearance Assistance</option>
                                <option value="General Wealth Strategy">General Wealth & Tax Advisory</option>
                            </select>
                        </div>

                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="inq_message" style="font-size: 13px; font-weight: 600; color: var(--primary); margin-bottom: 6px; display: block;">Message & Specific Requests</label>
                            <textarea id="inq_message" class="form-control" rows="3" placeholder="Provide details regarding your financial request or scheduling preference..." required style="width: 100%; padding: 12px; border-radius: 8px; border: 1.5px solid rgba(16, 64, 66, 0.15);"></textarea>
                        </div>

                        <button type="submit" class="btn-primary" style="width: 100%; padding: 14px; border-radius: 10px; font-weight: 700; font-size: 15px; display: flex; align-items: center; justify-content: center; gap: 8px;">
                            <i class="fas fa-paper-plane"></i> Dispatch Confidential Message
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
@media (max-width: 992px) {
    #manager-layout-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>

<script>
function handleManagerInquiry(e) {
    e.preventDefault();
    const sub = document.getElementById('inq_subject').value;
    const body = document.getElementById('inq_message').value;
    const mgrMail = "<?= htmlspecialchars($mgr_email) ?>";
    window.location.href = `mailto:${mgrMail}?subject=${encodeURIComponent(sub)}&body=${encodeURIComponent(body)}`;
}
</script>

<?php
include_once("layouts/footer.php");
?>
