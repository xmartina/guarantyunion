<?php
/**
 * Finca Unity Bank - Modern Front Footer
 * Professional, high-performance, mobile-responsive banking footer
 */

$siteName    = isset($siteName) ? $siteName : (defined('WEB_TITLE') ? WEB_TITLE : "Finca Unity Bank Plc");
$siteEmail   = isset($siteEmail) ? $siteEmail : (defined('WEB_EMAIL') ? WEB_EMAIL : "info@fincaunitybank.com");
$siteTagline = isset($siteTagline) ? $siteTagline : "Secured Banking & Finance";
$sitePhone   = isset($sitePhone) ? $sitePhone : "+1 (800) 492-3820";
$siteAddress = isset($siteAddress) ? $siteAddress : "100 Financial Plaza, Wall St, New York, NY 10005";
?>

    <!-- Main Footer -->
    <footer class="fub-footer" id="fubMainFooter">
        <!-- Ambient Background Glow -->
        <div class="ambient-glow ambient-glow-emerald" style="width: 500px; height: 500px; bottom: 0; left: 20%;"></div>

        <div class="fub-container">
            
            <!-- Newsletter / Market Insights Card -->
            <div class="fub-footer-newsletter">
                <div class="fub-grid-2">
                    <div>
                        <span class="fub-badge" style="margin-bottom: 12px;">
                            <span class="fub-badge-dot"></span> Weekly Intelligence
                        </span>
                        <h3 class="fub-title-card" style="font-size: 1.7rem; margin-bottom: 8px;">
                            Subscribe for Institutional Financial Insights & Market Trends
                        </h3>
                        <p class="fub-subtitle" style="font-size: 0.95rem;">
                            Join over 150,000 executives and smart savers receiving curated global economic briefings, interest rate analysis, and wealth strategies.
                        </p>
                    </div>

                    <div>
                        <form id="fubNewsletterForm" onsubmit="event.preventDefault(); document.getElementById('newsletterSuccessMsg').style.display='block'; this.reset();" style="display: flex; gap: 10px; flex-wrap: wrap;">
                            <input type="email" required placeholder="Enter your business or personal email" class="fub-input" style="flex: 1; min-width: 220px;" id="newsletterEmailInput">
                            <button type="submit" class="fub-btn fub-btn-primary" id="btnNewsletterSubmit">
                                <span>Subscribe</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </form>
                        <div id="newsletterSuccessMsg" style="display: none; color: var(--c-primary); font-size: 0.85rem; margin-top: 10px; font-weight: 600;">
                            <i class="fa-solid fa-circle-check"></i> Thank you! You've been successfully subscribed to our briefing.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Columns Grid -->
            <div class="fub-footer-grid">
                <!-- Col 1: Brand Info -->
                <div class="fub-footer-brand">
                    <a href="index.php" class="fub-brand">
                        <img src="assets/img/logo.png" alt="<?= htmlspecialchars($siteName) ?>" class="fub-brand-logo" onerror="this.style.display='none'; document.getElementById('footerBrandFallback').style.display='flex';">
                        <div id="footerBrandFallback" class="fub-brand-fallback" style="display:none;">
                            <div class="fub-brand-icon-box">F</div>
                            <span><?= htmlspecialchars($siteName) ?></span>
                        </div>
                    </a>
                    <p>
                        <?= htmlspecialchars($siteName) ?> is a premier global financial institution combining traditional depository security with next-generation algorithmic treasury, smart wealth management, and frictionless international settlement.
                    </p>
                    <div class="fub-footer-socials">
                        <a href="https://linkedin.com" target="_blank" rel="noopener" class="fub-social-btn" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="https://twitter.com" target="_blank" rel="noopener" class="fub-social-btn" aria-label="X / Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="https://facebook.com" target="_blank" rel="noopener" class="fub-social-btn" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="https://instagram.com" target="_blank" rel="noopener" class="fub-social-btn" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>

                <!-- Col 2: Navigation -->
                <div>
                    <h4 class="fub-footer-title">Navigation</h4>
                    <ul class="fub-footer-links">
                        <li><a href="index.php"><i class="fa-solid fa-angle-right"></i> Home</a></li>
                        <li><a href="features.php"><i class="fa-solid fa-angle-right"></i> Features & Suite</a></li>
                        <li><a href="about.php"><i class="fa-solid fa-angle-right"></i> About <?= htmlspecialchars($siteName) ?></a></li>
                        <li><a href="contact.php"><i class="fa-solid fa-angle-right"></i> Contact Concierge</a></li>
                        <li><a href="legal.php"><i class="fa-solid fa-angle-right"></i> Legal & Compliance</a></li>
                        <li><a href="member-portal.php"><i class="fa-solid fa-angle-right"></i> Online Banking Login</a></li>
                        <li><a href="signup.php"><i class="fa-solid fa-angle-right"></i> Open New Account</a></li>
                    </ul>
                </div>

                <!-- Col 3: Banking Solutions -->
                <div>
                    <h4 class="fub-footer-title">Solutions</h4>
                    <ul class="fub-footer-links">
                        <li><a href="features.php"><i class="fa-solid fa-check" style="color: var(--c-primary);"></i> High-Yield Checking</a></li>
                        <li><a href="features.php"><i class="fa-solid fa-check" style="color: var(--c-primary);"></i> Smart Vault Savings</a></li>
                        <li><a href="features.php"><i class="fa-solid fa-check" style="color: var(--c-primary);"></i> Multi-Currency Treasury</a></li>
                        <li><a href="features.php"><i class="fa-solid fa-check" style="color: var(--c-primary);"></i> Metal & Virtual Cards</a></li>
                        <li><a href="features.php"><i class="fa-solid fa-check" style="color: var(--c-primary);"></i> Commercial Lines</a></li>
                        <li><a href="features.php"><i class="fa-solid fa-check" style="color: var(--c-primary);"></i> Private Wealth Desk</a></li>
                    </ul>
                </div>

                <!-- Col 4: Concierge & Security -->
                <div>
                    <h4 class="fub-footer-title">Concierge & Desk</h4>
                    <ul class="fub-footer-links">
                        <li>
                            <a href="tel:<?= preg_replace('/[^0-9+]/', '', $sitePhone) ?>">
                                <i class="fa-solid fa-phone" style="color: var(--c-primary);"></i>
                                <?= htmlspecialchars($sitePhone) ?>
                            </a>
                        </li>
                        <li>
                            <a href="mailto:<?= htmlspecialchars($siteEmail) ?>">
                                <i class="fa-solid fa-envelope" style="color: var(--c-primary);"></i>
                                <?= htmlspecialchars($siteEmail) ?>
                            </a>
                        </li>
                        <li>
                            <span style="color: var(--c-text-muted); font-size: 0.9rem; display: flex; gap: 8px;">
                                <i class="fa-solid fa-location-dot" style="color: var(--c-primary); margin-top: 4px;"></i>
                                <?= htmlspecialchars($siteAddress) ?>
                            </span>
                        </li>
                        <li>
                            <span style="color: var(--c-text-dim); font-size: 0.85rem; display: flex; gap: 8px; margin-top: 6px;">
                                <i class="fa-solid fa-clock" style="color: var(--c-primary); margin-top: 2px;"></i>
                                24/7 Digital Banking & Priority Desk
                            </span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Regulatory Disclosures & FDIC Notice -->
            <div class="fub-disclaimer">
                <p>
                    <strong>Regulatory Notice:</strong> Depository services provided by <?= htmlspecialchars($siteName) ?>. Deposits are FDIC-insured up to $250,000 per depositor for each account ownership category. Investment products, digital treasury assets, and wealth advisory services are not insured by the FDIC, are not deposits or other obligations of <?= htmlspecialchars($siteName) ?>, and may lose value. Equal Housing Lender <i class="fa-solid fa-house"></i>. Member of the Federal Reserve System. All trademarks, service marks, and logos are the property of their respective owners.
                </p>
            </div>

            <!-- Footer Bottom Bar -->
            <div class="fub-footer-bottom">
                <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($siteName) ?>. All rights reserved.</p>
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <a href="legal.php" style="color: var(--c-text-muted); hover: var(--c-primary);">Terms of Service</a>
                    <a href="legal.php" style="color: var(--c-text-muted); hover: var(--c-primary);">Privacy Policy</a>
                    <a href="legal.php" style="color: var(--c-text-muted); hover: var(--c-primary);">FDIC Disclosures</a>
                    <a href="legal.php" style="color: var(--c-text-muted); hover: var(--c-primary);">Security Statement</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button type="button" id="fubBackToTop" aria-label="Back to top" style="display: none; position: fixed; bottom: 28px; right: 28px; z-index: 999; width: 44px; height: 44px; border-radius: 50%; background: var(--c-primary); color: var(--c-text-dark); border: none; font-size: 1.1rem; cursor: pointer; box-shadow: 0 4px 18px rgba(195, 246, 60, 0.4); transition: transform 0.2s;" onclick="window.scrollTo({top: 0, behavior: 'smooth'});">
        <i class="fa-solid fa-arrow-up"></i>
    </button>

    <!-- Interactive JavaScript Engine -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // --- 1. Mobile Drawer Toggle ---
        const hamburgerBtn = document.getElementById('fubHamburgerBtn');
        const drawerCloseBtn = document.getElementById('fubDrawerCloseBtn');
        const drawerBackdrop = document.getElementById('fubDrawerBackdrop');
        const mobileDrawer = document.getElementById('fubMobileDrawer');

        function openDrawer() {
            if (mobileDrawer) mobileDrawer.classList.add('active');
            if (drawerBackdrop) drawerBackdrop.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeDrawer() {
            if (mobileDrawer) mobileDrawer.classList.remove('active');
            if (drawerBackdrop) drawerBackdrop.classList.remove('active');
            document.body.style.overflow = '';
        }

        if (hamburgerBtn) hamburgerBtn.addEventListener('click', openDrawer);
        if (drawerCloseBtn) drawerCloseBtn.addEventListener('click', closeDrawer);
        if (drawerBackdrop) drawerBackdrop.addEventListener('click', closeDrawer);

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && mobileDrawer && mobileDrawer.classList.contains('active')) {
                closeDrawer();
            }
        });

        // --- 2. Sticky Header Scroll Effect ---
        const header = document.getElementById('fubMainHeader');
        const backToTop = document.getElementById('fubBackToTop');

        window.addEventListener('scroll', function () {
            if (window.scrollY > 40) {
                if (header) header.classList.add('scrolled');
            } else {
                if (header) header.classList.remove('scrolled');
            }

            if (window.scrollY > 400) {
                if (backToTop) backToTop.style.display = 'flex';
            } else {
                if (backToTop) backToTop.style.display = 'none';
            }
        });

        // --- 3. Interactive Tab Components ---
        const tabButtons = document.querySelectorAll('.fub-tab-btn');
        tabButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const targetId = this.getAttribute('data-tab');
                const container = this.closest('.fub-tabs-container') || document;
                
                // Remove active from siblings
                container.querySelectorAll('.fub-tab-btn').forEach(b => b.classList.remove('active'));
                container.querySelectorAll('.fub-tab-pane').forEach(p => p.classList.remove('active'));

                // Activate selected
                this.classList.add('active');
                const targetPane = document.getElementById(targetId);
                if (targetPane) targetPane.classList.add('active');
            });
        });

        // --- 4. Interactive Accordion Components ---
        const accordionHeaders = document.querySelectorAll('.fub-accordion-header');
        accordionHeaders.forEach(headerEl => {
            headerEl.addEventListener('click', function () {
                const item = this.closest('.fub-accordion-item');
                const parent = item.parentElement;
                
                const wasActive = item.classList.contains('active');
                if (parent) {
                    parent.querySelectorAll('.fub-accordion-item').forEach(it => it.classList.remove('active'));
                }
                if (!wasActive) {
                    item.classList.add('active');
                }
            });
        });

        // --- 5. Interactive APY / Savings Calculator (if present) ---
        const calcSlider = document.getElementById('calcDepositSlider');
        const calcTermSlider = document.getElementById('calcTermSlider');
        if (calcSlider) {
            function updateCalculator() {
                const deposit = parseFloat(calcSlider.value) || 25000;
                const months = calcTermSlider ? (parseFloat(calcTermSlider.value) || 12) : 12;
                const apy = 0.0485; // 4.85% APY
                
                const depositValDisplay = document.getElementById('calcDepositVal');
                const termValDisplay = document.getElementById('calcTermVal');
                const earningsDisplay = document.getElementById('calcEarningsTotal');
                const balanceDisplay = document.getElementById('calcFinalBalance');

                if (depositValDisplay) depositValDisplay.textContent = '$' + deposit.toLocaleString();
                if (termValDisplay) termValDisplay.textContent = months + ' Months';

                // Compound interest monthly
                const ratePerMonth = apy / 12;
                const finalBalance = deposit * Math.pow(1 + ratePerMonth, months);
                const earnings = finalBalance - deposit;

                if (earningsDisplay) earningsDisplay.textContent = '+$' + Math.round(earnings).toLocaleString();
                if (balanceDisplay) balanceDisplay.textContent = '$' + Math.round(finalBalance).toLocaleString();
            }

            calcSlider.addEventListener('input', updateCalculator);
            if (calcTermSlider) calcTermSlider.addEventListener('input', updateCalculator);
            updateCalculator();
        }
    });
    </script>
   
   <?php if(function_exists('support_plugin')) support_plugin(); ?>
   <?php if(function_exists('translator_script')) translator_script(); ?>
</body>
</html>
