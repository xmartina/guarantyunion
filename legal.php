<?php
if (!defined('WEB_TITLE')) { require_once __DIR__ . '/include/config.php'; }
$pageName = "Legal";
require_once __DIR__ . '/layout/front_header.php';
?>

<!-- ==========================================================================
     LEGAL HERO SECTION (Image 1: fi9.webp)
     ========================================================================== -->
<section class="fub-section" style="padding-top: 50px; padding-bottom: 70px;">
    <div class="fub-container">
        <div class="fub-grid-2">
            <div>
                <span class="fub-badge" style="margin-bottom: 20px;">
                    <span class="fub-badge-dot"></span> Regulatory Oversight & Compliance
                </span>

                <h1 class="fub-title-hero">
                    Transparent, Protected, and <span>Strictly Regulated</span>
                </h1>

                <p class="fub-subtitle" style="margin-bottom: 32px;">
                    At <?= htmlspecialchars($siteName) ?>, we believe regulatory integrity is the foundation of enduring trust. Review our governing charters, consumer rights disclosures, and security standards.
                </p>

                <div style="display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 36px;">
                    <a href="#disclosures" class="fub-btn fub-btn-primary fub-btn-lg">
                        <i class="fa-solid fa-scale-balanced"></i>
                        <span>Browse Legal Disclosures</span>
                    </a>
                    <a href="contact.php" class="fub-btn fub-btn-glass fub-btn-lg">
                        <i class="fa-solid fa-headset"></i>
                        <span>Contact Compliance Office</span>
                    </a>
                </div>

                <div style="display: flex; gap: 24px; color: var(--c-text-muted); font-size: 0.9rem; flex-wrap: wrap;">
                    <span><i class="fa-solid fa-circle-check" style="color: var(--c-primary);"></i> FDIC Insured Depository</span>
                    <span><i class="fa-solid fa-circle-check" style="color: var(--c-primary);"></i> Equal Housing Lender</span>
                    <span><i class="fa-solid fa-circle-check" style="color: var(--c-primary);"></i> FINRA / SEC Reporting</span>
                </div>
            </div>

            <!-- Hero Image Showcase (Image 1) -->
            <div>
                <div class="fub-img-frame" style="aspect-ratio: 16/11;">
                    <img src="wp-content/uploads/2025/04/fi9.webp" alt="<?= htmlspecialchars($siteName) ?> Regulatory Compliance Framework">
                    <div class="fub-img-badge">
                        <div class="fub-img-badge-icon">
                            <i class="fa-solid fa-stamp"></i>
                        </div>
                        <div class="fub-img-badge-text">
                            <strong>Full Depository License</strong>
                            <span>Chartered & Sovereign Audited</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     STATUTORY ACCREDITATION SEALS (Images 8, 9, 10, 11: l1, l2, l3, l4)
     ========================================================================== -->
<div class="fub-container">
    <div class="fub-partners-row">
        <div class="fub-partner-item">
            <img src="wp-content/uploads/2025/03/l1.png" alt="FDIC Insured Depository">
            <span>FDIC Insured Up To $250,000</span>
        </div>
        <div class="fub-partner-item">
            <img src="wp-content/uploads/2025/03/l2.png" alt="PCI-DSS Level 1 Certified">
            <span>PCI-DSS Level 1 Audited</span>
        </div>
        <div class="fub-partner-item">
            <img src="wp-content/uploads/2025/03/l3.png" alt="256-Bit SSL Cryptography">
            <span>256-Bit AES Data Security</span>
        </div>
        <div class="fub-partner-item">
            <img src="wp-content/uploads/2025/03/l4.png" alt="Federal Reserve System">
            <span>Federal Reserve Member</span>
        </div>
    </div>
</div>

<!-- ==========================================================================
     INDUSTRY EXCELLENCE & COMPLIANCE AWARDS (Images 4, 5, 6, 7: aw10, aw11, aw12, aw13)
     ========================================================================== -->
<section class="fub-section" style="background: #011409;">
    <div class="fub-container">
        <div class="fub-section-head">
            <span class="fub-heading-tag">Accreditations & Citations</span>
            <h2 class="fub-title-section">Recognized for <span>Excellence & Transparency</span></h2>
            <p class="fub-subtitle center">
                Independent regulatory oversight bodies and fintech audits consistently rate <?= htmlspecialchars($siteName) ?> at the highest tier of depositor safety.
            </p>
        </div>

        <div class="fub-grid-4">
            <!-- Award 1 (Image 4: aw10.webp) -->
            <div class="fub-card" style="text-align: center; padding: 24px;">
                <img src="wp-content/uploads/2025/03/aw10.webp" alt="Regulatory Compliance Award" style="height: 64px; width: auto; margin: 0 auto 16px auto; object-fit: contain;">
                <h4 style="color: #fff; font-size: 1.05rem; margin-bottom: 6px;">Compliance Benchmark</h4>
                <p style="color: var(--c-text-muted); font-size: 0.84rem;">Recognized for rigorous Anti-Money Laundering & BSA compliance architecture.</p>
            </div>

            <!-- Award 2 (Image 5: aw11.webp) -->
            <div class="fub-card" style="text-align: center; padding: 24px;">
                <img src="wp-content/uploads/2025/03/aw11.webp" alt="Cybersecurity Excellence" style="height: 64px; width: auto; margin: 0 auto 16px auto; object-fit: contain;">
                <h4 style="color: #fff; font-size: 1.05rem; margin-bottom: 6px;">Cyber Defense Tier 1</h4>
                <p style="color: var(--c-text-muted); font-size: 0.84rem;">Zero breach record with institutional cryptographic isolation and hardware tokenization.</p>
            </div>

            <!-- Award 3 (Image 6: aw12.webp) -->
            <div class="fub-card" style="text-align: center; padding: 24px;">
                <img src="wp-content/uploads/2025/03/aw12.webp" alt="Consumer Protection Award" style="height: 64px; width: auto; margin: 0 auto 16px auto; object-fit: contain;">
                <h4 style="color: #fff; font-size: 1.05rem; margin-bottom: 6px;">Consumer Protection</h4>
                <p style="color: var(--c-text-muted); font-size: 0.84rem;">Top rating for clear disclosures, zero hidden fees, and transparent fee schedules.</p>
            </div>

            <!-- Award 4 (Image 7: aw13.webp) -->
            <div class="fub-card" style="text-align: center; padding: 24px;">
                <img src="wp-content/uploads/2025/03/aw13.webp" alt="Fintech Transparency Badge" style="height: 64px; width: auto; margin: 0 auto 16px auto; object-fit: contain;">
                <h4 style="color: #fff; font-size: 1.05rem; margin-bottom: 6px;">Treasury Governance</h4>
                <p style="color: var(--c-text-muted); font-size: 0.84rem;">Audited 1:1 liquid capital reserves backing all personal and commercial checking deposits.</p>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     CORE REGULATORY FRAMEWORK PILLARS
     ========================================================================== -->
<section class="fub-section">
    <div class="fub-container">
        <div class="fub-section-head">
            <span class="fub-heading-tag">Governing Policies</span>
            <h2 class="fub-title-section">Key Legal & <span>Depository Pillars</span></h2>
            <p class="fub-subtitle center">
                A summary of the core regulatory frameworks governing accounts opened with <?= htmlspecialchars($siteName) ?>.
            </p>
        </div>

        <div class="fub-grid-3">
            <div class="fub-card">
                <div class="fub-card-icon">
                    <i class="fa-solid fa-vault"></i>
                </div>
                <h3 class="fub-title-card">FDIC Depository Coverage</h3>
                <p style="color: var(--c-text-muted); font-size: 0.92rem; line-height: 1.6;">
                    Your deposits with <?= htmlspecialchars($siteName) ?> are insured up to $250,000 per depositor for each account ownership category by the FDIC. Funds are never lent out to speculative hedge funds.
                </p>
            </div>

            <div class="fub-card">
                <div class="fub-card-icon">
                    <i class="fa-solid fa-id-card-clip"></i>
                </div>
                <h3 class="fub-title-card">Bank Secrecy Act & KYC</h3>
                <p style="color: var(--c-text-muted); font-size: 0.92rem; line-height: 1.6;">
                    In accordance with federal law and the USA PATRIOT Act, we verify identity information for all new customers to prevent fraud, identity theft, and illicit financial activities.
                </p>
            </div>

            <div class="fub-card">
                <div class="fub-card-icon">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
                <h3 class="fub-title-card">Consumer Privacy & GLBA</h3>
                <p style="color: var(--c-text-muted); font-size: 0.92rem; line-height: 1.6;">
                    Under the Gramm-Leach-Bliley Act (GLBA), we never sell or monetize your personal or financial data to third-party advertisers. Your information remains confidential and strictly encrypted.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     INTERACTIVE LEGAL ACCORDION DISCLOSURES (Images 2, 3: fi10.webp & h1-55.webp)
     ========================================================================== -->
<section class="fub-section" style="background: #011409;" id="disclosures">
    <div class="fub-container">
        <div class="fub-section-head">
            <span class="fub-heading-tag">Detailed Agreements</span>
            <h2 class="fub-title-section">Legal Documentation & <span>Terms of Service</span></h2>
            <p class="fub-subtitle center">
                Click on any section to review the governing terms, account holder rights, and schedule of services.
            </p>
        </div>

        <div class="fub-grid-2" style="align-items: flex-start;">
            <!-- Left: Accordion -->
            <div class="fub-accordion">
                <!-- Section 1 -->
                <div class="fub-accordion-item active">
                    <div class="fub-accordion-header">
                        <span>1. Depository Agreement & Account Terms</span>
                        <div class="fub-accordion-icon"><i class="fa-solid fa-chevron-down"></i></div>
                    </div>
                    <div class="fub-accordion-body">
                        By opening an account with <?= htmlspecialchars($siteName) ?>, you enter into a binding depository agreement. We agree to safeguard your funds, process authorized debits and credits accurately, and maintain 24/7 digital access to your funds. You agree to maintain accurate identity details and promptly review monthly electronic account statements.
                    </div>
                </div>

                <!-- Section 2 -->
                <div class="fub-accordion-item">
                    <div class="fub-accordion-header">
                        <span>2. Privacy Policy & Non-Disclosure Commitment</span>
                        <div class="fub-accordion-icon"><i class="fa-solid fa-chevron-down"></i></div>
                    </div>
                    <div class="fub-accordion-body">
                        We collect only the information necessary to verify your identity and facilitate transactions. We employ military-grade 256-bit encryption for all stored records. We do not sell, rent, or lease customer data. Disclosure occurs only when required by lawful court subpoena or regulatory audit.
                    </div>
                </div>

                <!-- Section 3 -->
                <div class="fub-accordion-item">
                    <div class="fub-accordion-header">
                        <span>3. Regulation E: Electronic Fund Transfers</span>
                        <div class="fub-accordion-icon"><i class="fa-solid fa-chevron-down"></i></div>
                    </div>
                    <div class="fub-accordion-body">
                        Consumers have explicit rights regarding unauthorized electronic fund transfers, debit card transactions, and ACH withdrawals. If you report an unauthorized transfer within 60 days of your statement date, your liability is limited to $0 under our Zero-Liability guarantee.
                    </div>
                </div>

                <!-- Section 4 -->
                <div class="fub-accordion-item">
                    <div class="fub-accordion-header">
                        <span>4. Truth in Savings (Regulation DD & APY)</span>
                        <div class="fub-accordion-icon"><i class="fa-solid fa-chevron-down"></i></div>
                    </div>
                    <div class="fub-accordion-body">
                        Annual Percentage Yield (APY) on High-Yield Vaults is variable and compounded daily based on the prevailing federal funds rate. Interest is credited to your balance at the close of each calendar month. There is no minimum opening deposit requirement to earn the advertised APY.
                    </div>
                </div>

                <!-- Section 5 -->
                <div class="fub-accordion-item">
                    <div class="fub-accordion-header">
                        <span>5. USA PATRIOT Act & Identity Standards</span>
                        <div class="fub-accordion-icon"><i class="fa-solid fa-chevron-down"></i></div>
                    </div>
                    <div class="fub-accordion-body">
                        Important information about procedures for opening a new account: To help the government fight the funding of terrorism and money laundering activities, federal law requires all financial institutions to obtain, verify, and record information that identifies each person or business entity that opens an account.
                    </div>
                </div>

                <!-- Section 6 -->
                <div class="fub-accordion-item">
                    <div class="fub-accordion-header">
                        <span>6. Transparent Fee Schedule ($0 Maintenance)</span>
                        <div class="fub-accordion-icon"><i class="fa-solid fa-chevron-down"></i></div>
                    </div>
                    <div class="fub-accordion-body">
                        Monthly Maintenance Fee: <strong>$0.00</strong><br>
                        Account Opening Minimum: <strong>$0.00</strong><br>
                        Domestic ACH Transfers: <strong>$0.00 (Free)</strong><br>
                        In-Network ATM Withdrawals: <strong>$0.00 (Free)</strong><br>
                        International Outgoing Wire: <strong>$15.00 flat (Zero currency markup)</strong>
                    </div>
                </div>
            </div>

            <!-- Right: Supporting Regulatory Images (Images 2, 3: fi10.webp & h1-55.webp) -->
            <div style="display: flex; flex-direction: column; gap: 24px;">
                <!-- Image 2 -->
                <div class="fub-img-frame" style="aspect-ratio: 16/10;">
                    <img src="wp-content/uploads/2025/04/fi10.webp" alt="Banking License and Institutional Safeguards">
                    <div class="fub-img-badge">
                        <div class="fub-img-badge-icon">
                            <i class="fa-solid fa-file-shield"></i>
                        </div>
                        <div class="fub-img-badge-text">
                            <strong>Statutory Depository</strong>
                            <span>Audited & Certified Reserves</span>
                        </div>
                    </div>
                </div>

                <!-- Image 3 -->
                <div class="fub-img-frame" style="aspect-ratio: 16/10;">
                    <img src="wp-content/uploads/2025/03/h1-55.webp" alt="Data Security and Cryptographic Standards">
                    <div class="fub-img-badge">
                        <div class="fub-img-badge-icon">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <div class="fub-img-badge-text">
                            <strong>Data Sovereignty</strong>
                            <span>256-Bit Cryptographic Storage</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     COMPLIANCE & LEGAL NOTICE DISPATCH DESK
     ========================================================================== -->
<section class="fub-section">
    <div class="fub-container">
        <div class="fub-card" style="padding: 40px; background: linear-gradient(135deg, #021a0d 0%, #063119 100%); border-color: var(--c-border);">
            <div class="fub-grid-2">
                <div>
                    <span class="fub-badge" style="margin-bottom: 12px;">Office of the General Counsel</span>
                    <h3 class="fub-title-card" style="font-size: 1.8rem; margin-bottom: 12px;">
                        Regulatory Inquiries & Legal Notices
                    </h3>
                    <p style="color: var(--c-text-muted); font-size: 0.95rem; line-height: 1.7; margin-bottom: 20px;">
                        For regulatory correspondence, subpoenas, service of process, or whistleblower reports, please address formal communications directly to our compliance division.
                    </p>
                    <div style="display: flex; flex-direction: column; gap: 10px; color: #fff; font-size: 0.95rem;">
                        <div><i class="fa-solid fa-location-dot" style="color: var(--c-primary); margin-right: 8px;"></i> <?= htmlspecialchars($siteAddress) ?></div>
                        <div><i class="fa-solid fa-envelope" style="color: var(--c-primary); margin-right: 8px;"></i> legal@<?= parse_url(defined('WEB_URL') ? WEB_URL : 'fincaunitybank.com', PHP_URL_HOST) ?></div>
                        <div><i class="fa-solid fa-phone" style="color: var(--c-primary); margin-right: 8px;"></i> <?= htmlspecialchars($sitePhone) ?> (Ext. 400 - Compliance)</div>
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; justify-content: center; align-items: flex-start; gap: 16px; border-left: 1px solid rgba(255, 255, 255, 0.08); padding-left: 32px;">
                    <div style="color: var(--c-text-muted); font-size: 0.9rem;">
                        Looking to open a protected, insured personal or commercial checking account?
                    </div>
                    <a href="signup.php" class="fub-btn fub-btn-primary fub-btn-lg">
                        <i class="fa-solid fa-shield-check"></i>
                        <span>Open Account In 3 Minutes</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/layout/front_footer.php'; ?>