<?php
/**
 * Finca Unity Bank - Modern Front Header
 * Professional, high-performance, mobile-responsive banking navigation
 */

if (!defined('WEB_TITLE')) {
    $configPath = realpath(dirname(__DIR__) . '/include/config.php');
    if ($configPath && file_exists($configPath)) {
        require_once $configPath;
    }
}

// Dynamic configuration defaults
$siteName    = isset($siteName) ? $siteName : (defined('WEB_TITLE') ? WEB_TITLE : "Finca Unity Bank Plc");
$siteEmail   = isset($siteEmail) ? $siteEmail : (defined('WEB_EMAIL') ? WEB_EMAIL : "info@fincaunitybank.com");
$siteTagline = isset($siteTagline) ? $siteTagline : "Secured Banking & Finance";
$sitePhone   = isset($sitePhone) ? $sitePhone : "+1 (800) 492-3820";
$siteAddress = isset($siteAddress) ? $siteAddress : "100 Financial Plaza, Wall St, New York, NY 10005";
$siteLink    = isset($siteLink) ? $siteLink : (defined('WEB_URL') ? WEB_URL : ".");

// Current page detection
$pageName = isset($pageName) ? $pageName : "Home";
$currentPageKey = strtolower(trim($pageName));
if ($currentPageKey === 'index' || $currentPageKey === '') {
    $currentPageKey = 'home';
}

// Navigation structure
$menus = [
    "home" => [
        "title" => "Home",
        "link" => "/"
    ],
    "features" => [
        "title" => "Features",
        "link" => "features.php"
    ],
    "about" => [
        "title" => "About",
        "link" => "about.php"
    ],
    "contact" => [
        "title" => "Contact",
        "link" => "contact.php"
    ],
    "legal" => [
        "title" => "Legal",
        "link" => "legal.php"
    ]
];

function renderFrontNav($menus, $currentPageKey) {
    foreach ($menus as $key => $menu) {
        $isActive = ($currentPageKey === strtolower($key));
        $activeClass = $isActive ? "active" : "";
        $ariaCurrent = $isActive ? 'aria-current="page"' : "";
        // Support both root "/" and relative "index.php" seamlessly
        $href = ($menu["link"] === '/') ? 'index.php' : htmlspecialchars($menu["link"]);
        
        echo '<li class="fub-nav-item">';
        echo '<a href="' . $href . '" class="fub-nav-link ' . $activeClass . '" ' . $ariaCurrent . ' id="nav-' . htmlspecialchars($key) . '">';
        echo '<span>' . htmlspecialchars($menu["title"]) . '</span>';
        echo '</a>';
        echo '</li>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= htmlspecialchars($pageName) ?> | <?= htmlspecialchars($siteName) ?> - <?= htmlspecialchars($siteTagline) ?></title>
    
    <!-- Meta SEO & Open Graph -->
    <meta name="description" content="<?= htmlspecialchars($siteName) ?> delivers institutional-grade commercial, personal, and digital treasury banking with 256-bit encryption, high-yield vaults, and global transfers.">
    <meta name="keywords" content="banking, digital bank, high yield savings, business accounts, international wire, commercial lending, <?= htmlspecialchars($siteName) ?>">
    <meta name="theme-color" content="#002C14">
    <meta property="og:title" content="<?= htmlspecialchars($pageName) ?> | <?= htmlspecialchars($siteName) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($siteTagline) ?>">
    <meta property="og:type" content="website">
    
    <!-- Favicon -->
    <?php $siteFaviconUrl = (defined('WEB_URL') ? WEB_URL : '') . '/assets/img/favicon.png'; ?>
    <link rel="icon" type="image/png" href="<?= htmlspecialchars($siteFaviconUrl) ?>">
    <link rel="apple-touch-icon" href="<?= htmlspecialchars($siteFaviconUrl) ?>">

    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Modern Front Theme Stylesheet -->
    <link rel="stylesheet" href="css/front-theme.css">

</head>
<body>

    <!-- Ambient Top Glow -->
    <div class="ambient-glow ambient-glow-lime" style="width: 500px; height: 500px; top: -200px; left: 10%;"></div>
    <div class="ambient-glow ambient-glow-emerald" style="width: 650px; height: 650px; top: -150px; right: 5%;"></div>

    <!-- Top Utility Bar -->
    <div class="fub-topbar">
        <div class="fub-container">
            <div class="fub-topbar-content">
                <div class="fub-topbar-badge">
                    <span class="fub-badge-dot"></span>
                    <span>FDIC Insured &bull; 256-Bit SSL Encrypted Banking &bull; Member Federal Reserve System</span>
                </div>
                <div class="fub-topbar-info">
                    <a href="tel:<?= preg_replace('/[^0-9+]/', '', $sitePhone) ?>">
                        <i class="fa-solid fa-headset"></i>
                        <span>Concierge: <?= htmlspecialchars($sitePhone) ?></span>
                    </a>
                    <a href="mailto:<?= htmlspecialchars($siteEmail) ?>">
                        <i class="fa-regular fa-envelope"></i>
                        <span><?= htmlspecialchars($siteEmail) ?></span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="fub-header" id="fubMainHeader">
        <div class="fub-container">
            <nav class="fub-navbar" aria-label="Main Navigation">
                <!-- Brand Logo -->
                <a href="index.php" class="fub-brand" title="<?= htmlspecialchars($siteName) ?>">
                    <img src="assets/img/logo.png" alt="<?= htmlspecialchars($siteName) ?>" class="fub-brand-logo" onerror="this.style.display='none'; document.getElementById('brandFallbackLogo').style.display='flex';">
                    <div id="brandFallbackLogo" class="fub-brand-fallback" style="display:none;">
                        <div class="fub-brand-icon-box">F</div>
                        <span><?= htmlspecialchars($siteName) ?></span>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <ul class="fub-nav-menu" id="primaryNavMenu">
                    <?php renderFrontNav($menus, $currentPageKey); ?>
                </ul>

                <!-- Desktop CTA Actions -->
                <div class="fub-nav-actions">
                    <a href="member-portal.php" class="fub-btn fub-btn-glass fub-btn-sm" id="btnHeaderSignIn">
                        <i class="fa-solid fa-lock"></i>
                        <span>Online Banking</span>
                    </a>
                    <a href="signup.php" class="fub-btn fub-btn-primary fub-btn-sm" id="btnHeaderOpenAccount">
                        <i class="fa-solid fa-user-plus"></i>
                        <span>Open Account</span>
                    </a>

                    <!-- Mobile Hamburger -->
                    <button type="button" class="fub-hamburger" id="fubHamburgerBtn" aria-label="Toggle Navigation Menu">
                        <i class="fa-solid fa-bars" id="hamburgerIcon"></i>
                    </button>
                </div>
            </nav>
        </div>
    </header>

    <!-- Mobile Slide-out Drawer Backdrop -->
    <div class="fub-drawer-backdrop" id="fubDrawerBackdrop"></div>

    <!-- Mobile Drawer Menu -->
    <aside class="fub-drawer" id="fubMobileDrawer" aria-label="Mobile Navigation">
        <div>
            <div class="fub-drawer-head">
                <a href="index.php" class="fub-brand">
                    <div class="fub-brand-fallback">
                        <div class="fub-brand-icon-box">F</div>
                        <span style="font-size:1.1rem;"><?= htmlspecialchars($siteName) ?></span>
                    </div>
                </a>
                <button type="button" class="fub-drawer-close" id="fubDrawerCloseBtn" aria-label="Close menu">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Mobile Nav Items -->
            <ul class="fub-drawer-links">
                <?php renderFrontNav($menus, $currentPageKey); ?>
            </ul>
        </div>

        <!-- Drawer Footer CTAs -->
        <div class="fub-drawer-foot">
            <a href="member-portal.php" class="fub-btn fub-btn-outline" style="width: 100%;">
                <i class="fa-solid fa-arrow-right-to-bracket"></i>
                <span>Online Banking Sign In</span>
            </a>
            <a href="signup.php" class="fub-btn fub-btn-primary" style="width: 100%;">
                <i class="fa-solid fa-bolt"></i>
                <span>Open New Account</span>
            </a>
            
            <div style="font-size: 0.8rem; color: var(--c-text-dim); text-align: center; margin-top: 10px;">
                <p><i class="fa-solid fa-phone"></i> <?= htmlspecialchars($sitePhone) ?></p>
                <p><i class="fa-solid fa-shield-halved"></i> 256-Bit SSL Protection</p>
            </div>
        </div>
    </aside>
