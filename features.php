<?php
if (!defined('WEB_TITLE')) { require_once __DIR__ . '/include/config.php'; }
$pageName = "Features";
require_once __DIR__ . '/layout/front_header.php';
?>

<!-- ==========================================================================
     FEATURES HERO SECTION (Image 1: h1-51.webp)
     ========================================================================== -->
<section class="fub-section" style="padding-top: 50px; padding-bottom: 70px;">
    <div class="fub-container">
        <div class="fub-grid-2">
            <div>
                <span class="fub-badge" style="margin-bottom: 20px;">
                    <span class="fub-badge-dot"></span> Full Product Suite
                </span>

                <h1 class="fub-title-hero">
                    Banking Superpowers <span>Engineered for Modern Wealth</span>
                </h1>

                <p class="fub-subtitle" style="margin-bottom: 32px;">
                    Explore a complete financial platform designed to automate cash flows, eliminate predatory wire markups, and protect your capital with institutional-grade security.
                </p>

                <div style="display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 36px;">
                    <a href="signup.php" class="fub-btn fub-btn-primary fub-btn-lg">
                        <i class="fa-solid fa-bolt"></i>
                        <span>Get Started Free</span>
                    </a>
                    <a href="#comparison" class="fub-btn fub-btn-glass fub-btn-lg">
                        <i class="fa-solid fa-table-columns"></i>
                        <span>Compare Us vs Old Banks</span>
                    </a>
                </div>

                <div style="display: flex; gap: 24px; color: var(--c-text-muted); font-size: 0.9rem; flex-wrap: wrap;">
                    <span><i class="fa-solid fa-circle-check" style="color: var(--c-primary);"></i> Zero Monthly Fees</span>
                    <span><i class="fa-solid fa-circle-check" style="color: var(--c-primary);"></i> 4.85% APY Compounding</span>
                    <span><i class="fa-solid fa-circle-check" style="color: var(--c-primary);"></i> 24/7 Dedicated Support</span>
                </div>
            </div>

            <!-- Hero Image Frame (Image 1) -->
            <div>
                <div class="fub-img-frame" style="aspect-ratio: 16/11;">
                    <img src="wp-content/uploads/2025/03/h1-51.webp" alt="<?= htmlspecialchars($siteName) ?> Digital Banking Features Suite">
                    <div class="fub-img-badge">
                        <div class="fub-img-badge-icon">
                            <i class="fa-solid fa-layer-group"></i>
                        </div>
                        <div class="fub-img-badge-text">
                            <strong>Unified Banking Architecture</strong>
                            <span>Personal, Business & Treasury</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     DEEP DIVE FEATURE 1: GLOBAL TREASURY (Image 2: ol20.webp)
     ========================================================================== -->
<section class="fub-section" style="background: #011409;">
    <div class="fub-container">
        <div class="fub-grid-2">
            <!-- Image Left (Image 2) -->
            <div class="fub-img-frame" style="aspect-ratio: 4/3;">
                <img src="wp-content/uploads/2025/03/ol20.webp" alt="Instant Cross-Border Transfers & Multi-Currency Rails">
                <div class="fub-img-badge">
                    <div class="fub-img-badge-icon">
                        <i class="fa-solid fa-paper-plane"></i>
                    </div>
                    <div class="fub-img-badge-text">
                        <strong>Instant Wire Settlement</strong>
                        <span>Fedwire & SWIFT ISO 20022</span>
                    </div>
                </div>
            </div>

            <!-- Content Right -->
            <div>
                <span class="fub-heading-tag">Borderless Operations</span>
                <h2 class="fub-title-section">Move Money Globally <span>Without Friction</span></h2>
                <p class="fub-subtitle" style="margin-bottom: 24px;">
                    Whether sending partner payouts to Europe or receiving client disbursements in Asia, <?= htmlspecialchars($siteName) ?> provides dedicated local routing numbers in over 35 currencies.
                </p>

                <div style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 30px;">
                    <div style="display: flex; gap: 14px; align-items: flex-start;">
                        <div style="color: var(--c-primary); font-size: 1.25rem; margin-top: 2px;"><i class="fa-solid fa-circle-check"></i></div>
                        <div>
                            <strong style="color: #fff; font-size: 1.05rem;">Direct Interbank Exchange Rates</strong>
                            <p style="color: var(--c-text-muted); font-size: 0.9rem;">Eliminate predatory 3% retail bank currency conversions with real-time transparent wholesale rates.</p>
                        </div>
                    </div>
                    <div style="display: flex; gap: 14px; align-items: flex-start;">
                        <div style="color: var(--c-primary); font-size: 1.25rem; margin-top: 2px;"><i class="fa-solid fa-circle-check"></i></div>
                        <div>
                            <strong style="color: #fff; font-size: 1.05rem;">Automated Multi-Currency Accounts</strong>
                            <p style="color: var(--c-text-muted); font-size: 0.9rem;">Hold balances in USD, EUR, GBP, CAD, CHF, and JPY under one single login dashboard.</p>
                        </div>
                    </div>
                </div>

                <a href="signup.php" class="fub-btn fub-btn-primary">
                    <i class="fa-solid fa-globe"></i>
                    <span>Open Multi-Currency Account</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     DEEP DIVE FEATURE 2: HIGH-YIELD VAULTS (Image 3: h1-53.webp)
     ========================================================================== -->
<section class="fub-section">
    <div class="fub-container">
        <div class="fub-grid-2">
            <!-- Content Left -->
            <div>
                <span class="fub-heading-tag">Smart Vault Technology</span>
                <h2 class="fub-title-section">Automated Wealth Growth <span>With 4.85% APY</span></h2>
                <p class="fub-subtitle" style="margin-bottom: 24px;">
                    Put your idle liquid capital to work. Our smart savings vaults offer automated daily compounding interest with zero lock-up commitments.
                </p>

                <div style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 30px;">
                    <div style="display: flex; gap: 14px; align-items: flex-start;">
                        <div style="color: var(--c-primary); font-size: 1.25rem; margin-top: 2px;"><i class="fa-solid fa-circle-check"></i></div>
                        <div>
                            <strong style="color: #fff; font-size: 1.05rem;">Goal-Based Sub-Vaults</strong>
                            <p style="color: var(--c-text-muted); font-size: 0.9rem;">Segregate reserves for taxes, emergency funds, corporate expansion, or personal milestones.</p>
                        </div>
                    </div>
                    <div style="display: flex; gap: 14px; align-items: flex-start;">
                        <div style="color: var(--c-primary); font-size: 1.25rem; margin-top: 2px;"><i class="fa-solid fa-circle-check"></i></div>
                        <div>
                            <strong style="color: #fff; font-size: 1.05rem;">Full Liquidity & Free Transfers</strong>
                            <p style="color: var(--c-text-muted); font-size: 0.9rem;">Move funds back and forth between checking and high-yield vaults instantly at any time of day.</p>
                        </div>
                    </div>
                </div>

                <a href="signup.php" class="fub-btn fub-btn-primary">
                    <i class="fa-solid fa-arrow-trend-up"></i>
                    <span>Activate Savings Vault</span>
                </a>
            </div>

            <!-- Image Right (Image 3) -->
            <div class="fub-img-frame" style="aspect-ratio: 4/3;">
                <img src="wp-content/uploads/2025/03/h1-53.webp" alt="High-Yield Vaults and Savings Growth">
                <div class="fub-img-badge">
                    <div class="fub-img-badge-icon" style="background: #10B981; color: #fff;">
                        <i class="fa-solid fa-piggy-bank"></i>
                    </div>
                    <div class="fub-img-badge-text">
                        <strong>Daily Compounded APY</strong>
                        <span>FDIC-Backed Protection</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     DEEP DIVE FEATURE 3: SMART CARDS (Image 4: h1-54.webp)
     ========================================================================== -->
<section class="fub-section" style="background: #011409;">
    <div class="fub-container">
        <div class="fub-grid-2">
            <!-- Image Left (Image 4) -->
            <div class="fub-img-frame" style="aspect-ratio: 4/3;">
                <img src="wp-content/uploads/2025/03/h1-54.webp" alt="Smart Virtual and Metal Debit Cards">
                <div class="fub-img-badge">
                    <div class="fub-img-badge-icon">
                        <i class="fa-solid fa-credit-card"></i>
                    </div>
                    <div class="fub-img-badge-text">
                        <strong>Instant Digital Issuance</strong>
                        <span>Apple Pay & Google Wallet Ready</span>
                    </div>
                </div>
            </div>

            <!-- Content Right -->
            <div>
                <span class="fub-heading-tag">Spend Controls & Security</span>
                <h2 class="fub-title-section">Next-Gen Virtual & <span>Metal Debit Cards</span></h2>
                <p class="fub-subtitle" style="margin-bottom: 24px;">
                    Take total control over your spending. Generate single-use disposable cards for online software subscriptions, and issue team physical cards with real-time limits.
                </p>

                <div style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 30px;">
                    <div style="display: flex; gap: 14px; align-items: flex-start;">
                        <div style="color: var(--c-primary); font-size: 1.25rem; margin-top: 2px;"><i class="fa-solid fa-circle-check"></i></div>
                        <div>
                            <strong style="color: #fff; font-size: 1.05rem;">Granular Spending Rules</strong>
                            <p style="color: var(--c-text-muted); font-size: 0.9rem;">Set daily, monthly, or merchant-category limits. Prevent unauthorized charges automatically.</p>
                        </div>
                    </div>
                    <div style="display: flex; gap: 14px; align-items: flex-start;">
                        <div style="color: var(--c-primary); font-size: 1.25rem; margin-top: 2px;"><i class="fa-solid fa-circle-check"></i></div>
                        <div>
                            <strong style="color: #fff; font-size: 1.05rem;">Zero Foreign Transaction Fees</strong>
                            <p style="color: var(--c-text-muted); font-size: 0.9rem;">Swipe anywhere around the globe in local currency without incurring additional bank markups.</p>
                        </div>
                    </div>
                </div>

                <a href="signup.php" class="fub-btn fub-btn-primary">
                    <i class="fa-solid fa-plus"></i>
                    <span>Order Your Free Card</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     DEEP DIVE FEATURE 4: TREASURY & CASH FLOW (Image 5: h1-52.webp)
     ========================================================================== -->
<section class="fub-section">
    <div class="fub-container">
        <div class="fub-grid-2">
            <!-- Content Left -->
            <div>
                <span class="fub-heading-tag">Commercial Treasury</span>
                <h2 class="fub-title-section">Automated Workflows & <span>Cash Flow Forecasts</span></h2>
                <p class="fub-subtitle" style="margin-bottom: 24px;">
                    Built for fast-growing companies and high-net-worth operators. Connect accounting tools, schedule payroll batches, and forecast upcoming cash positions.
                </p>

                <div class="fub-grid-2" style="gap: 16px; margin-bottom: 28px;">
                    <div class="fub-card" style="padding: 18px;">
                        <i class="fa-solid fa-file-invoice-dollar" style="color: var(--c-primary); font-size: 1.2rem; margin-bottom: 8px;"></i>
                        <h4 style="color: #fff; font-size: 0.95rem; margin-bottom: 4px;">Accounting Sync</h4>
                        <p style="color: var(--c-text-muted); font-size: 0.82rem;">Seamless two-way sync with QuickBooks, Xero, and ERPs.</p>
                    </div>
                    <div class="fub-card" style="padding: 18px;">
                        <i class="fa-solid fa-users-gear" style="color: var(--c-primary); font-size: 1.2rem; margin-bottom: 8px;"></i>
                        <h4 style="color: #fff; font-size: 0.95rem; margin-bottom: 4px;">Role Permissions</h4>
                        <p style="color: var(--c-text-muted); font-size: 0.82rem;">Custom view-only, approver, and admin roles for staff.</p>
                    </div>
                </div>

                <a href="signup.php" class="fub-btn fub-btn-primary">
                    <i class="fa-solid fa-building"></i>
                    <span>Open Commercial Treasury</span>
                </a>
            </div>

            <!-- Image Right (Image 5) -->
            <div class="fub-img-frame" style="aspect-ratio: 4/3;">
                <img src="wp-content/uploads/2025/03/h1-52.webp" alt="Automated Cash Flow Forecasting and Treasury Operations">
                <div class="fub-img-badge">
                    <div class="fub-img-badge-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <div class="fub-img-badge-text">
                        <strong>Real-Time Liquidity</strong>
                        <span>Automated Treasury Management</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     CAPABILITY GALLERY SHOWCASE (Images 6, 7, 8, 9, 10, 11)
     ========================================================================== -->
<section class="fub-section" style="background: #011409;">
    <div class="fub-container">
        <div class="fub-section-head">
            <span class="fub-heading-tag">Visual Platform Tour</span>
            <h2 class="fub-title-section">Every Tool You Need, <span>One Single Platform</span></h2>
            <p class="fub-subtitle center">
                Review the core operational interfaces designed for speed, precision, and security across the <?= htmlspecialchars($siteName) ?> ecosystem.
            </p>
        </div>

        <div class="fub-img-gallery">
            <!-- Gallery Item 1 (Image 6: ol21.webp) -->
            <div class="fub-gallery-item">
                <img src="wp-content/uploads/2025/03/ol21.webp" alt="Real-time Mobile Push Alerts">
                <div class="fub-gallery-caption">
                    <i class="fa-solid fa-bell" style="color: var(--c-primary); margin-right: 6px;"></i> Instant Push Alerts & Telemetry
                </div>
            </div>

            <!-- Gallery Item 2 (Image 7: ol22.webp) -->
            <div class="fub-gallery-item">
                <img src="wp-content/uploads/2025/03/ol22.webp" alt="Portfolio and Wealth Asset Allocation">
                <div class="fub-gallery-caption">
                    <i class="fa-solid fa-pie-chart" style="color: var(--c-primary); margin-right: 6px;"></i> Asset Allocation & Yield View
                </div>
            </div>

            <!-- Gallery Item 3 (Image 8: ol24.webp) -->
            <div class="fub-gallery-item">
                <img src="wp-content/uploads/2025/03/ol24.webp" alt="Multi-Currency Foreign Exchange Engine">
                <div class="fub-gallery-caption">
                    <i class="fa-solid fa-coins" style="color: var(--c-primary); margin-right: 6px;"></i> Foreign Exchange Engine
                </div>
            </div>

            <!-- Gallery Item 4 (Image 9: fi12.webp) -->
            <div class="fub-gallery-item">
                <img src="wp-content/uploads/2025/04/fi12.webp" alt="Expense and Budget Analytics">
                <div class="fub-gallery-caption">
                    <i class="fa-solid fa-calculator" style="color: var(--c-primary); margin-right: 6px;"></i> Automated Expense Intelligence
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     COMPARISON MATRIX TABLE
     ========================================================================== -->
<section class="fub-section" id="comparison">
    <div class="fub-container">
        <div class="fub-section-head">
            <span class="fub-heading-tag">Direct Comparison</span>
            <h2 class="fub-title-section">Why Choose <span><?= htmlspecialchars($siteName) ?></span></h2>
            <p class="fub-subtitle center">
                See how our modern banking infrastructure outperforms traditional legacy retail banks across every critical metric.
            </p>
        </div>

        <div class="fub-table-wrap">
            <table class="fub-table">
                <thead>
                    <tr>
                        <th>Banking Feature</th>
                        <th class="highlight"><?= htmlspecialchars($siteName) ?></th>
                        <th>Traditional Legacy Banks</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Account Onboarding Speed</strong></td>
                        <td class="highlight"><i class="fa-solid fa-circle-check"></i> Under 3 Minutes (100% Digital)</td>
                        <td>3 to 7 Days (Requires Branch Visit)</td>
                    </tr>
                    <tr>
                        <td><strong>Monthly Maintenance Fees</strong></td>
                        <td class="highlight"><i class="fa-solid fa-circle-check"></i> $0 / Month (No Minimums)</td>
                        <td>$15 - $35 / Month</td>
                    </tr>
                    <tr>
                        <td><strong>High-Yield Savings APY</strong></td>
                        <td class="highlight"><i class="fa-solid fa-circle-check"></i> 4.85% APY Daily Compounded</td>
                        <td>0.01% - 0.05% APY</td>
                    </tr>
                    <tr>
                        <td><strong>International Wire Settlement</strong></td>
                        <td class="highlight"><i class="fa-solid fa-circle-check"></i> Real-Time / Same Day</td>
                        <td>3 to 5 Business Days</td>
                    </tr>
                    <tr>
                        <td><strong>Virtual & Disposable Cards</strong></td>
                        <td class="highlight"><i class="fa-solid fa-circle-check"></i> Unlimited (Instant Issuance)</td>
                        <td>Not Supported / Extra Fee</td>
                    </tr>
                    <tr>
                        <td><strong>Foreign Transaction Fees</strong></td>
                        <td class="highlight"><i class="fa-solid fa-circle-check"></i> 0.00% Worldwide</td>
                        <td>2.5% to 3.5% per swipe</td>
                    </tr>
                    <tr>
                        <td><strong>Concierge Support</strong></td>
                        <td class="highlight"><i class="fa-solid fa-circle-check"></i> 24/7 Priority Live Desk</td>
                        <td>Automated Phone Tree (9am-5pm)</td>
                    </tr>
                    <tr>
                        <td><strong>FDIC Insurance Protection</strong></td>
                        <td class="highlight"><i class="fa-solid fa-circle-check"></i> Up to $250,000 Insured</td>
                        <td>Up to $250,000 Insured</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- ==========================================================================
     SECURITY & ENCRYPTION BANNER (Image 10: h1-55.webp)
     ========================================================================== -->
<section class="fub-section-sm" style="background: #02170c;">
    <div class="fub-container">
        <div class="fub-grid-2">
            <div>
                <span class="fub-badge" style="margin-bottom: 14px;">
                    <span class="fub-badge-dot"></span> Institutional Protection
                </span>
                <h3 class="fub-title-card" style="font-size: 2rem;">Fortress-Grade Security Architecture</h3>
                <p style="color: var(--c-text-muted); margin-bottom: 20px;">
                    Your funds and confidential financial data are protected by 256-bit AES encryption at rest and in transit, biometric tokenization, and strict multi-person wire sign-off controls.
                </p>
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 8px; color: #fff;">
                        <i class="fa-solid fa-shield-halved" style="color: var(--c-primary);"></i> SOC 2 Type II Audited
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px; color: #fff;">
                        <i class="fa-solid fa-lock" style="color: var(--c-primary);"></i> Zero Knowledge Architecture
                    </div>
                </div>
            </div>

            <div class="fub-img-frame" style="aspect-ratio: 16/9;">
                <img src="wp-content/uploads/2025/03/h1-55.webp" alt="Bank-Grade Security and Cryptographic Safeguards">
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
                    Experience the Future of Banking Today
                </h2>
                <p class="fub-subtitle center" style="margin-bottom: 30px;">
                    Open an account with <?= htmlspecialchars($siteName) ?> in minutes. No credit score impact to apply, and zero ongoing fees.
                </p>
                <a href="signup.php" class="fub-btn fub-btn-primary fub-btn-lg">
                    <i class="fa-solid fa-arrow-right"></i>
                    <span>Apply for Your Account</span>
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/layout/front_footer.php'; ?>