<?php
require_once('../include/config.php');
$conn = dbConnect();
$stmt = $conn->prepare("SELECT * FROM settings WHERE id = '1'");
$stmt->execute();
$page = $stmt->fetch(PDO::FETCH_ASSOC);
$siteName = $page['url_name'] ?? WEB_TITLE;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Created Successfully</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root { --primary: #104042; --accent: #afff1a; --gold: #FFD200; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;
            background: #f0f4f4;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            background-image: radial-gradient(at 0% 0%, rgba(16,64,66,.06) 0px, transparent 50%),
                              radial-gradient(at 100% 100%, rgba(175,255,26,.08) 0px, transparent 50%);
        }
        .card {
            background: #fff;
            border-radius: 28px;
            box-shadow: 0 24px 60px -12px rgba(16,64,66,.14);
            border: 1px solid rgba(16,64,66,.08);
            max-width: 580px;
            width: 100%;
            overflow: hidden;
            animation: slideUp .5s cubic-bezier(.4,0,.2,1);
        }
        @keyframes slideUp { from { opacity:0; transform:translateY(24px); } to { opacity:1; transform:translateY(0); } }
        .card-header {
            background: linear-gradient(135deg, var(--primary) 0%, #0d3436 100%);
            padding: 50px 32px 40px;
            text-align: center;
        }
        .icon-wrap {
            width: 90px; height: 90px; border-radius: 50%;
            background: rgba(175,255,26,.12);
            border: 2px solid var(--accent);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            animation: popIn .6s .2s both;
        }
        @keyframes popIn { from { transform:scale(0); opacity:0; } to { transform:scale(1); opacity:1; } }
        .icon-wrap i { font-size: 38px; color: var(--accent); }
        .card-header h1 { font-size: 26px; font-weight: 800; color: #fff; margin-bottom: 8px; }
        .card-header p { font-size: 14px; color: rgba(255,255,255,.72); line-height: 1.6; }
        .card-body { padding: 36px 36px 40px; }
        .info-block {
            background: rgba(16,64,66,.04);
            border: 1px solid rgba(16,64,66,.1);
            border-left: 4px solid var(--accent);
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 24px;
        }
        .info-title {
            font-size: 12px; font-weight: 800; color: var(--primary);
            text-transform: uppercase; letter-spacing: .8px;
            margin-bottom: 14px; display: flex; align-items: center; gap: 8px;
        }
        .info-title i { color: var(--accent); }
        .step-list { list-style: none; display: flex; flex-direction: column; gap: 12px; }
        .step-list li { display: flex; align-items: flex-start; gap: 12px; font-size: 14px; color: #3a5a5c; line-height: 1.5; }
        .num { min-width:24px; height:24px; border-radius:50%; background:var(--primary); color:var(--accent); font-size:11px; font-weight:800; display:flex; align-items:center; justify-content:center; flex-shrink:0; margin-top:1px; }
        .spam-note {
            background: rgba(255,210,0,.1); border: 1px solid rgba(255,210,0,.4);
            border-radius: 10px; padding: 14px 18px; font-size: 13px; color: #7a5c00;
            display: flex; align-items: center; gap: 10px; margin-bottom: 28px;
        }
        .spam-note i { font-size: 18px; color: var(--gold); flex-shrink:0; }
        .btn-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .btn-a {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            background: var(--primary); color: #fff; text-decoration: none;
            font-size: 14px; font-weight: 700; padding: 14px 20px;
            border-radius: 12px; transition: all .2s;
            box-shadow: 0 4px 16px rgba(16,64,66,.22);
        }
        .btn-a:hover { background: #0d3436; transform: translateY(-1px); }
        .btn-b {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            background: #fff; color: var(--primary); text-decoration: none;
            font-size: 14px; font-weight: 700; padding: 14px 20px;
            border-radius: 12px; border: 1.5px solid rgba(16,64,66,.2); transition: all .2s;
        }
        .btn-b:hover { border-color: var(--primary); background: rgba(16,64,66,.04); }
        .redirect-note { text-align: center; font-size: 12px; color: #8a9e9f; margin-top: 18px; }
        .cval { font-weight: 700; color: var(--primary); }
        @media (max-width: 480px) { .card-body { padding: 24px 18px 30px; } .btn-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<div class="card">
    <div class="card-header">
        <div class="icon-wrap"><i class="fas fa-check"></i></div>
        <h1>Account Created!</h1>
        <p>Your <?php echo htmlspecialchars($siteName); ?> banking account has been<br>successfully submitted for review.</p>
    </div>
    <div class="card-body">
        <div class="info-block">
            <div class="info-title"><i class="fas fa-shield-alt"></i> Account Activation Next Steps</div>
            <ul class="step-list">
                <li><span class="num">1</span><span>A <strong>Welcome &amp; Credentials</strong> email has been sent to your registered address with your account number and temporary login credentials.</span></li>
                <li><span class="num">2</span><span><strong>Step 2 &mdash; Identity Verification (KYC):</strong> In compliance with federal banking regulations, log in to your account and submit your <strong>Government ID &amp; Live Selfie</strong> in the user portal to unlock transfer capabilities.</span></li>
                <li><span class="num">3</span><span>Once your KYC is approved by compliance, you will have unrestricted access to domestic clearing, international wire transfers, and online card services.</span></li>
            </ul>
        </div>
        <div class="spam-note">
            <i class="fas fa-triangle-exclamation"></i>
            <span><strong>Can't find the email?</strong> Check your <strong>Spam</strong>, <strong>Junk</strong>, or <strong>Promotions</strong> folder and mark it as "Not Spam".</span>
        </div>
        <div class="btn-row">
            <a href="<?php echo WEB_URL; ?>/member-portal.php" class="btn-a"><i class="fas fa-id-card"></i> Login &amp; Complete KYC</a>
            <a href="<?php echo WEB_URL; ?>" class="btn-b"><i class="fas fa-home"></i> Back to Home</a>
        </div>
        <p class="redirect-note">Redirecting to login in <span class="cval" id="cd">15</span> seconds&hellip;</p>
    </div>
</div>
<script>
var s = 15, el = document.getElementById('cd');
var t = setInterval(function(){ s--; if(el) el.textContent=s; if(s<=0){ clearInterval(t); window.location.href='<?php echo WEB_URL; ?>/member-portal.php'; } }, 1000);
</script>
<?php if(function_exists('support_plugin')) support_plugin(); ?>
<?php if(function_exists('translator_script')) translator_script(); ?>
</body>
</html>

