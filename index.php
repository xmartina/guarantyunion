<?php
if (!defined('WEB_TITLE')) {
    require_once __DIR__ . '/include/config.php';
}
$pageName = "Home";
require_once __DIR__ . '/layout/front_header.php';
?>

<!-- ==========================================================================
     HERO SECTION
     ========================================================================== -->
<section class="fub-section" style="padding-top: 50px; padding-bottom: 70px;">
    <div class="fub-container">
        <div class="fub-grid-2">
            <!-- Hero Left Content -->
            <div>
                <span class="fub-badge" style="margin-bottom: 20px;">
                    <span class="fub-badge-dot"></span> Next-Generation Banking & Treasury
                </span>

                <h1 class="fub-title-hero">
                    Smarter Banking for <span>Global Ambition</span>
                </h1>

                <p class="fub-subtitle" style="margin-bottom: 32px;">
                    Experience institutional-grade personal and corporate financial services with <?= htmlspecialchars($siteName) ?>. Zero monthly maintenance fees, instant cross-border settlement, and high-yield automated treasury vaults.
                </p>

                <!-- Hero CTA Buttons -->
                <div style="display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 40px;" class="fub-hero-cta-group">
                    <a href="signup.php" class="fub-btn fub-btn-primary fub-btn-lg" id="btnHeroOpenAccount">
                        <i class="fa-solid fa-arrow-trend-up"></i>
                        <span>Open Account In 3 Minutes</span>
                    </a>
                    <a href="features.php" class="fub-btn fub-btn-glass fub-btn-lg" id="btnHeroExploreFeatures">
                        <i class="fa-solid fa-layer-group"></i>
                        <span>Explore Solutions</span>
                    </a>
                </div>

                <!-- Trust Stats -->
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; border-top: 1px solid rgba(255, 255, 255, 0.08); padding-top: 24px;">
                    <div>
                        <div style="font-size: 1.5rem; font-weight: 800; color: var(--c-primary);">$48B+</div>
                        <div style="font-size: 0.8rem; color: var(--c-text-muted);">Assets Secured</div>
                    </div>
                    <div>
                        <div style="font-size: 1.5rem; font-weight: 800; color: #fff;">4.85%</div>
                        <div style="font-size: 0.8rem; color: var(--c-text-muted);">High-Yield APY</div>
                    </div>
                    <div>
                        <div style="font-size: 1.5rem; font-weight: 800; color: #fff;">180+</div>
                        <div style="font-size: 0.8rem; color: var(--c-text-muted);">Countries Supported</div>
                    </div>
                </div>
            </div>

            <!-- Hero Right Image Showcase (Image 1) -->
            <div>
                <div class="fub-img-frame" style="aspect-ratio: 16/11;">
                    <img src="wp-content/uploads/2025/02/h1-1.webp" alt="<?= htmlspecialchars($siteName) ?> Digital Banking Dashboard & App">
                    
                    <!-- Floating Overlay Stat Badge 1 -->
                    <div class="fub-img-badge" style="top: 24px; left: 24px; bottom: auto;">
                        <div class="fub-img-badge-icon">
                            <i class="fa-solid fa-shield-check"></i>
                        </div>
                        <div class="fub-img-badge-text">
                            <strong>FDIC Insured</strong>
                            <span>Up to $250,000</span>
                        </div>
                    </div>

                    <!-- Floating Overlay Stat Badge 2 -->
                    <div class="fub-img-badge" style="bottom: 24px; right: 24px; left: auto;">
                        <div class="fub-img-badge-icon" style="background: #10B981; color: #fff;">
                            <i class="fa-solid fa-arrow-up-right-dots"></i>
                        </div>
                        <div class="fub-img-badge-text">
                            <strong style="color: var(--c-primary);">+4.85% APY</strong>
                            <span>Daily Compounding</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     PARTNERS & ACCREDITATION TRUST ROW (Images 2, 3, 4, 5)
     ========================================================================== -->
<div class="fub-container">
    <div class="fub-partners-row">
        <div class="fub-partner-item">
            <img src="wp-content/uploads/2025/03/l1.png" alt="Federal Deposit Insurance Corporation">
            <span>FDIC Insured Depository</span>
        </div>
        <div class="fub-partner-item">
            <img src="wp-content/uploads/2025/03/l2.png" alt="PCI DSS Certified">
            <span>PCI-DSS Level 1 Security</span>
        </div>
        <div class="fub-partner-item">
            <img src="wp-content/uploads/2025/03/l3.png" alt="SWIFT Global Network">
            <span>SWIFT Global Network</span>
        </div>
        <div class="fub-partner-item">
            <img src="wp-content/uploads/2025/03/l4.png" alt="Federal Reserve System">
            <span>Federal Reserve Member</span>
        </div>
    </div>
</div>

<!-- ==========================================================================
     CORE BANKING PILLARS SECTION
     ========================================================================== -->
<section class="fub-section">
    <div class="fub-container">
        <div class="fub-section-head">
            <span class="fub-heading-tag">Institutional Foundations</span>
            <h2 class="fub-title-section">Built for Speed, <span>Anchored in Safety</span></h2>
            <p class="fub-subtitle center">
                Whether managing daily personal spending or enterprise corporate liquidity, <?= htmlspecialchars($siteName) ?> provides unmatched financial architecture.
            </p>
        </div>

        <div class="fub-grid-4">
            <!-- Pillar 1 -->
            <div class="fub-card">
                <div class="fub-card-icon">
                    <i class="fa-solid fa-vault"></i>
                </div>
                <h3 class="fub-title-card">High-Yield Treasury</h3>
                <p style="color: var(--c-text-muted); font-size: 0.94rem;">
                    Grow your liquid capital with up to 4.85% APY. Automated goal-based vaults with zero lock-in penalties and daily compounding.
                </p>
            </div>

            <!-- Pillar 2 -->
            <div class="fub-card">
                <div class="fub-card-icon">
                    <i class="fa-solid fa-globe"></i>
                </div>
                <h3 class="fub-title-card">Multi-Currency Rails</h3>
                <p style="color: var(--c-text-muted); font-size: 0.94rem;">
                    Hold, exchange, and transfer in 35+ global currencies with real interbank exchange rates and instant cross-border settlement.
                </p>
            </div>

            <!-- Pillar 3 -->
            <div class="fub-card">
                <div class="fub-card-icon">
                    <i class="fa-solid fa-credit-card"></i>
                </div>
                <h3 class="fub-title-card">Smart Metal Cards</h3>
                <p style="color: var(--c-text-muted); font-size: 0.94rem;">
                    Issue unlimited virtual cards for secure subscriptions and get premium weighted metal debit cards with zero foreign transaction fees.
                </p>
            </div>

            <!-- Pillar 4 -->
            <div class="fub-card">
                <div class="fub-card-icon">
                    <i class="fa-solid fa-fingerprint"></i>
                </div>
                <h3 class="fub-title-card">Biometric Security</h3>
                <p style="color: var(--c-text-muted); font-size: 0.94rem;">
                    Multi-factor biometric verification, real-time AI anomaly monitoring, and instant one-tap emergency card freeze.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     INTERACTIVE SERVICES SHOWCASE WITH TABS (Images 6, 7, 8, 9)
     ========================================================================== -->
<section class="fub-section" style="background: #011409;">
    <div class="fub-container fub-tabs-container">
        <div class="fub-section-head">
            <span class="fub-heading-tag">Comprehensive Platform</span>
            <h2 class="fub-title-section">Engineered for Every <span>Financial Need</span></h2>
            <p class="fub-subtitle center">
                Switch between our flagship banking modules to preview the intuitive capabilities available on desktop and mobile.
            </p>
        </div>

        <!-- Navigation Tabs -->
        <div class="fub-tabs-nav">
            <button type="button" class="fub-tab-btn active" data-tab="tab-personal">
                <i class="fa-solid fa-user"></i> Personal Banking
            </button>
            <button type="button" class="fub-tab-btn" data-tab="tab-corporate">
                <i class="fa-solid fa-building-columns"></i> Corporate Treasury
            </button>
            <button type="button" class="fub-tab-btn" data-tab="tab-cards">
                <i class="fa-solid fa-credit-card"></i> Card Solutions
            </button>
            <button type="button" class="fub-tab-btn" data-tab="tab-wealth">
                <i class="fa-solid fa-chart-pie"></i> Wealth Management
            </button>
        </div>

        <!-- Tab 1: Personal Banking (Image 6: h1-11.webp) -->
        <div class="fub-tab-pane active" id="tab-personal">
            <div class="fub-grid-2">
                <div>
                    <span class="fub-badge" style="margin-bottom: 14px;">Personal Accounts</span>
                    <h3 class="fub-title-card" style="font-size: 2rem;">Frictionless Daily Finances & Instant Payments</h3>
                    <p style="color: var(--c-text-muted); margin-bottom: 20px;">
                        Say goodbye to hidden maintenance fees, overdraft penalties, and branch queues. Manage checking, automated recurring deposits, and peer transfers seamlessly.
                    </p>
                    <ul style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 28px;">
                        <li style="display: flex; gap: 10px; align-items: center; color: #fff;">
                            <i class="fa-solid fa-circle-check" style="color: var(--c-primary);"></i> Zero minimum balance requirements
                        </li>
                        <li style="display: flex; gap: 10px; align-items: center; color: #fff;">
                            <i class="fa-solid fa-circle-check" style="color: var(--c-primary);"></i> Real-time push notifications on every transaction
                        </li>
                        <li style="display: flex; gap: 10px; align-items: center; color: #fff;">
                            <i class="fa-solid fa-circle-check" style="color: var(--c-primary);"></i> Apple Pay, Google Pay & Contactless NFC enabled
                        </li>
                    </ul>
                    <a href="signup.php" class="fub-btn fub-btn-primary">
                        <span>Get Started Now</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
                <div class="fub-img-frame" style="aspect-ratio: 4/3;">
                    <img src="wp-content/uploads/2025/02/h1-11.webp" alt="Personal Mobile Banking Interface">
                </div>
            </div>
        </div>

        <!-- Tab 2: Corporate Treasury (Image 7: bl1.webp) -->
        <div class="fub-tab-pane" id="tab-corporate">
            <div class="fub-grid-2">
                <div>
                    <span class="fub-badge" style="margin-bottom: 14px;">Business & Enterprise</span>
                    <h3 class="fub-title-card" style="font-size: 2rem;">Global Commercial Accounts & Liquidity Rails</h3>
                    <p style="color: var(--c-text-muted); margin-bottom: 20px;">
                        Scale your corporate operations across borders with dedicated domestic and multi-currency routing numbers, batch wire disbursement, and role-based access for your finance team.
                    </p>
                    <ul style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 28px;">
                        <li style="display: flex; gap: 10px; align-items: center; color: #fff;">
                            <i class="fa-solid fa-circle-check" style="color: var(--c-primary);"></i> Automated payroll integration & batch wires
                        </li>
                        <li style="display: flex; gap: 10px; align-items: center; color: #fff;">
                            <i class="fa-solid fa-circle-check" style="color: var(--c-primary);"></i> Multi-entity account management in one view
                        </li>
                        <li style="display: flex; gap: 10px; align-items: center; color: #fff;">
                            <i class="fa-solid fa-circle-check" style="color: var(--c-primary);"></i> Dedicated institutional relationship manager
                        </li>
                    </ul>
                    <a href="signup.php" class="fub-btn fub-btn-primary">
                        <span>Open Business Account</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
                <div class="fub-img-frame" style="aspect-ratio: 4/3;">
                    <img src="wp-content/uploads/2025/03/bl1.webp" alt="Corporate Banking Treasury Platform">
                </div>
            </div>
        </div>

        <!-- Tab 3: Card Solutions (Image 8: h1-14.webp) -->
        <div class="fub-tab-pane" id="tab-cards">
            <div class="fub-grid-2">
                <div>
                    <span class="fub-badge" style="margin-bottom: 14px;">Card Infrastructure</span>
                    <h3 class="fub-title-card" style="font-size: 2rem;">Virtual & Physical Cards With Custom Controls</h3>
                    <p style="color: var(--c-text-muted); margin-bottom: 20px;">
                        Generate single-use virtual cards for secure online purchases or deploy company spend cards with strict departmental spending limits and automated receipt matching.
                    </p>
                    <ul style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 28px;">
                        <li style="display: flex; gap: 10px; align-items: center; color: #fff;">
                            <i class="fa-solid fa-circle-check" style="color: var(--c-primary);"></i> Instant virtual card issuance in 10 seconds
                        </li>
                        <li style="display: flex; gap: 10px; align-items: center; color: #fff;">
                            <i class="fa-solid fa-circle-check" style="color: var(--c-primary);"></i> 0% Foreign transaction fees in 150+ countries
                        </li>
                        <li style="display: flex; gap: 10px; align-items: center; color: #fff;">
                            <i class="fa-solid fa-circle-check" style="color: var(--c-primary);"></i> Instant freeze, pin change, and limit customization
                        </li>
                    </ul>
                    <a href="signup.php" class="fub-btn fub-btn-primary">
                        <span>Order Your Card</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
                <div class="fub-img-frame" style="aspect-ratio: 4/3;">
                    <img src="wp-content/uploads/2025/02/h1-14.webp" alt="Virtual and Physical Cards">
                </div>
            </div>
        </div>

        <!-- Tab 4: Wealth Management (Image 9: h1-19.webp) -->
        <div class="fub-tab-pane" id="tab-wealth">
            <div class="fub-grid-2">
                <div>
                    <span class="fub-badge" style="margin-bottom: 14px;">Private Wealth</span>
                    <h3 class="fub-title-card" style="font-size: 2rem;">Algorithmic Asset Allocation & Yield Optimization</h3>
                    <p style="color: var(--c-text-muted); margin-bottom: 20px;">
                        Protect and compound generational wealth with automated treasury vaults, capital preservation strategies, and private banking concierge advisory.
                    </p>
                    <ul style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 28px;">
                        <li style="display: flex; gap: 10px; align-items: center; color: #fff;">
                            <i class="fa-solid fa-circle-check" style="color: var(--c-primary);"></i> Tax-advantaged portfolio structuring
                        </li>
                        <li style="display: flex; gap: 10px; align-items: center; color: #fff;">
                            <i class="fa-solid fa-circle-check" style="color: var(--c-primary);"></i> High net-worth concierge desk 24/7
                        </li>
                        <li style="display: flex; gap: 10px; align-items: center; color: #fff;">
                            <i class="fa-solid fa-circle-check" style="color: var(--c-primary);"></i> Real-time multi-asset liquidity tracking
                        </li>
                    </ul>
                    <a href="contact.php" class="fub-btn fub-btn-primary">
                        <span>Contact Private Banker</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
                <div class="fub-img-frame" style="aspect-ratio: 4/3;">
                    <img src="wp-content/uploads/2025/02/h1-19.webp" alt="Wealth Management Analytics">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     INTERACTIVE HIGH-YIELD APY CALCULATOR SECTION
     ========================================================================== -->
<section class="fub-section">
    <div class="fub-container">
        <div class="fub-grid-2">
            <div>
                <span class="fub-heading-tag">Yield Growth Calculator</span>
                <h2 class="fub-title-section">Calculate Your <span>Earnings Potential</span></h2>
                <p class="fub-subtitle" style="margin-bottom: 24px;">
                    Unlike traditional commercial banks that offer negligible returns on idle cash, <?= htmlspecialchars($siteName) ?> offers industry-leading <strong>4.85% APY</strong> with daily compounding interest and FDIC insurance backing.
                </p>
                
                <div style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 28px;">
                    <div style="display: flex; gap: 12px; align-items: flex-start;">
                        <div style="color: var(--c-primary); font-size: 1.2rem; margin-top: 2px;"><i class="fa-solid fa-circle-check"></i></div>
                        <div>
                            <strong style="color: #fff;">No Lock-in Constraints</strong>
                            <p style="color: var(--c-text-muted); font-size: 0.9rem;">Deposit and withdraw whenever you wish without penalty or forfeiture of accrued yield.</p>
                        </div>
                    </div>
                    <div style="display: flex; gap: 12px; align-items: flex-start;">
                        <div style="color: var(--c-primary); font-size: 1.2rem; margin-top: 2px;"><i class="fa-solid fa-circle-check"></i></div>
                        <div>
                            <strong style="color: #fff;">Automated Daily Compounding</strong>
                            <p style="color: var(--c-text-muted); font-size: 0.9rem;">Watch your capital compound automatically every 24 hours directly in your account feed.</p>
                        </div>
                    </div>
                </div>

                <a href="signup.php" class="fub-btn fub-btn-primary">
                    <i class="fa-solid fa-lock-open"></i>
                    <span>Lock In 4.85% APY Today</span>
                </a>
            </div>

            <!-- Interactive Calculator Card -->
            <div>
                <div class="fub-calc-card">
                    <h3 class="fub-title-card" style="margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between;">
                        <span>Interactive Vault Estimator</span>
                        <span class="fub-badge">4.85% APY</span>
                    </h3>

                    <!-- Slider 1: Deposit Amount -->
                    <div class="fub-calc-slider-group">
                        <div class="fub-calc-slider-header">
                            <span class="fub-form-label" style="margin: 0;">Initial Deposit Amount:</span>
                            <span class="fub-calc-val" id="calcDepositVal">$25,000</span>
                        </div>
                        <input type="range" min="1000" max="250000" step="1000" value="25000" class="fub-range-slider" id="calcDepositSlider">
                        <div style="display: flex; justify-content: space-between; font-size: 0.75rem; color: var(--c-text-dim); margin-top: 6px;">
                            <span>$1,000</span>
                            <span>$100,000</span>
                            <span>$250,000</span>
                        </div>
                    </div>

                    <!-- Slider 2: Term Duration -->
                    <div class="fub-calc-slider-group">
                        <div class="fub-calc-slider-header">
                            <span class="fub-form-label" style="margin: 0;">Savings Horizon:</span>
                            <span class="fub-calc-val" id="calcTermVal" style="color: #fff;">12 Months</span>
                        </div>
                        <input type="range" min="3" max="36" step="3" value="12" class="fub-range-slider" id="calcTermSlider">
                        <div style="display: flex; justify-content: space-between; font-size: 0.75rem; color: var(--c-text-dim); margin-top: 6px;">
                            <span>3 Mos</span>
                            <span>12 Mos</span>
                            <span>24 Mos</span>
                            <span>36 Mos</span>
                        </div>
                    </div>

                    <!-- Calculation Results Box -->
                    <div class="fub-calc-result-box">
                        <div>
                            <span style="font-size: 0.85rem; color: var(--c-text-muted); display: block;">Total Projected Interest</span>
                            <span class="fub-calc-result-num" id="calcEarningsTotal">+$1,239</span>
                        </div>
                        <div>
                            <span style="font-size: 0.85rem; color: var(--c-text-muted); display: block;">Total Ending Balance</span>
                            <span style="font-size: 1.8rem; font-weight: 800; color: #fff;" id="calcFinalBalance">$26,239</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     DIGITAL ECOSYSTEM & MOBILE EXPERIENCE (Image 10: ol1.webp)
     ========================================================================== -->
<section class="fub-section" style="background: linear-gradient(180deg, #02170c 0%, #002210 100%);">
    <div class="fub-container">
        <div class="fub-grid-2">
            <!-- Left Image (Image 10) -->
            <div class="fub-img-frame" style="aspect-ratio: 4/3;">
                <img src="wp-content/uploads/2025/03/ol1.webp" alt="<?= htmlspecialchars($siteName) ?> Mobile Banking App Experience">
                <div class="fub-img-badge">
                    <div class="fub-img-badge-icon">
                        <i class="fa-solid fa-mobile-screen"></i>
                    </div>
                    <div class="fub-img-badge-text">
                        <strong>iOS & Android Banking</strong>
                        <span>4.9 / 5.0 Star Rated App</span>
                    </div>
                </div>
            </div>

            <!-- Right Content -->
            <div>
                <span class="fub-heading-tag">Anytime, Anywhere</span>
                <h2 class="fub-title-section">The Ultimate <span>Financial Control Center</span></h2>
                <p class="fub-subtitle" style="margin-bottom: 24px;">
                    Take full command of your balance, incoming wires, team debit cards, and automatic tax reserves from our award-winning mobile application.
                </p>

                <div class="fub-grid-2" style="gap: 20px; margin-bottom: 30px;">
                    <div class="fub-card" style="padding: 20px;">
                        <i class="fa-solid fa-bolt" style="color: var(--c-primary); font-size: 1.3rem; margin-bottom: 8px;"></i>
                        <h4 style="color: #fff; font-size: 1rem; margin-bottom: 4px;">Instant Wires</h4>
                        <p style="color: var(--c-text-muted); font-size: 0.84rem;">Send and receive Fedwire and SWIFT wires in seconds.</p>
                    </div>
                    <div class="fub-card" style="padding: 20px;">
                        <i class="fa-solid fa-shield-virus" style="color: var(--c-primary); font-size: 1.3rem; margin-bottom: 8px;"></i>
                        <h4 style="color: #fff; font-size: 1rem; margin-bottom: 4px;">Zero Liability</h4>
                        <p style="color: var(--c-text-muted); font-size: 0.84rem;">100% fraud guarantee protection on all debit card swipes.</p>
                    </div>
                </div>

                <div style="display: flex; gap: 14px; flex-wrap: wrap;">
                    <a href="signup.php" class="fub-btn fub-btn-primary">
                        <i class="fa-solid fa-download"></i>
                        <span>Start Banking Now</span>
                    </a>
                    <a href="features.php" class="fub-btn fub-btn-glass">
                        <span>See All Capabilities</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     CLIENT TESTIMONIALS & TRUST (Images 11, 12, 13)
     ========================================================================== -->
<section class="fub-section">
    <div class="fub-container">
        <div class="fub-section-head">
            <span class="fub-heading-tag">Validated By Leaders</span>
            <h2 class="fub-title-section">Trusted by Over <span>1.4 Million Clients</span></h2>
            <p class="fub-subtitle center">
                Read how founders, entrepreneurs, and global executives rely on <?= htmlspecialchars($siteName) ?> for their core financial infrastructure.
            </p>
        </div>

        <div class="fub-grid-3">
            <!-- Testimonial 1 (Image 11: profile-1.jpeg) -->
            <div class="fub-card">
                <div style="color: var(--c-primary); margin-bottom: 16px; font-size: 1rem;">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <p style="color: var(--c-text-muted); font-size: 0.95rem; margin-bottom: 24px; font-style: italic;">
                    "Switching our corporate treasury to <?= htmlspecialchars($siteName) ?> reduced our international wire reconciliation time from three days down to minutes. The high-yield vaults earn our idle runway significant yield."
                </p>
                <div style="display: flex; align-items: center; gap: 14px;">
                    <img src="assets/img/profile-1.jpeg" alt="Marcus Vance" style="width: 48px; height: 48px; border-radius: 50%; object-fit: cover; border: 2px solid var(--c-primary);">
                    <div>
                        <strong style="color: #fff; font-size: 0.95rem; display: block;">Marcus Vance</strong>
                        <span style="color: var(--c-text-dim); font-size: 0.8rem;">Chief Executive Officer, Vantage Global</span>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 (Image 12: profile-6.jpeg) -->
            <div class="fub-card">
                <div style="color: var(--c-primary); margin-bottom: 16px; font-size: 1rem;">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <p style="color: var(--c-text-muted); font-size: 0.95rem; margin-bottom: 24px; font-style: italic;">
                    "The instant virtual cards and granular spending rules have completely transformed our engineering department spend. Zero surprise charges, and the mobile app is faster than any traditional bank."
                </p>
                <div style="display: flex; align-items: center; gap: 14px;">
                    <img src="assets/img/profile-6.jpeg" alt="Elena Rostova" style="width: 48px; height: 48px; border-radius: 50%; object-fit: cover; border: 2px solid var(--c-primary);">
                    <div>
                        <strong style="color: #fff; font-size: 0.95rem; display: block;">Elena Rostova</strong>
                        <span style="color: var(--c-text-dim); font-size: 0.8rem;">Chief Technology Officer, Synthetix Corp</span>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 (Image 13: profile-8.jpeg) -->
            <div class="fub-card">
                <div style="color: var(--c-primary); margin-bottom: 16px; font-size: 1rem;">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <p style="color: var(--c-text-muted); font-size: 0.95rem; margin-bottom: 24px; font-style: italic;">
                    "As a private investor handling multiple entities, having dedicated concierge support available 24/7 gives me complete peace of mind. Outstanding banking standards and unmatched security."
                </p>
                <div style="display: flex; align-items: center; gap: 14px;">
                    <img src="assets/img/profile-8.jpeg" alt="Julian Sterling" style="width: 48px; height: 48px; border-radius: 50%; object-fit: cover; border: 2px solid var(--c-primary);">
                    <div>
                        <strong style="color: #fff; font-size: 0.95rem; display: block;">Julian Sterling</strong>
                        <span style="color: var(--c-text-dim); font-size: 0.8rem;">Managing Director, Sterling Capital</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     CONVERSION CTA CALLOUT BANNER
     ========================================================================== -->
<section class="fub-section-sm" style="padding-bottom: 90px;">
    <div class="fub-container">
        <div style="background: linear-gradient(135deg, #002C14 0%, #063f20 100%); border: 1px solid var(--c-border); border-radius: var(--radius-xl); padding: 50px 40px; text-align: center; position: relative; overflow: hidden; box-shadow: var(--shadow-lg);">
            <div class="ambient-glow ambient-glow-lime" style="width: 350px; height: 350px; top: -100px; left: 50%; transform: translateX(-50%);"></div>

            <div style="position: relative; z-index: 1; max-width: 720px; margin: 0 auto;">
                <span class="fub-badge" style="margin-bottom: 16px;">
                    <span class="fub-badge-dot"></span> Get Started Today
                </span>
                <h2 class="fub-title-section" style="margin-bottom: 16px;">
                    Ready for a Modern Banking Partner?
                </h2>
                <p class="fub-subtitle center" style="margin-bottom: 32px;">
                    Open your account online in less than 3 minutes. No monthly maintenance fees, no branch visits required, and instant digital verification.
                </p>
                <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
                    <a href="signup.php" class="fub-btn fub-btn-primary fub-btn-lg">
                        <i class="fa-solid fa-bolt"></i>
                        <span>Open Your Account Online</span>
                    </a>
                    <a href="contact.php" class="fub-btn fub-btn-glass fub-btn-lg">
                        <i class="fa-solid fa-headset"></i>
                        <span>Speak with a Banker</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/layout/front_footer.php'; ?>