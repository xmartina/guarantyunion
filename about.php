<?php
if (!defined('WEB_TITLE')) { require_once __DIR__ . '/include/config.php'; }
$pageName = "About";
require_once __DIR__ . '/layout/front_header.php';
?>

<!-- ==========================================================================
     ABOUT HERO SECTION (Image 1: in-1.webp)
     ========================================================================== -->
<section class="fub-section" style="padding-top: 50px; padding-bottom: 70px;">
    <div class="fub-container">
        <div class="fub-grid-2">
            <div>
                <span class="fub-badge" style="margin-bottom: 20px;">
                    <span class="fub-badge-dot"></span> About <?= htmlspecialchars($siteName) ?>
                </span>

                <h1 class="fub-title-hero">
                    Pioneering Financial Freedom <span>Through Trust & Innovation</span>
                </h1>

                <p class="fub-subtitle" style="margin-bottom: 32px;">
                    <?= htmlspecialchars($siteName) ?> was established to merge the unyielding stability of tier-one depository institutions with the speed, transparency, and intelligence of modern financial technology.
                </p>

                <div style="display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 36px;">
                    <a href="signup.php" class="fub-btn fub-btn-primary fub-btn-lg">
                        <i class="fa-solid fa-user-plus"></i>
                        <span>Open an Account</span>
                    </a>
                    <a href="contact.php" class="fub-btn fub-btn-glass fub-btn-lg">
                        <i class="fa-solid fa-headset"></i>
                        <span>Contact Executive Desk</span>
                    </a>
                </div>

                <div style="display: flex; gap: 24px; color: var(--c-text-muted); font-size: 0.9rem; flex-wrap: wrap;">
                    <span><i class="fa-solid fa-building-columns" style="color: var(--c-primary);"></i> Chartered Depository</span>
                    <span><i class="fa-solid fa-shield-halved" style="color: var(--c-primary);"></i> Member FDIC</span>
                    <span><i class="fa-solid fa-scale-balanced" style="color: var(--c-primary);"></i> Strict Regulatory Compliance</span>
                </div>
            </div>

            <!-- Hero Image Showcase (Image 1) -->
            <div>
                <div class="fub-img-frame" style="aspect-ratio: 16/11;">
                    <img src="wp-content/uploads/2025/04/in-1.webp" alt="<?= htmlspecialchars($siteName) ?> Corporate Headquarters">
                    <div class="fub-img-badge">
                        <div class="fub-img-badge-icon">
                            <i class="fa-solid fa-landmark"></i>
                        </div>
                        <div class="fub-img-badge-text">
                            <strong>Global Headquarters</strong>
                            <span><?= htmlspecialchars($siteAddress) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     KEY METRICS & SCALE STATS ROW
     ========================================================================== -->
<div class="fub-container" style="margin-bottom: 50px;">
    <div class="fub-grid-4">
        <div class="fub-stat-card">
            <div class="fub-stat-num">$48.2B+</div>
            <div class="fub-stat-lbl">Customer Capital Secured</div>
        </div>
        <div class="fub-stat-card">
            <div class="fub-stat-num">1.4M+</div>
            <div class="fub-stat-lbl">Active Account Holders</div>
        </div>
        <div class="fub-stat-card">
            <div class="fub-stat-num">180+</div>
            <div class="fub-stat-lbl">Jurisdictions Serviced</div>
        </div>
        <div class="fub-stat-card">
            <div class="fub-stat-num">99.99%</div>
            <div class="fub-stat-lbl">Core Platform Uptime</div>
        </div>
    </div>
</div>

<!-- ==========================================================================
     OUR STORY & VISION (Image 2: bl2.webp)
     ========================================================================== -->
<section class="fub-section" style="background: #011409;">
    <div class="fub-container">
        <div class="fub-grid-2">
            <!-- Left Image (Image 2) -->
            <div class="fub-img-frame" style="aspect-ratio: 4/3;">
                <img src="wp-content/uploads/2025/03/bl2-960x545.webp" alt="<?= htmlspecialchars($siteName) ?> Heritage and Mission">
                <div class="fub-img-badge">
                    <div class="fub-img-badge-icon">
                        <i class="fa-solid fa-compass"></i>
                    </div>
                    <div class="fub-img-badge-text">
                        <strong>Mission-Driven Banking</strong>
                        <span>Transparent, Borderless & Fair</span>
                    </div>
                </div>
            </div>

            <!-- Right Content -->
            <div>
                <span class="fub-heading-tag">Our History & Purpose</span>
                <h2 class="fub-title-section">Redefining What a Bank <span>Should Be</span></h2>
                <p class="fub-subtitle" style="margin-bottom: 20px;">
                    For decades, traditional banking has been burdened by bureaucratic branch networks, exorbitant wire markups, and predatory overdraft fees that penalize individuals and impede commercial growth.
                </p>
                <p style="color: var(--c-text-muted); font-size: 0.96rem; line-height: 1.7; margin-bottom: 28px;">
                    <?= htmlspecialchars($siteName) ?> was created on a simple thesis: what if a bank operated with the engineering precision of a top-tier technology company, while upholding the ironclad fiduciary discipline of a century-old chartered trust? Today, we serve over 1.4 million customers across the globe with zero maintenance fees and instant cross-border settlement.
                </p>

                <div style="display: flex; gap: 20px;">
                    <div style="border-left: 3px solid var(--c-primary); padding-left: 16px;">
                        <strong style="color: #fff; font-size: 1.1rem; display: block;">100% Depository Integrity</strong>
                        <span style="color: var(--c-text-muted); font-size: 0.88rem;">Customer deposits are held in ultra-liquid, short-term sovereign paper and insured cash vaults.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     INSTITUTIONAL STABILITY & CAPITAL RESERVES (Image 3: fi10.webp & Image 4: bl3.webp)
     ========================================================================== -->
<section class="fub-section">
    <div class="fub-container">
        <div class="fub-grid-2">
            <div>
                <span class="fub-heading-tag">Depository Safeguards</span>
                <h2 class="fub-title-section">Tier-1 Capital Reserves & <span>Rigorous Risk Controls</span></h2>
                <p class="fub-subtitle" style="margin-bottom: 24px;">
                    At <?= htmlspecialchars($siteName) ?>, we do not gamble with depositor funds. We maintain capital ratios significantly higher than the statutory mandates set by central banking regulators.
                </p>

                <div style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 30px;">
                    <div style="display: flex; gap: 12px; align-items: flex-start;">
                        <i class="fa-solid fa-circle-check" style="color: var(--c-primary); margin-top: 4px;"></i>
                        <div>
                            <strong style="color: #fff;">FDIC Depository Insurance</strong>
                            <p style="color: var(--c-text-muted); font-size: 0.9rem;">Customer accounts are backed by federal depository insurance up to $250,000 per depositor category.</p>
                        </div>
                    </div>
                    <div style="display: flex; gap: 12px; align-items: flex-start;">
                        <i class="fa-solid fa-circle-check" style="color: var(--c-primary); margin-top: 4px;"></i>
                        <div>
                            <strong style="color: #fff;">Third-Party Audits & Proof of Reserves</strong>
                            <p style="color: var(--c-text-muted); font-size: 0.9rem;">Regular balance sheet attestation by Big-Four accounting audit firms.</p>
                        </div>
                    </div>
                    <div style="display: flex; gap: 12px; align-items: flex-start;">
                        <i class="fa-solid fa-circle-check" style="color: var(--c-primary); margin-top: 4px;"></i>
                        <div>
                            <strong style="color: #fff;">24/7 Automated Fraud Shield</strong>
                            <p style="color: var(--c-text-muted); font-size: 0.9rem;">Machine-learning defense blocks malicious intrusion and unauthorized wire attempts before they occur.</p>
                        </div>
                    </div>
                </div>

                <a href="legal.php" class="fub-btn fub-btn-primary">
                    <i class="fa-solid fa-file-contract"></i>
                    <span>Review Regulatory Disclosures</span>
                </a>
            </div>

            <div class="fub-img-frame" style="aspect-ratio: 4/3;">
                <img src="wp-content/uploads/2025/04/fi10.webp" alt="Institutional Capital Reserves and Depository Protection">
                <div class="fub-img-badge">
                    <div class="fub-img-badge-icon">
                        <i class="fa-solid fa-building-shield"></i>
                    </div>
                    <div class="fub-img-badge-text">
                        <strong>Tier-1 Capital Standard</strong>
                        <span>Exceeding Federal Reserve Mandates</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     CORE GUIDING VALUES
     ========================================================================== -->
<section class="fub-section" style="background: #011409;">
    <div class="fub-container">
        <div class="fub-section-head">
            <span class="fub-heading-tag">Our Philosophy</span>
            <h2 class="fub-title-section">The Four Pillars of <span>Our Stewardship</span></h2>
            <p class="fub-subtitle center">
                Every product we build and every line of code we ship is guided by our fundamental commitment to depositor sovereignty.
            </p>
        </div>

        <div class="fub-grid-4">
            <div class="fub-card">
                <div class="fub-card-icon">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                </div>
                <h3 class="fub-title-card">Radical Transparency</h3>
                <p style="color: var(--c-text-muted); font-size: 0.92rem;">
                    No hidden monthly account fees, zero deceptive wire exchange spreads, and plain-English disclosures with zero fine print.
                </p>
            </div>

            <div class="fub-card">
                <div class="fub-card-icon">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="fub-title-card">Ironclad Security</h3>
                <p style="color: var(--c-text-muted); font-size: 0.92rem;">
                    256-bit AES cryptographic protocols, multi-party signature authorisations, and zero single-point-of-failure infrastructure.
                </p>
            </div>

            <div class="fub-card">
                <div class="fub-card-icon">
                    <i class="fa-solid fa-microchip"></i>
                </div>
                <h3 class="fub-title-card">Technological Velocity</h3>
                <p style="color: var(--c-text-muted); font-size: 0.92rem;">
                    Continuous API development, instant contactless virtual issuance, and lightning-fast digital onboarding in minutes.
                </p>
            </div>

            <div class="fub-card">
                <div class="fub-card-icon">
                    <i class="fa-solid fa-headset"></i>
                </div>
                <h3 class="fub-title-card">Human Concierge</h3>
                <p style="color: var(--c-text-muted); font-size: 0.92rem;">
                    Direct access to experienced private bankers and corporate treasury specialists available 24 hours a day, 365 days a year.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     EXECUTIVE LEADERSHIP TEAM (Images 5, 6, 7, 8)
     ========================================================================== -->
<section class="fub-section">
    <div class="fub-container">
        <div class="fub-section-head">
            <span class="fub-heading-tag">Leadership Team</span>
            <h2 class="fub-title-section">Steered by <span>Industry Pioneers</span></h2>
            <p class="fub-subtitle center">
                Our board and executive suite bring over a century of collective experience from leading central banks, Wall Street firms, and premier cybersecurity labs.
            </p>
        </div>

        <div class="fub-grid-4">
            <!-- Leader 1 (Image 5: profile-14.jpeg) -->
            <div class="fub-card" style="text-align: center; padding: 24px;">
                <img src="assets/img/profile-14.jpeg" alt="Arthur Pendelton" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin: 0 auto 18px auto; border: 3px solid var(--c-primary);">
                <h4 style="color: #fff; font-size: 1.15rem; margin-bottom: 4px;">Arthur Pendelton</h4>
                <div style="color: var(--c-primary); font-size: 0.85rem; font-weight: 600; margin-bottom: 12px;">Chief Executive Officer</div>
                <p style="color: var(--c-text-muted); font-size: 0.84rem;">Former Managing Director at J.P. Morgan, 25+ years in international treasury & sovereign liquidity.</p>
            </div>

            <!-- Leader 2 (Image 6: profile-15.jpeg) -->
            <div class="fub-card" style="text-align: center; padding: 24px;">
                <img src="assets/img/profile-15.jpeg" alt="Sarah Kensington" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin: 0 auto 18px auto; border: 3px solid var(--c-primary);">
                <h4 style="color: #fff; font-size: 1.15rem; margin-bottom: 4px;">Sarah Kensington</h4>
                <div style="color: var(--c-primary); font-size: 0.85rem; font-weight: 600; margin-bottom: 12px;">Chief Financial Officer</div>
                <p style="color: var(--c-text-muted); font-size: 0.84rem;">Former Partner at Goldman Sachs Treasury, specialist in balance sheet risk & asset backing.</p>
            </div>

            <!-- Leader 3 (Image 7: profile-16.jpeg) -->
            <div class="fub-card" style="text-align: center; padding: 24px;">
                <img src="assets/img/profile-16.jpeg" alt="David Zhang" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin: 0 auto 18px auto; border: 3px solid var(--c-primary);">
                <h4 style="color: #fff; font-size: 1.15rem; margin-bottom: 4px;">David Zhang</h4>
                <div style="color: var(--c-primary); font-size: 0.85rem; font-weight: 600; margin-bottom: 12px;">Chief Technology Officer</div>
                <p style="color: var(--c-text-muted); font-size: 0.84rem;">Ex-Principal Systems Architect at Stripe, specialist in high-throughput cryptographic ledgers.</p>
            </div>

            <!-- Leader 4 (Image 8: profile-17.jpeg) -->
            <div class="fub-card" style="text-align: center; padding: 24px;">
                <img src="assets/img/profile-17.jpeg" alt="Victoria Montgomery" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin: 0 auto 18px auto; border: 3px solid var(--c-primary);">
                <h4 style="color: #fff; font-size: 1.15rem; margin-bottom: 4px;">Victoria Montgomery</h4>
                <div style="color: var(--c-primary); font-size: 0.85rem; font-weight: 600; margin-bottom: 12px;">Chief Risk & Compliance Officer</div>
                <p style="color: var(--c-text-muted); font-size: 0.84rem;">Former Senior Legal Counsel at Federal Reserve Bank, leader in AML, BSA, and global compliance.</p>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     GLOBAL HUBS & OPERATING OFFICES (Images 9, 10, 11, 12)
     ========================================================================== -->
<section class="fub-section" style="background: #011409;">
    <div class="fub-container">
        <div class="fub-section-head">
            <span class="fub-heading-tag">Worldwide Infrastructure</span>
            <h2 class="fub-title-section">Strategic <span>Global Financial Hubs</span></h2>
            <p class="fub-subtitle center">
                Operating with direct clearing connections across the Americas, Europe, and Asia to guarantee uninterrupted, 24/7 liquidity settlement.
            </p>
        </div>

        <div class="fub-grid-3">
            <!-- Hub 1 (Image 9: slider-1.jpeg) -->
            <div class="fub-img-frame" style="aspect-ratio: 4/3;">
                <img src="assets/img/slider-1.jpeg" alt="New York Financial Center">
                <div class="fub-img-badge">
                    <div class="fub-img-badge-icon">
                        <i class="fa-solid fa-city"></i>
                    </div>
                    <div class="fub-img-badge-text">
                        <strong>New York Headquarters</strong>
                        <span>Wall Street Financial District</span>
                    </div>
                </div>
            </div>

            <!-- Hub 2 (Image 10: slider-2.jpeg) -->
            <div class="fub-img-frame" style="aspect-ratio: 4/3;">
                <img src="assets/img/slider-2.jpeg" alt="London Clearing Office">
                <div class="fub-img-badge">
                    <div class="fub-img-badge-icon">
                        <i class="fa-solid fa-landmark"></i>
                    </div>
                    <div class="fub-img-badge-text">
                        <strong>London Treasury Hub</strong>
                        <span>The City of London, UK</span>
                    </div>
                </div>
            </div>

            <!-- Hub 3 (Image 11: slider-3.jpeg) -->
            <div class="fub-img-frame" style="aspect-ratio: 4/3;">
                <img src="assets/img/slider-3.jpeg" alt="Zurich Wealth Management Desk">
                <div class="fub-img-badge">
                    <div class="fub-img-badge-icon">
                        <i class="fa-solid fa-vault"></i>
                    </div>
                    <div class="fub-img-badge-text">
                        <strong>Zurich Wealth Center</strong>
                        <span>Bahnhofstrasse, Switzerland</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     CALL TO ACTION
     ========================================================================== -->
<section class="fub-section">
    <div class="fub-container">
        <div style="background: linear-gradient(135deg, #002C14 0%, #084022 100%); border: 1px solid var(--c-border); border-radius: var(--radius-xl); padding: 50px 40px; text-align: center; position: relative; overflow: hidden;">
            <div style="max-width: 680px; margin: 0 auto; position: relative; z-index: 1;">
                <h2 class="fub-title-section" style="margin-bottom: 16px;">
                    Partner with <?= htmlspecialchars($siteName) ?> Today
                </h2>
                <p class="fub-subtitle center" style="margin-bottom: 30px;">
                    Join over 1.4 million clients who trust us with their deposits and corporate growth. Open an account today in under 3 minutes.
                </p>
                <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
                    <a href="signup.php" class="fub-btn fub-btn-primary fub-btn-lg">
                        <i class="fa-solid fa-bolt"></i>
                        <span>Open Account Online</span>
                    </a>
                    <a href="contact.php" class="fub-btn fub-btn-glass fub-btn-lg">
                        <i class="fa-solid fa-headset"></i>
                        <span>Speak with an Executive</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/layout/front_footer.php'; ?>