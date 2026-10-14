<?php
$pageName = "Virtual Card";
include_once("layouts/header.php");
require_once("../include/cardFunction.php");

if($acct_stat != 'active'){
    header("Location:./error.php");
    exit();
}
?>

<div class="main-content">
    <!-- Page Header -->
    <div class="page-header-box">
        <div class="page-header-title-wrap">
            <div class="page-header-icon">
                <i class="fas fa-credit-card"></i>
            </div>
            <div class="page-header-text">
                <h1>Virtual Debit & Credit Cards</h1>
                <div class="page-header-sub">Manage your secure virtual cards, generate instant digital cards, and monitor spending limits.</div>
            </div>
        </div>
        <div class="page-security-pill">
            <i class="fas fa-shield-halved"></i>
            <span>3D Secure 2.0 Protected</span>
        </div>
    </div>

    <div class="dashboard-content">
        <?php
        $sql2 = "SELECT * FROM card WHERE user_id=:user_id";
        $stmt = $conn->prepare($sql2);
        $stmt->execute(['user_id'=>$user_id]);
        $cardCheck = $stmt->fetch(PDO::FETCH_ASSOC);

        if($stmt->rowCount() === 0):
        ?>
            <!-- Virtual Card Application / Generation Form -->
            <div class="transfer-form-container" style="max-width: 720px; margin: 0 auto;">
                <div class="form-title">
                    <i class="fas fa-plus"></i>
                    <span>Generate Instant Virtual Card</span>
                </div>

                <form action="" method="post" id="cardGenForm">
                    <div class="form-group">
                        <label for="name">Cardholder Legal Name</label>
                        <input id="name" maxlength="20" value="<?=$fullName?>" name="card_name" type="text" readonly required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="card_type">Payment Card Network</label>
                            <select name="card_type" id="card_type" onchange="autoGenerateCardNumber()" required>
                                <option value="mastercard" selected>Mastercard Platinum</option>
                                <option value="visa">Visa Signature</option>
                                <option value="american express">American Express</option>
                                <option value="discover">Discover</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="cardnumber">Card Number</label>
                            <div style="display: flex; gap: 10px;">
                                <input id="cardnumber" type="text" inputmode="numeric" name="card_number" readonly required placeholder="Click generate button">
                                <button type="button" id="generatecard" class="btn-card-action" onclick="autoGenerateCardNumber()" style="white-space: nowrap; padding: 0 16px;">
                                    <i class="fas fa-wand-magic-sparkles"></i> Generate
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="expirationdate">Expiration Date (MM/YY)</label>
                            <input id="expirationdate" type="text" inputmode="numeric" name="card_expiration" value="12/28" readonly required>
                        </div>

                        <div class="form-group">
                            <label for="securitycode">Security Code (CVV)</label>
                            <input id="securitycode" type="text" inputmode="numeric" name="security" value="897" readonly required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="card_reason">Issuance Purpose / Note</label>
                        <textarea id="card_reason" name="card_reason" rows="3" placeholder="Explain your intended spending purpose (e.g. Online Subscriptions, Travel Expenses)" style="resize: none;" required></textarea>
                    </div>

                    <button type="submit" class="btn-submit" name="card_generate">
                        <i class="fas fa-check-circle"></i>
                        <span>Submit Card Issuance Request</span>
                    </button>
                </form>
            </div>

            <script>
                function autoGenerateCardNumber() {
                    const cardType = document.getElementById('card_type').value;
                    let prefix = '5214'; // Mastercard prefix
                    if (cardType === 'visa') prefix = '4012';
                    else if (cardType === 'american express') prefix = '3782';
                    else if (cardType === 'discover') prefix = '6011';

                    const seg2 = Math.floor(1000 + Math.random() * 9000);
                    const seg3 = Math.floor(1000 + Math.random() * 9000);
                    const seg4 = Math.floor(1000 + Math.random() * 9000);
                    
                    document.getElementById('cardnumber').value = prefix + ' ' + seg2 + ' ' + seg3 + ' ' + seg4;
                    document.getElementById('securitycode').value = Math.floor(100 + Math.random() * 900);
                }
                document.addEventListener('DOMContentLoaded', autoGenerateCardNumber);
            </script>

        <?php
        else:
            $card_number = explode(' ', $cardCheck['card_number']);
            $card_type = cardTypeName($card_number);
            $cardStatus = getCardStatus($cardCheck);
        ?>
            <!-- Active Card Display & Management -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 28px; margin-bottom: 32px;" class="card-columns-wrap">
                <!-- 3D Realistic Virtual Debit Card -->
                <div>
                    <div class="credit-card" style="height: 240px; display: flex; flex-direction: column; justify-content: space-between;">
                        <div class="card-network">
                            <div class="card-emv-chip"></div>
                            <div class="card-contactless">
                                <i class="fas fa-wifi"></i>
                            </div>
                        </div>

                        <div>
                            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: var(--accent); margin-bottom: 4px;">
                                <?=$card_type?> Virtual Debit Card
                            </div>
                            <div class="card-number" style="font-size: 21px; margin-bottom: 0;">
                                <?=$card_number[0] ?? '••••'?> <?=$card_number[1] ?? '••••'?> <?=$card_number[2] ?? '••••'?> <?=$card_number[3] ?? '••••'?>
                            </div>
                        </div>

                        <div class="card-details">
                            <div class="card-holder">
                                <span>Cardholder</span>
                                <span><?=htmlspecialchars($cardCheck['card_name'])?></span>
                            </div>
                            <div class="card-expiry">
                                <span>Expires</span>
                                <span><?=$cardCheck['card_expiration']?></span>
                            </div>
                            <div>
                                <i class="fab <?php echo (stripos($card_type, 'visa') !== false) ? 'fa-cc-visa' : 'fa-cc-mastercard'; ?>" style="font-size: 32px; color: #ffffff;"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Card Actions Bar -->
                    <form method="POST" style="margin-top: 18px;">
                        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                            <?php if($cardCheck['card_status'] === '1'): ?>
                                <button type="submit" class="btn-card-action" name="pause_card" style="background: var(--warning); color: #000; padding: 10px 18px; font-weight: 700;">
                                    <i class="fas fa-pause"></i>
                                    <span>Freeze Card</span>
                                </button>
                            <?php elseif($cardCheck['card_status'] === '4'): ?>
                                <button type="submit" class="btn-card-action" name="active_card" style="background: var(--success); color: #fff; padding: 10px 18px; font-weight: 700;">
                                    <i class="fas fa-play"></i>
                                    <span>Unfreeze / Activate</span>
                                </button>
                            <?php endif; ?>

                            <a href="mailto:<?=$page['url_email']?>" class="btn-card-action" style="background: #ffffff; color: var(--primary); border: 1.5px solid var(--border-normal); padding: 10px 18px; font-weight: 700;">
                                <i class="fas fa-shield-alt"></i>
                                <span>Report Lost / Stolen</span>
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Card Details Specs Card -->
                <div class="transfer-form-container" style="margin-bottom: 0;">
                    <div class="form-title" style="margin-bottom: 18px;">
                        <i class="fas fa-circle-info"></i>
                        <span>Card Specifications</span>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                        <div class="profile-item-box">
                            <div class="profile-item-label">Status</div>
                            <div class="profile-item-val">
                                <?php 
                                if($cardCheck['card_status'] === '1') {
                                    echo '<span class="status-badge completed"><i class="fas fa-check"></i> Active</span>';
                                } elseif($cardCheck['card_status'] === '4') {
                                    echo '<span class="status-badge pending"><i class="fas fa-pause"></i> Frozen</span>';
                                } elseif($cardCheck['card_status'] === '3') {
                                    echo '<span class="status-badge cancelled"><i class="fas fa-ban"></i> Blocked</span>';
                                } else {
                                    echo '<span class="status-badge pending">Inactive</span>';
                                }
                                ?>
                            </div>
                        </div>

                        <div class="profile-item-box">
                            <div class="profile-item-label">Card Brand</div>
                            <div class="profile-item-val"><?=$card_type?></div>
                        </div>

                        <div class="profile-item-box">
                            <div class="profile-item-label">Monthly Limit</div>
                            <div class="profile-item-val"><?=$currency?><?=number_format($cardCheck['card_limit'] ?? 10000, 2)?></div>
                        </div>

                        <div class="profile-item-box">
                            <div class="profile-item-label">Limit Remaining</div>
                            <div class="profile-item-val" style="color: var(--success);"><?=$currency?><?=number_format($cardCheck['card_limit_remain'] ?? 10000, 2)?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Transaction History -->
            <div class="transactions-section">
                <div class="section-header">
                    <h2>Card Activity & Transactions</h2>
                    <a href="credit-debit_transaction.php" style="font-size: 13px; font-weight: 700; color: var(--primary);">
                        All Activity <i class="fas fa-chevron-right" style="font-size: 11px;"></i>
                    </a>
                </div>

                <?php
                $cardTransSql = "SELECT * FROM transactions WHERE user_id = :user_id AND description LIKE '%card%' ORDER BY trans_id DESC LIMIT 10";
                $cardTransStmt = $conn->prepare($cardTransSql);
                $cardTransStmt->execute(['user_id' => $user_id]);
                $cardTransactions = $cardTransStmt->fetchAll(PDO::FETCH_ASSOC);

                if(count($cardTransactions) > 0):
                ?>
                    <table class="transactions-table">
                        <thead>
                            <tr>
                                <th>Description / Merchant</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cardTransactions as $trans): 
                                $isCredit = ($trans['trans_type'] === '1');
                            ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: var(--primary);"><?=htmlspecialchars($trans['description'])?></div>
                                </td>
                                <td class="table-amt-cell <?=$isCredit ? 'positive' : 'negative'?>">
                                    <?=$isCredit ? '+' : '-'?><?=$currency . number_format($trans['amount'], 2)?>
                                </td>
                                <td style="color: var(--text-secondary); font-size: 13px;">
                                    <?=date('M d, Y', strtotime($trans['created_at']))?>
                                </td>
                                <td>
                                    <span class="status-badge completed">Settled</span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div style="text-align: center; padding: 40px 20px; color: var(--text-muted);">
                        <i class="fas fa-receipt" style="font-size: 32px; margin-bottom: 8px; display: block;"></i>
                        <div style="font-weight: 700; color: var(--primary); margin-bottom: 4px;">No Virtual Card Charges Yet</div>
                        <div style="font-size: 13px;">Online purchases made using your virtual card will reflect here instantly.</div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    @media (max-width: 900px) {
        .card-columns-wrap {
            grid-template-columns: 1fr !important;
        }
    }
</style>

<?php
include_once("layouts/footer.php");
?>
