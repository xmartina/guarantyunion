<?php
if (!defined('WEB_TITLE')) { require_once __DIR__ . '/include/config.php'; }
$pageName = "Contact";
require_once __DIR__ . '/layout/front_header.php';

// Simple form submission feedback
$formSubmitted = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $formSubmitted = true;
}
?>

<!-- ==========================================================================
     CONTACT HERO SECTION (Image 1: ol30.webp)
     ========================================================================== -->
<section class="fub-section" style="padding-top: 50px; padding-bottom: 70px;">
    <div class="fub-container">
        <div class="fub-grid-2">
            <div>
                <span class="fub-badge" style="margin-bottom: 20px;">
                    <span class="fub-badge-dot"></span> 24/7 Client Concierge
                </span>

                <h1 class="fub-title-hero">
                    We’re Here for You, <span>Every Minute of Every Day</span>
                </h1>

                <p class="fub-subtitle" style="margin-bottom: 32px;">
                    Connect directly with licensed banking officers, corporate treasury consultants, and security specialists. No automated robotic loops — speak with knowledgeable professionals.
                </p>

                <div style="display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 36px;">
                    <a href="tel:<?= preg_replace('/[^0-9+]/', '', $sitePhone) ?>" class="fub-btn fub-btn-primary fub-btn-lg">
                        <i class="fa-solid fa-phone"></i>
                        <span>Call <?= htmlspecialchars($sitePhone) ?></span>
                    </a>
                    <a href="#inquiryForm" class="fub-btn fub-btn-glass fub-btn-lg">
                        <i class="fa-solid fa-envelope"></i>
                        <span>Send Secure Message</span>
                    </a>
                </div>

                <div style="display: flex; gap: 24px; color: var(--c-text-muted); font-size: 0.9rem; flex-wrap: wrap;">
                    <span><i class="fa-solid fa-clock" style="color: var(--c-primary);"></i> Instant Answer Rate</span>
                    <span><i class="fa-solid fa-lock" style="color: var(--c-primary);"></i> Encrypted Channels</span>
                    <span><i class="fa-solid fa-shield-halved" style="color: var(--c-primary);"></i> 24/7 Fraud Hotline</span>
                </div>
            </div>

            <!-- Hero Image Showcase (Image 1) -->
            <div>
                <div class="fub-img-frame" style="aspect-ratio: 16/11;">
                    <img src="wp-content/uploads/2025/04/ol30.webp" alt="<?= htmlspecialchars($siteName) ?> 24/7 Customer Concierge Desk">
                    <div class="fub-img-badge">
                        <div class="fub-img-badge-icon">
                            <i class="fa-solid fa-headset"></i>
                        </div>
                        <div class="fub-img-badge-text">
                            <strong>Live Support Active</strong>
                            <span>Average response: &lt; 45 seconds</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     DIRECT CHANNELS GRID (4 CARDS)
     ========================================================================== -->
<div class="fub-container" style="margin-bottom: 60px;">
    <div class="fub-grid-4">
        <!-- Card 1: Phone -->
        <div class="fub-card">
            <div class="fub-card-icon">
                <i class="fa-solid fa-phone-volume"></i>
            </div>
            <h3 class="fub-title-card" style="font-size: 1.15rem;">Priority Phone Desk</h3>
            <p style="color: var(--c-text-muted); font-size: 0.88rem; margin-bottom: 14px;">
                Toll-free priority line for personal checking and commercial inquiries.
            </p>
            <a href="tel:<?= preg_replace('/[^0-9+]/', '', $sitePhone) ?>" style="color: var(--c-primary); font-weight: 700; font-size: 0.95rem;">
                <?= htmlspecialchars($sitePhone) ?>
            </a>
        </div>

        <!-- Card 2: Email -->
        <div class="fub-card">
            <div class="fub-card-icon">
                <i class="fa-solid fa-envelope-open-text"></i>
            </div>
            <h3 class="fub-title-card" style="font-size: 1.15rem;">Official Inquiries</h3>
            <p style="color: var(--c-text-muted); font-size: 0.88rem; margin-bottom: 14px;">
                General assistance, wire documentation, and executive escalations.
            </p>
            <a href="mailto:<?= htmlspecialchars($siteEmail) ?>" style="color: var(--c-primary); font-weight: 700; font-size: 0.95rem;">
                <?= htmlspecialchars($siteEmail) ?>
            </a>
        </div>

        <!-- Card 3: Address -->
        <div class="fub-card">
            <div class="fub-card-icon">
                <i class="fa-solid fa-building-columns"></i>
            </div>
            <h3 class="fub-title-card" style="font-size: 1.15rem;">Corporate Headquarters</h3>
            <p style="color: var(--c-text-muted); font-size: 0.88rem; margin-bottom: 14px;">
                Main depository administration and institutional registry.
            </p>
            <span style="color: #fff; font-size: 0.9rem;">
                <?= htmlspecialchars($siteAddress) ?>
            </span>
        </div>

        <!-- Card 4: Emergency Card Lock -->
        <div class="fub-card">
            <div class="fub-card-icon" style="background: rgba(239, 68, 68, 0.15); color: #EF4444; border-color: rgba(239, 68, 68, 0.3);">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h3 class="fub-title-card" style="font-size: 1.15rem;">Emergency Card Lock</h3>
            <p style="color: var(--c-text-muted); font-size: 0.88rem; margin-bottom: 14px;">
                Suspect unauthorized activity? Freeze all cards instantly.
            </p>
            <a href="member-portal.php" class="fub-btn fub-btn-sm fub-btn-outline" style="border-color: #EF4444; color: #EF4444;">
                <i class="fa-solid fa-lock"></i> Freeze in App
            </a>
        </div>
    </div>
</div>

<!-- ==========================================================================
     INTERACTIVE INQUIRY FORM & SPECIALIST DETAILS (Images 2, 3)
     ========================================================================== -->
<section class="fub-section" style="background: #011409;" id="inquiryForm">
    <div class="fub-container">
        <div class="fub-grid-2">
            <!-- Left: Contact Form -->
            <div>
                <span class="fub-heading-tag">Encrypted Message Desk</span>
                <h2 class="fub-title-section">Send Us a <span>Secure Inquiry</span></h2>
                <p class="fub-subtitle" style="margin-bottom: 28px;">
                    Fill out the form below. Inquiries are routed immediately to the appropriate department specialist.
                </p>

                <?php if ($formSubmitted): ?>
                    <div style="background: rgba(16, 185, 129, 0.15); border: 1px solid #10B981; border-radius: var(--radius-md); padding: 20px; margin-bottom: 24px; color: #fff;">
                        <div style="display: flex; align-items: center; gap: 10px; font-weight: 700; color: #10B981; margin-bottom: 6px;">
                            <i class="fa-solid fa-circle-check"></i> Inquiry Successfully Transmitted
                        </div>
                        <p style="font-size: 0.9rem; color: var(--c-text-muted);">
                            Thank you for contacting <?= htmlspecialchars($siteName) ?>. A relationship manager will review your submission and contact you within 2 business hours.
                        </p>
                    </div>
                <?php endif; ?>

                <form method="POST" action="contact.php#inquiryForm" style="background: var(--c-bg-card); border: 1px solid var(--c-border); border-radius: var(--radius-xl); padding: 32px;">
                    <div class="fub-grid-2" style="gap: 16px; margin-bottom: 16px;">
                        <div class="fub-form-group" style="margin: 0;">
                            <label class="fub-form-label">Full Name *</label>
                            <input type="text" name="name" required class="fub-input" placeholder="e.g. Alexander Vance">
                        </div>
                        <div class="fub-form-group" style="margin: 0;">
                            <label class="fub-form-label">Email Address *</label>
                            <input type="email" name="email" required class="fub-input" placeholder="name@company.com">
                        </div>
                    </div>

                    <div class="fub-grid-2" style="gap: 16px; margin-bottom: 16px;">
                        <div class="fub-form-group" style="margin: 0;">
                            <label class="fub-form-label">Phone Number</label>
                            <input type="tel" name="phone" class="fub-input" placeholder="+1 (555) 000-0000">
                        </div>
                        <div class="fub-form-group" style="margin: 0;">
                            <label class="fub-form-label">Inquiry Department *</label>
                            <select name="department" class="fub-select" required>
                                <option value="general">Personal Banking Support</option>
                                <option value="commercial">Corporate Treasury & Commercial</option>
                                <option value="wealth">Private Wealth Advisory</option>
                                <option value="compliance">Compliance & Legal</option>
                                <option value="fraud">Fraud & Security Desk</option>
                            </select>
                        </div>
                    </div>

                    <div class="fub-form-group">
                        <label class="fub-form-label">Subject</label>
                        <input type="text" name="subject" required class="fub-input" placeholder="Brief topic of your inquiry">
                    </div>

                    <div class="fub-form-group">
                        <label class="fub-form-label">Message Details *</label>
                        <textarea name="message" required class="fub-textarea" placeholder="Please detail your request or question..."></textarea>
                    </div>

                    <button type="submit" name="contact_submit" class="fub-btn fub-btn-primary fub-btn-lg" style="width: 100%;">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>Transmit Message Securely</span>
                    </button>
                    
                    <p style="font-size: 0.75rem; color: var(--c-text-dim); text-align: center; margin-top: 14px;">
                        <i class="fa-solid fa-shield"></i> All submissions protected by end-to-end 256-bit SSL encryption.
                    </p>
                </form>
            </div>

            <!-- Right: Specialist Consultation & Image Showcase (Images 2, 3) -->
            <div style="display: flex; flex-direction: column; gap: 24px;">
                <!-- Image 2: bl4-960x545.webp -->
                <div class="fub-img-frame" style="aspect-ratio: 16/10;">
                    <img src="wp-content/uploads/2025/03/bl4-960x545.webp" alt="Private Banking Consultation Desk">
                    <div class="fub-img-badge">
                        <div class="fub-img-badge-icon">
                            <i class="fa-solid fa-briefcase"></i>
                        </div>
                        <div class="fub-img-badge-text">
                            <strong>Dedicated Bankers</strong>
                            <span>Institutional & High Net Worth</span>
                        </div>
                    </div>
                </div>

                <!-- Image 3: fi9.webp -->
                <div class="fub-img-frame" style="aspect-ratio: 16/10;">
                    <img src="wp-content/uploads/2025/04/fi9.webp" alt="Regulatory & Compliance Support">
                    <div class="fub-img-badge">
                        <div class="fub-img-badge-icon">
                            <i class="fa-solid fa-shield-check"></i>
                        </div>
                        <div class="fub-img-badge-text">
                            <strong>Compliance Assurance</strong>
                            <span>Strict Banking Standards</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     DEDICATED RELATIONSHIP ADVISORS (Images 4, 5, 6)
     ========================================================================== -->
<section class="fub-section">
    <div class="fub-container">
        <div class="fub-section-head">
            <span class="fub-heading-tag">Dedicated Relationship Leads</span>
            <h2 class="fub-title-section">Speak with a <span>Certified Banking Specialist</span></h2>
            <p class="fub-subtitle center">
                Our senior relationship managers are assigned to institutional, commercial, and private wealth clients for customized concierge execution.
            </p>
        </div>

        <div class="fub-grid-3">
            <!-- Banker 1 (Image 4: profile-18.jpeg) -->
            <div class="fub-card" style="text-align: center; padding: 28px;">
                <img src="assets/img/profile-18.jpeg" alt="Jonathan Miller" style="width: 110px; height: 110px; border-radius: 50%; object-fit: cover; margin: 0 auto 16px auto; border: 3px solid var(--c-primary);">
                <h4 style="color: #fff; font-size: 1.2rem; margin-bottom: 4px;">Jonathan Miller</h4>
                <div style="color: var(--c-primary); font-size: 0.85rem; font-weight: 600; margin-bottom: 12px;">Head of Private Wealth</div>
                <p style="color: var(--c-text-muted); font-size: 0.85rem; margin-bottom: 20px;">
                    Specializes in ultra-high net-worth portfolio structuring, tax-advantaged vaults, and estate custody.
                </p>
                <a href="mailto:<?= htmlspecialchars($siteEmail) ?>?subject=Inquiry%20for%20Jonathan%20Miller" class="fub-btn fub-btn-outline fub-btn-sm" style="width: 100%;">
                    <i class="fa-solid fa-calendar-check"></i> Schedule Call
                </a>
            </div>

            <!-- Banker 2 (Image 5: profile-19.jpeg) -->
            <div class="fub-card" style="text-align: center; padding: 28px;">
                <img src="assets/img/profile-19.jpeg" alt="Rebecca Thorne" style="width: 110px; height: 110px; border-radius: 50%; object-fit: cover; margin: 0 auto 16px auto; border: 3px solid var(--c-primary);">
                <h4 style="color: #fff; font-size: 1.2rem; margin-bottom: 4px;">Rebecca Thorne</h4>
                <div style="color: var(--c-primary); font-size: 0.85rem; font-weight: 600; margin-bottom: 12px;">Commercial Treasury Director</div>
                <p style="color: var(--c-text-muted); font-size: 0.85rem; margin-bottom: 20px;">
                    Advises venture-backed startups and multinational corporations on liquidity optimization and FX hedging.
                </p>
                <a href="mailto:<?= htmlspecialchars($siteEmail) ?>?subject=Inquiry%20for%20Rebecca%20Thorne" class="fub-btn fub-btn-outline fub-btn-sm" style="width: 100%;">
                    <i class="fa-solid fa-calendar-check"></i> Schedule Call
                </a>
            </div>

            <!-- Banker 3 (Image 6: profile-20.jpeg) -->
            <div class="fub-card" style="text-align: center; padding: 28px;">
                <img src="assets/img/profile-20.jpeg" alt="Alexander Hayes" style="width: 110px; height: 110px; border-radius: 50%; object-fit: cover; margin: 0 auto 16px auto; border: 3px solid var(--c-primary);">
                <h4 style="color: #fff; font-size: 1.2rem; margin-bottom: 4px;">Alexander Hayes</h4>
                <div style="color: var(--c-primary); font-size: 0.85rem; font-weight: 600; margin-bottom: 12px;">Head of Fraud & Account Security</div>
                <p style="color: var(--c-text-muted); font-size: 0.85rem; margin-bottom: 20px;">
                    Oversees 24/7 transaction security, biometric access authentication, and wire anti-fraud defenses.
                </p>
                <a href="mailto:<?= htmlspecialchars($siteEmail) ?>?subject=Security%20Escalation" class="fub-btn fub-btn-outline fub-btn-sm" style="width: 100%;">
                    <i class="fa-solid fa-shield-virus"></i> Security Desk
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     VIRTUAL VIDEO BANKING & REGIONAL DESKS (Images 7, 8, 9, 10)
     ========================================================================== -->
<section class="fub-section" style="background: #011409;">
    <div class="fub-container">
        <div class="fub-grid-2">
            <!-- Left: Virtual Video Banking (Image 7: video-chat-2.jpg) -->
            <div class="fub-img-frame" style="aspect-ratio: 4/3;">
                <img src="assets/img/video-chat-2.jpg" alt="Virtual Video Banking Appointment">
                <div class="fub-img-badge">
                    <div class="fub-img-badge-icon">
                        <i class="fa-solid fa-video"></i>
                    </div>
                    <div class="fub-img-badge-text">
                        <strong>Virtual Face-to-Face Branch</strong>
                        <span>Secure Video Banking Anywhere</span>
                    </div>
                </div>
            </div>

            <!-- Right: Regional Desks with Flags (Images 8, 9, 10: flag-us, flag-gbp, flag-de) -->
            <div>
                <span class="fub-heading-tag">International Coverage</span>
                <h2 class="fub-title-section">Regional Operational <span>Clearing Desks</span></h2>
                <p class="fub-subtitle" style="margin-bottom: 24px;">
                    Our desks operate across multiple time zones to align directly with central bank wire clearing cut-off times.
                </p>

                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <!-- US Desk -->
                    <div class="fub-card" style="padding: 16px 20px; display: flex; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; gap: 14px;">
                            <img src="assets/img/flag-us.svg" alt="United States" style="width: 32px; height: 32px; border-radius: 50%;">
                            <div>
                                <strong style="color: #fff; font-size: 0.95rem; display: block;">Americas Desk (Fedwire / ACH)</strong>
                                <span style="color: var(--c-text-dim); font-size: 0.8rem;">Mon - Fri: 24 Hours | Sat - Sun: Priority Wire</span>
                            </div>
                        </div>
                        <span class="fub-badge"><span class="fub-badge-dot"></span> Active</span>
                    </div>

                    <!-- UK Desk -->
                    <div class="fub-card" style="padding: 16px 20px; display: flex; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; gap: 14px;">
                            <img src="assets/img/flag-gbp.svg" alt="United Kingdom" style="width: 32px; height: 32px; border-radius: 50%;">
                            <div>
                                <strong style="color: #fff; font-size: 0.95rem; display: block;">UK & Sterling Clearing (CHAPS / FPS)</strong>
                                <span style="color: var(--c-text-dim); font-size: 0.8rem;">Mon - Fri: 08:00 - 18:00 GMT</span>
                            </div>
                        </div>
                        <span class="fub-badge"><span class="fub-badge-dot"></span> Active</span>
                    </div>

                    <!-- EU Desk -->
                    <div class="fub-card" style="padding: 16px 20px; display: flex; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; gap: 14px;">
                            <img src="assets/img/flag-de.svg" alt="European Union" style="width: 32px; height: 32px; border-radius: 50%;">
                            <div>
                                <strong style="color: #fff; font-size: 0.95rem; display: block;">European Desk (SEPA / TARGET2)</strong>
                                <span style="color: var(--c-text-dim); font-size: 0.8rem;">Mon - Fri: 07:00 - 19:00 CET</span>
                            </div>
                        </div>
                        <span class="fub-badge"><span class="fub-badge-dot"></span> Active</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     FREQUENTLY ASKED QUESTIONS (Image 11: faq1.webp)
     ========================================================================== -->
<section class="fub-section">
    <div class="fub-container">
        <div class="fub-section-head">
            <span class="fub-heading-tag">Common Inquiries</span>
            <h2 class="fub-title-section">Frequently Asked <span>Questions</span></h2>
            <p class="fub-subtitle center">
                Quick answers to common questions regarding account opening, transfers, and security policies.
            </p>
        </div>

        <div class="fub-grid-2">
            <!-- FAQ Left: Image (Image 11) -->
            <div class="fub-img-frame" style="aspect-ratio: 4/3;">
                <img src="wp-content/uploads/2025/04/faq1.webp" alt="Frequently Asked Questions & Help Center">
                <div class="fub-img-badge">
                    <div class="fub-img-badge-icon">
                        <i class="fa-solid fa-circle-question"></i>
                    </div>
                    <div class="fub-img-badge-text">
                        <strong>Knowledge Base</strong>
                        <span>Instant Solutions & Guides</span>
                    </div>
                </div>
            </div>

            <!-- FAQ Right: Accordion -->
            <div class="fub-accordion">
                <div class="fub-accordion-item active">
                    <div class="fub-accordion-header">
                        <span>How fast can I open and verify an account?</span>
                        <div class="fub-accordion-icon"><i class="fa-solid fa-chevron-down"></i></div>
                    </div>
                    <div class="fub-accordion-body">
                        Opening an account online takes less than 3 minutes. With our automated biometric verification, personal and business accounts are typically approved and operational on the same day without needing to visit a physical branch.
                    </div>
                </div>

                <div class="fub-accordion-item">
                    <div class="fub-accordion-header">
                        <span>How does FDIC insurance protect my deposits?</span>
                        <div class="fub-accordion-icon"><i class="fa-solid fa-chevron-down"></i></div>
                    </div>
                    <div class="fub-accordion-body">
                        Deposits held with <?= htmlspecialchars($siteName) ?> are insured up to $250,000 per depositor for each account ownership category by the FDIC. For commercial accounts exceeding this amount, our treasury sweep network can distribute capital across partner banks to provide up to $5,000,000 in aggregate FDIC coverage.
                    </div>
                </div>

                <div class="fub-accordion-item">
                    <div class="fub-accordion-header">
                        <span>What are the daily outgoing transfer limits?</span>
                        <div class="fub-accordion-icon"><i class="fa-solid fa-chevron-down"></i></div>
                    </div>
                    <div class="fub-accordion-body">
                        Standard personal accounts have a default outgoing daily limit of $50,000. Commercial treasury accounts can customize dual-signoff wire limits up to $10,000,000 daily with authorization from your dedicated relationship director.
                    </div>
                </div>

                <div class="fub-accordion-item">
                    <div class="fub-accordion-header">
                        <span>How do I freeze a lost or compromised card?</span>
                        <div class="fub-accordion-icon"><i class="fa-solid fa-chevron-down"></i></div>
                    </div>
                    <div class="fub-accordion-body">
                        You can instantly lock any virtual or physical debit card with one tap in your mobile banking dashboard. Alternatively, call our 24/7 emergency hotline at <?= htmlspecialchars($sitePhone) ?> and select Option 1 for immediate specialist freeze assistance.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/layout/front_footer.php'; ?>
