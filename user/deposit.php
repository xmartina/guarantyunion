<?php
$pageName = "Funding";
include("../include/vendor/autoload.php");
include_once("layouts/header.php");

// virtual deposit details
$sql7 = "SELECT * FROM v_bank WHERE id='48' ";
$stmt7 = $conn->prepare($sql7);
$stmt7->execute();

$deposit = $stmt7->fetch(PDO::FETCH_ASSOC);

$routine_no = $deposit['routine_no'] ?? '021000021';
$bank_name = $deposit['bank_name'] ?? 'Finca Unity Clearing Bank';
$swift_code = $deposit['swift_code'] ?? 'FUNCUS33XXX';
$acct_no = $deposit['acct_no'] ?? '8849204819';

$email = $row['acct_email'];

if(isset($_POST['deposit'])) {
    $amount = $_POST['amount'];
    $crypto_name = $_POST['crypto_name'];
    $wallet_address = $_POST['wallet_address'];
    $acct_id = userDetails('id');

    if (empty($amount) || empty($crypto_name) || empty($wallet_address)) {
        notify_alert('Fill Required Form', 'danger', '3000', 'Close');
    } else if(empty($_FILES['image'])){
        notify_alert('Upload Payment Screenshot', 'danger', '3000', 'Close');
    } else {
        if (isset($_FILES['image'])) {
            $file = $_FILES['image'];
            $name = $file['name'];
            $path = pathinfo($name, PATHINFO_EXTENSION);
            $allowed = array('jpg', 'png', 'jpeg');

            $folder = "../assets/deposit/";
            $n = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "", $name);
            $destination = $folder . $n;
        }

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            if ($acct_stat === 'hold') {
                toast_alert('error', 'Account on Hold Contact Support for more info');
            } elseif ($amount < 0) {
                toast_alert('error', 'Invalid amount entered');
            } elseif ($amount < $trans_limit_min) {
                toast_alert('error', 'Amount Less than Deposit Limit');
            } elseif ($amount > $trans_limit_max) {
                toast_alert('error', 'Amount greater than Deposit Limit');
            } else {
                $reference_id = uniqid('DEP');
                $deposited = "INSERT INTO deposit (amount,user_id,wallet_address,crypto_id,image,refrence_id) VALUES (:amount,:user_id,:wallet_address,:crypto_id,:image,:refrence_id)";
                $stmt = $conn->prepare($deposited);

                $stmt->execute([
                    'amount' => $amount,
                    'user_id' => $acct_id,
                    'wallet_address' => $wallet_address,
                    'crypto_id' => $crypto_name,
                    'image' => $n,
                    'refrence_id' => $reference_id
                ]);

                $sql = "SELECT d.*, c.crypto_name FROM deposit d INNER JOIN crypto_currency c ON d.crypto_id = c.id WHERE d.user_id =:acct_id ORDER BY d.d_id DESC LIMIT 1";
                $stmt = $conn->prepare($sql);
                $stmt->execute(['acct_id' => $acct_id]);

                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                $trans_id = $result['refrence_id'];
                $crypto_name_val = $result['crypto_name'];

                $APP_NAME = $pageTitle;
                $message = $sendMail->depositMsg($currency, $amount, $crypto_name_val, $fullName, $trans_id, $APP_NAME);
                $subject = "[DEPOSIT] - $APP_NAME";
                $email_message->send_mail($email, $message, $subject);

                $subject = "[PENDING DEPOSIT] - $APP_NAME";
                $email_message->send_mail(WEB_EMAIL, $message, $subject);

                toast_alert("success", "Your deposit has been submitted and is processing.", "Submitted");
            }
        } else {
            toast_alert("error", "Error uploading receipt. Please try again.");
        }
    }
}
?>

<div id="content" class="main-content">
    <div class="layout-px-spacing">

        <!-- Page Header -->
        <div class="page-header-box">
            <div class="page-title">
                <h1>Deposit & Account Funding</h1>
                <p>Add funds to your account via cryptocurrency transfer or virtual bank wire.</p>
            </div>
            <div class="page-badge">
                <i class="fas fa-wallet"></i> Balance: <?= $currency . number_format($acct_balance, 2) ?>
            </div>
        </div>

        <?php if($acct_stat === 'active'): ?>

        <!-- Deposit Methods Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div class="deposit-method-card active" id="method-crypto" onclick="switchDepositMethod('crypto')">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                    <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(175, 255, 26, 0.15); color: var(--accent); display: flex; align-items: center; justify-content: center; font-size: 22px;">
                        <i class="fas fa-coins"></i>
                    </div>
                    <span style="background: rgba(175, 255, 26, 0.2); color: #0d4530; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px; text-transform: uppercase;">Instant</span>
                </div>
                <h3 style="font-size: 17px; font-weight: 700; color: var(--primary); margin-bottom: 6px;">Crypto Deposit</h3>
                <p style="font-size: 13px; color: var(--text-muted); margin: 0;">Fund seamlessly via Bitcoin, Ethereum, USDT, and popular cryptocurrencies.</p>
            </div>

            <?php if($page['bank_deposit'] === '1'): ?>
            <div class="deposit-method-card" id="method-bank" onclick="switchDepositMethod('bank')">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                    <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(255, 210, 0, 0.15); color: #d4a300; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                        <i class="fas fa-university"></i>
                    </div>
                    <span style="background: rgba(255, 210, 0, 0.2); color: #856404; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px; text-transform: uppercase;">Direct Wire</span>
                </div>
                <h3 style="font-size: 17px; font-weight: 700; color: var(--primary); margin-bottom: 6px;">Bank Wire Transfer</h3>
                <p style="font-size: 13px; color: var(--text-muted); margin: 0;">Deposit directly into our institutional depository bank account.</p>
            </div>
            <?php endif; ?>

            <div class="deposit-method-card" style="opacity: 0.65; cursor: not-allowed;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                    <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(16, 64, 66, 0.08); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 22px;">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <span style="background: rgba(16, 64, 66, 0.1); color: var(--primary); font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px; text-transform: uppercase;">Upcoming</span>
                </div>
                <h3 style="font-size: 17px; font-weight: 700; color: var(--primary); margin-bottom: 6px;">Card Top-Up</h3>
                <p style="font-size: 13px; color: var(--text-muted); margin: 0;">Instant top-up using Visa, Mastercard, or Apple Pay gateway.</p>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1.6fr 1fr; gap: 30px;" id="deposit-content-grid">
            <!-- Left: Deposit Panels -->
            <div>
                <!-- Crypto Deposit Form Section -->
                <div id="crypto-panel" class="transfer-form-container" style="display: block;">
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-coins"></i>
                            Cryptocurrency Funding Form
                        </div>

                        <form method="POST" enctype="multipart/form-data" id="cryptoDepositForm">
                            <div class="form-group">
                                <label for="amount">Deposit Amount (<?= $currency ?>)</label>
                                <div style="position: relative;">
                                    <span style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); font-weight: 700; color: var(--primary); font-size: 16px;"><?= $currency ?></span>
                                    <input type="number" step="any" class="form-control" name="amount" id="amount" placeholder="e.g. 5000.00" style="padding-left: 36px; font-size: 16px; font-weight: 600;" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="crypto_select">Select Cryptocurrency</label>
                                    <select name="crypto_name" id="crypto_select" class="form-control" onchange="crypto_type(this.value)" required>
                                        <option value="">-- Choose Asset --</option>
                                        <?php
                                        $sql = $conn->query("SELECT * FROM crypto_currency ORDER BY crypto_name");
                                        $data = [];
                                        while($rs = $sql->fetch(PDO::FETCH_ASSOC)){
                                            $data[] = array(
                                                'id' => $rs['id'],
                                                'wallet_address' => $rs['wallet_address'],
                                                'name' => $rs['crypto_name']
                                            );
                                            ?>
                                            <option value="<?= $rs['id'] ?>"><?= ucwords($rs['crypto_name']) ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="wallet_address">Destination Wallet Address</label>
                                    <div style="display: flex; gap: 8px;">
                                        <input type="text" class="form-control" name="wallet_address" id="wallet_address" placeholder="Select crypto to generate address" readonly required style="font-family: monospace; font-size: 13px; font-weight: 600; background: rgba(16, 64, 66, 0.04);">
                                        <button type="button" class="btn-primary" id="copyWalletBtn" onclick="copyDepositWallet()" style="padding: 10px 18px; border-radius: 10px; white-space: nowrap; font-size: 13px; display: inline-flex; align-items: center; gap: 6px;">
                                            <i class="fas fa-copy"></i> Copy
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Dynamic Wallet Display Box -->
                            <div id="wallet-preview-box" style="display: none; background: linear-gradient(135deg, rgba(16, 64, 66, 0.04) 0%, rgba(175, 255, 26, 0.06) 100%); border: 1.5px dashed rgba(16, 64, 66, 0.2); border-radius: 12px; padding: 20px; margin-bottom: 24px;">
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <i class="fas fa-qrcode" style="font-size: 20px; color: var(--primary);"></i>
                                        <span style="font-size: 13px; font-weight: 700; color: var(--primary);" id="selected-crypto-label">Asset Address</span>
                                    </div>
                                    <span style="font-size: 11px; background: #fff; padding: 3px 8px; border-radius: 6px; color: var(--text-muted); border: 1px solid rgba(16, 64, 66, 0.1);">Network Verified</span>
                                </div>
                                <div style="font-family: monospace; font-size: 14px; font-weight: 600; color: var(--primary); word-break: break-all; background: #fff; padding: 12px 14px; border-radius: 8px; border: 1px solid rgba(16, 64, 66, 0.1);" id="displayed-wallet-str">
                                    Please select cryptocurrency above...
                                </div>
                                <p style="font-size: 12px; color: var(--text-muted); margin: 10px 0 0; display: flex; align-items: center; gap: 6px;">
                                    <i class="fas fa-info-circle" style="color: var(--gold);"></i> Only send the specified cryptocurrency to this address. Sending other assets will result in permanent loss.
                                </p>
                            </div>

                            <!-- Payment Proof Screenshot Dropzone -->
                            <div class="form-group">
                                <label>Upload Payment Proof / Transaction Screenshot</label>
                                <div id="dropzone" style="border: 2px dashed rgba(16, 64, 66, 0.25); border-radius: 12px; padding: 25px; text-align: center; cursor: pointer; transition: all 0.25s ease; background: rgba(16, 64, 66, 0.02);" onclick="document.getElementById('deposit_proof_file').click()">
                                    <input type="file" name="image" id="deposit_proof_file" accept="image/*" style="display: none;" required onchange="handleProofPreview(this)">
                                    <div id="dropzone-empty">
                                        <div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(16, 64, 66, 0.06); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 22px; margin: 0 auto 12px;">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                        </div>
                                        <div style="font-weight: 600; font-size: 14px; color: var(--primary); margin-bottom: 4px;">Click to select or drag screenshot here</div>
                                        <div style="font-size: 12px; color: var(--text-muted);">Supports JPG, PNG or JPEG (Max 10MB)</div>
                                    </div>
                                    <div id="dropzone-preview" style="display: none;">
                                        <img id="preview-img" src="" alt="Proof Preview" style="max-height: 180px; max-width: 100%; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); margin-bottom: 10px;">
                                        <div style="font-size: 13px; font-weight: 600; color: var(--primary);" id="preview-filename">filename.png</div>
                                        <button type="button" onclick="event.stopPropagation(); removeProof();" style="margin-top: 8px; background: rgba(220, 53, 69, 0.1); color: #dc3545; border: none; padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                            <i class="fas fa-trash-alt"></i> Remove Image
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" name="deposit" class="btn-primary" style="width: 100%; padding: 15px; font-size: 16px; font-weight: 700; border-radius: 10px; display: flex; align-items: center; justify-content: center; gap: 10px; margin-top: 25px; box-shadow: 0 6px 18px rgba(16, 64, 66, 0.2);">
                                <i class="fas fa-check-circle"></i> Submit Deposit Request
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Bank Wire Details Section (Interactive Display) -->
                <?php if($page['bank_deposit'] === '1'): ?>
                <div id="bank-panel" class="transfer-form-container" style="display: none;">
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-university"></i>
                            Institutional Depository Bank Information
                        </div>
                        <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 24px;">
                            Initiate a wire transfer from your local banking app or branch using the verified clearing details below. Reference your Account Number <strong><?= $row['acct_no'] ?></strong> in memo field.
                        </p>

                        <div style="background: rgba(16, 64, 66, 0.03); border: 1px solid rgba(16, 64, 66, 0.12); border-radius: 12px; overflow: hidden; margin-bottom: 24px;">
                            <div class="wire-detail-row">
                                <span class="wire-detail-label">Beneficiary Bank Name</span>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <span class="wire-detail-val" id="val-bname"><?= htmlspecialchars($bank_name) ?></span>
                                    <button class="copy-tiny-btn" onclick="copyWireField('val-bname')"><i class="fas fa-copy"></i></button>
                                </div>
                            </div>
                            <div class="wire-detail-row">
                                <span class="wire-detail-label">Account Number / IBAN</span>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <span class="wire-detail-val" id="val-acct"><?= htmlspecialchars($acct_no) ?></span>
                                    <button class="copy-tiny-btn" onclick="copyWireField('val-acct')"><i class="fas fa-copy"></i></button>
                                </div>
                            </div>
                            <div class="wire-detail-row">
                                <span class="wire-detail-label">Routing / Transit Number</span>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <span class="wire-detail-val" id="val-rout"><?= htmlspecialchars($routine_no) ?></span>
                                    <button class="copy-tiny-btn" onclick="copyWireField('val-rout')"><i class="fas fa-copy"></i></button>
                                </div>
                            </div>
                            <div class="wire-detail-row" style="border-bottom: none;">
                                <span class="wire-detail-label">SWIFT / BIC Code</span>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <span class="wire-detail-val" id="val-swift"><?= htmlspecialchars($swift_code) ?></span>
                                    <button class="copy-tiny-btn" onclick="copyWireField('val-swift')"><i class="fas fa-copy"></i></button>
                                </div>
                            </div>
                        </div>

                        <div style="background: rgba(255, 210, 0, 0.1); border-left: 4px solid var(--gold); border-radius: 8px; padding: 16px; margin-bottom: 20px;">
                            <div style="font-weight: 700; font-size: 13px; color: var(--primary); margin-bottom: 4px;">Transfer Memo Instruction:</div>
                            <div style="font-size: 13px; color: var(--text-dark);">
                                Include <code><?= $row['acct_no'] ?> - <?= $fullName ?></code> in the transfer reference memo so our treasury desk routes your funds immediately.
                            </div>
                        </div>

                        <button type="button" onclick="switchDepositMethod('crypto')" class="btn-primary" style="padding: 12px 20px; font-size: 14px; border-radius: 8px;">
                            <i class="fas fa-arrow-left"></i> Return to Crypto Funding
                        </button>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Right: Deposit Guidelines & Support -->
            <div>
                <!-- Security Card -->
                <div class="form-section" style="background: #fff; border-radius: 16px; padding: 25px; box-shadow: 0 4px 18px rgba(16, 64, 66, 0.06); border: 1px solid rgba(16, 64, 66, 0.08); margin-bottom: 24px;">
                    <h3 style="font-size: 16px; font-weight: 700; color: var(--primary); margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-shield-alt" style="color: var(--accent);"></i> Funding Guidelines
                    </h3>
                    <ul style="list-style: none; padding: 0; margin: 0; font-size: 13px; color: var(--text-dark); line-height: 1.6;">
                        <li style="margin-bottom: 12px; display: flex; align-items: flex-start; gap: 8px;">
                            <i class="fas fa-check-circle" style="color: var(--accent); margin-top: 3px;"></i>
                            <span>Deposits are verified upon <strong>1-3 network confirmations</strong> on the corresponding blockchain ledger.</span>
                        </li>
                        <li style="margin-bottom: 12px; display: flex; align-items: flex-start; gap: 8px;">
                            <i class="fas fa-check-circle" style="color: var(--accent); margin-top: 3px;"></i>
                            <span>Always attach a clear screenshot showing the transaction hash (TxID) and sent amount.</span>
                        </li>
                        <li style="margin-bottom: 12px; display: flex; align-items: flex-start; gap: 8px;">
                            <i class="fas fa-check-circle" style="color: var(--accent); margin-top: 3px;"></i>
                            <span>Funds are instantly credited to your primary checking account once treasury audit confirms receipt.</span>
                        </li>
                        <li style="display: flex; align-items: flex-start; gap: 8px;">
                            <i class="fas fa-check-circle" style="color: var(--accent); margin-top: 3px;"></i>
                            <span>Zero deposit fees charged on inbound digital asset transfers.</span>
                        </li>
                    </ul>
                </div>

                <!-- Help Card -->
                <div class="form-section" style="background: linear-gradient(135deg, var(--primary) 0%, #0d3436 100%); border-radius: 16px; padding: 25px; color: #fff; box-shadow: 0 8px 24px rgba(16, 64, 66, 0.2);">
                    <div style="font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: var(--accent); font-weight: 700; margin-bottom: 8px;">
                        Need Assistance?
                    </div>
                    <h4 style="font-size: 17px; font-weight: 700; margin-bottom: 10px; color: #fff;">
                        Dedicated Treasury Desk
                    </h4>
                    <p style="font-size: 13px; opacity: 0.85; line-height: 1.5; margin-bottom: 18px;">
                        Have questions about large volume transfers or international bank wires? Our live specialists are standing by 24/7.
                    </p>
                    <a href="mailto:<?= htmlspecialchars($url_email) ?>" style="display: inline-flex; align-items: center; gap: 8px; background: var(--accent); color: var(--primary); padding: 10px 18px; border-radius: 8px; font-size: 13px; font-weight: 700; text-decoration: none;">
                        <i class="fas fa-envelope"></i> Contact Support
                    </a>
                </div>
            </div>
        </div>

        <?php else: ?>
        <!-- Account Restricted Notice -->
        <div style="background: #fff; border-radius: 16px; padding: 35px; border-left: 5px solid #dc3545; box-shadow: 0 6px 20px rgba(0,0,0,0.06); display: flex; align-items: center; gap: 20px;">
            <div style="width: 60px; height: 60px; border-radius: 50%; background: rgba(220, 53, 69, 0.1); color: #dc3545; display: flex; align-items: center; justify-content: center; font-size: 28px; flex-shrink: 0;">
                <i class="fas fa-lock"></i>
            </div>
            <div>
                <h3 style="font-size: 18px; font-weight: 700; color: #dc3545; margin-bottom: 6px;">Account Inactive or On Hold</h3>
                <p style="font-size: 14px; color: var(--text-muted); margin: 0 0 14px;">Funding features are currently restricted on this account. Please get in touch with customer compliance.</p>
                <a href="mailto:<?= htmlspecialchars($url_email) ?>" class="btn-primary" style="padding: 9px 18px; font-size: 13px; border-radius: 8px; text-decoration: none;">Contact Support Desk</a>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<style>
.deposit-method-card {
    background: #fff;
    border: 2px solid rgba(16, 64, 66, 0.1);
    border-radius: 16px;
    padding: 22px;
    cursor: pointer;
    transition: all 0.25s ease;
    box-shadow: 0 4px 15px rgba(16, 64, 66, 0.04);
}
.deposit-method-card:hover {
    border-color: var(--primary);
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(16, 64, 66, 0.1);
}
.deposit-method-card.active {
    border-color: var(--primary);
    background: linear-gradient(180deg, #ffffff 0%, rgba(16, 64, 66, 0.02) 100%);
    box-shadow: 0 0 0 1px var(--primary), 0 8px 24px rgba(16, 64, 66, 0.08);
}
.wire-detail-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 18px;
    border-bottom: 1px solid rgba(16, 64, 66, 0.08);
}
.wire-detail-label {
    font-size: 13px;
    color: var(--text-muted);
    font-weight: 500;
}
.wire-detail-val {
    font-size: 14px;
    font-weight: 700;
    color: var(--primary);
}
.copy-tiny-btn {
    background: rgba(16, 64, 66, 0.06);
    border: none;
    color: var(--primary);
    padding: 5px 8px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 11px;
    transition: all 0.2s;
}
.copy-tiny-btn:hover {
    background: var(--primary);
    color: #fff;
}
@media (max-width: 992px) {
    #deposit-content-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>

<script>
const cryptoData = <?= json_encode($data ?? []) ?>;

function crypto_type(val) {
    const walletField = document.getElementById('wallet_address');
    const previewBox = document.getElementById('wallet-preview-box');
    const label = document.getElementById('selected-crypto-label');
    const displayedStr = document.getElementById('displayed-wallet-str');

    if (val) {
        const item = cryptoData.find(c => c.id == val);
        if (item) {
            walletField.value = item.wallet_address;
            displayedStr.innerText = item.wallet_address;
            label.innerText = item.name + ' Receiving Address';
            previewBox.style.display = 'block';
            return;
        }
    }
    walletField.value = '';
    previewBox.style.display = 'none';
}

function copyDepositWallet() {
    const val = document.getElementById('wallet_address').value;
    if (!val) {
        alert('Please choose a cryptocurrency first.');
        return;
    }
    navigator.clipboard.writeText(val).then(() => {
        const btn = document.getElementById('copyWalletBtn');
        const orig = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
        setTimeout(() => { btn.innerHTML = orig; }, 2000);
    });
}

function copyWireField(elementId) {
    const txt = document.getElementById(elementId).innerText;
    navigator.clipboard.writeText(txt).then(() => {
        alert('Copied: ' + txt);
    });
}

function switchDepositMethod(method) {
    const cryptoCard = document.getElementById('method-crypto');
    const bankCard = document.getElementById('method-bank');
    const cryptoPanel = document.getElementById('crypto-panel');
    const bankPanel = document.getElementById('bank-panel');

    if (method === 'bank' && bankPanel) {
        cryptoCard.classList.remove('active');
        bankCard.classList.add('active');
        cryptoPanel.style.display = 'none';
        bankPanel.style.display = 'block';
    } else {
        cryptoCard.classList.add('active');
        if (bankCard) bankCard.classList.remove('active');
        cryptoPanel.style.display = 'block';
        if (bankPanel) bankPanel.style.display = 'none';
    }
}

function handleProofPreview(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('preview-filename').innerText = file.name;
            document.getElementById('dropzone-empty').style.display = 'none';
            document.getElementById('dropzone-preview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
}

function removeProof() {
    document.getElementById('deposit_proof_file').value = '';
    document.getElementById('preview-img').src = '';
    document.getElementById('dropzone-empty').style.display = 'block';
    document.getElementById('dropzone-preview').style.display = 'none';
}
</script>

<?php
include_once('layouts/footer.php');
?>
