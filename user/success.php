<?php
$pageName = "Transfer Successful";
include_once("layouts/header.php");
include("./userPinfunction.php");

$sql = "SELECT * FROM wire_transfer WHERE acct_id =:acct_id ORDER BY wire_id DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->execute(['acct_id' => $user_id]);
$wire_trans = $stmt->fetch(PDO::FETCH_ASSOC);

$status = wireStatus($wire_trans['wire_status'] ?? 0);
?>

<div id="content" class="main-content">
    <div class="layout-px-spacing">

        <div style="max-width: 680px; margin: 40px auto;">
            <!-- Main Voucher Card -->
            <div style="background: #fff; border-radius: 24px; box-shadow: 0 12px 45px rgba(16, 64, 66, 0.1); border: 1px solid rgba(16, 64, 66, 0.08); overflow: hidden;">
                <!-- Header Banner -->
                <div style="background: linear-gradient(135deg, var(--primary) 0%, #0d3436 100%); color: #fff; padding: 40px 30px; text-align: center; position: relative;">
                    <div style="width: 80px; height: 80px; border-radius: 50%; background: var(--accent); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 38px; margin: 0 auto 18px; box-shadow: 0 8px 25px rgba(175, 255, 26, 0.4); animation: pulseBadge 2s infinite;">
                        <i class="fas fa-check"></i>
                    </div>
                    <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 2px; color: var(--accent); font-weight: 800; margin-bottom: 6px;">
                        Transaction Transmitted Successfully
                    </div>
                    <h1 style="font-size: 26px; font-weight: 800; color: #fff; margin: 0 0 10px;">Payment Executed</h1>
                    <p style="font-size: 14px; opacity: 0.9; margin: 0; max-width: 480px; margin: 0 auto;">
                        Your transfer order has cleared all compliance checks and has been broadcast to the correspondent banking rail.
                    </p>
                </div>

                <!-- Clearing Progress Bar -->
                <div style="padding: 24px 30px; background: rgba(16, 64, 66, 0.02); border-bottom: 1px solid rgba(16, 64, 66, 0.08);">
                    <div style="display: flex; justify-content: space-between; font-size: 12px; font-weight: 700; color: var(--primary); margin-bottom: 8px;">
                        <span><i class="fas fa-satellite-dish" style="color: var(--accent);"></i> Interbank Clearing Rail</span>
                        <span style="color: #28a745;">100% Broadcasted</span>
                    </div>
                    <div style="width: 100%; height: 8px; background: #e6ebed; border-radius: 20px; overflow: hidden;">
                        <div style="width: 100%; height: 100%; background: linear-gradient(90deg, var(--accent) 0%, #28a745 100%); border-radius: 20px;"></div>
                    </div>
                </div>

                <!-- Voucher Body -->
                <div style="padding: 30px;">
                    <!-- Amount Highlight -->
                    <div style="text-align: center; padding: 20px; background: rgba(16, 64, 66, 0.03); border: 1px dashed rgba(16, 64, 66, 0.15); border-radius: 16px; margin-bottom: 25px;">
                        <span style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 4px;">Debited Principal Amount</span>
                        <div style="font-size: 32px; font-weight: 800; color: var(--primary);">
                            <?= $currency . number_format($wire_trans['amount'] ?? 0, 2) ?>
                        </div>
                        <div style="font-size: 12px; font-family: monospace; color: var(--text-muted); margin-top: 4px;">
                            REF: <?= htmlspecialchars($wire_trans['refrence_id'] ?? 'TRX' . time()) ?>
                        </div>
                    </div>

                    <!-- Details Ledger Table -->
                    <div style="display: flex; flex-direction: column; gap: 12px; font-size: 13px; margin-bottom: 30px;">
                        <div class="receipt-row">
                            <span class="receipt-label">Beneficiary Name</span>
                            <strong class="receipt-val"><?= htmlspecialchars($wire_trans['acct_name'] ?? 'Counterparty') ?></strong>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label">Beneficiary Bank</span>
                            <span class="receipt-val"><?= htmlspecialchars($wire_trans['bank_name'] ?? 'Recipient Bank') ?></span>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label">Account / IBAN</span>
                            <span class="receipt-val" style="font-family: monospace;"><?= htmlspecialchars($wire_trans['acct_number'] ?? 'N/A') ?></span>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label">Routing / Transit Code</span>
                            <span class="receipt-val" style="font-family: monospace;"><?= htmlspecialchars($wire_trans['acct_routing'] ?? 'N/A') ?></span>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label">SWIFT / BIC</span>
                            <span class="receipt-val" style="font-family: monospace;"><?= htmlspecialchars($wire_trans['acct_swift'] ?? 'N/A') ?></span>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label">Destination Country</span>
                            <span class="receipt-val"><?= htmlspecialchars($wire_trans['acct_country'] ?? 'USA') ?></span>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label">Transfer Purpose / Memo</span>
                            <span class="receipt-val"><?= htmlspecialchars($wire_trans['acct_remarks'] ?? 'Fund Transfer') ?></span>
                        </div>
                        <div class="receipt-row" style="border-bottom: none;">
                            <span class="receipt-label">Execution Timestamp</span>
                            <span class="receipt-val"><?= date('F d, Y - h:i A') ?></span>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                        <a href="javascript:window.print()" class="btn-secondary" style="padding: 14px; border-radius: 10px; font-weight: 700; font-size: 14px; text-decoration: none; text-align: center; background: #fff; color: var(--primary); border: 1.5px solid rgba(16, 64, 66, 0.2); display: flex; align-items: center; justify-content: center; gap: 8px;">
                            <i class="fa fa-print"></i> Print Official Receipt
                        </a>
                        <a href="./dashboard.php" class="btn-primary" style="padding: 14px; border-radius: 10px; font-weight: 700; font-size: 14px; text-decoration: none; text-align: center; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 15px rgba(16, 64, 66, 0.2);">
                            <i class="fas fa-home"></i> Return to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
@keyframes pulseBadge {
    0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(175, 255, 26, 0.5); }
    70% { transform: scale(1.05); box-shadow: 0 0 0 14px rgba(175, 255, 26, 0); }
    100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(175, 255, 26, 0); }
}
.receipt-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid rgba(16, 64, 66, 0.06);
}
.receipt-label {
    color: var(--text-muted);
}
.receipt-val {
    color: var(--primary);
    font-weight: 600;
}
</style>

<?php
include_once("layouts/footer.php");
?>
