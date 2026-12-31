<?php
require_once __DIR__ . '/includes/init.php';

$pageTitle  = 'AdmitSpark — Seamless Admissions, Smarter Starts';
$activePage = 'home';

$hasStep1     = !empty($_SESSION['admitspark']['step1_completed']);
$hasSubmitted = !empty($_SESSION['admitspark']['submitted']);

require_once __DIR__ . '/includes/header.php';
?>
<main class="as-main">
    <section class="as-hero">
        <div class="container as-hero-grid">
            <div class="as-hero-copy">
                <span class="as-pill">Admissions Cycle 2026–27 &bull; Session-Guided Portal</span>
                <h1>Your Academic Journey Deserves a Smarter Start.</h1>
                <p class="as-lead">
                    Welcome to <strong>AdmitSpark</strong> — a streamlined student application
                    portal designed to capture your personal profile, academic credentials, and supporting documents in
                    minutes without paper queues.
                </p>
                <div class="as-cta-row">
                    <?php if ($hasSubmitted): ?>
                        <a href="confirmation.php" class="as-btn as-btn-gold">View Submitted Receipt &rarr;</a>
                        <form action="reset-session.php" method="post" class="inline-form">
                            <input type="hidden" name="csrf_token" value="<?php echo e(get_csrf_token()); ?>">
                            <button type="submit" class="as-btn as-btn-ghost">Start Fresh Application</button>
                        </form>
                    <?php elseif ($hasStep1): ?>
                        <a href="academic-details.php" class="as-btn as-btn-gold">Resume Step 2 (Academic) &rarr;</a>
                        <a href="personal-details.php" class="as-btn as-btn-ghost">Review Step 1</a>
                    <?php else: ?>
                        <a href="personal-details.php" class="as-btn as-btn-gold">Start Application &rarr;</a>
                        <a href="#process-steps" class="as-btn as-btn-ghost">See How It Works</a>
                    <?php endif; ?>
                </div>
                <div class="as-trust-strip">
                    <div><strong>3 Guided Steps</strong><span>Under 5 minutes</span></div>
                    <div><strong>2 MB Max Upload</strong><span>PDF, JPG, JPEG, PNG</span></div>
                    <div><strong>Print-Ready</strong><span>Instant reference slip</span></div>
                </div>
            </div>

            <div class="as-hero-card">
                <div class="as-hero-card-head">
                    <span>Application Snapshot</span>
                    <span class="as-status-dot">Live Session</span>
                </div>
                <ul class="as-check-list">
                    <li>
                        <span class="as-check-num">01</span>
                        <div>
                            <strong>Personal Profile</strong>
                            <small>Verified email, 10-digit Indian mobile &amp; date of birth</small>
                        </div>
                    </li>
                    <li>
                        <span class="as-check-num">02</span>
                        <div>
                            <strong>Academic &amp; Document Upload</strong>
                            <small>Server-side MIME check &amp; non-executable upload vault</small>
                        </div>
                    </li>
                    <li>
                        <span class="as-check-num">03</span>
                        <div>
                            <strong>Confirmation &amp; Print</strong>
                            <small>Unique AS-2026 reference ID &amp; clean summary print</small>
                        </div>
                    </li>
                </ul>
                <div class="as-hero-card-foot">
                    Need assistance? Email <a href="mailto:admissions@admitspark.edu.in">admissions@admitspark.edu.in</a>
                </div>
            </div>
        </div>
    </section>

    <section class="as-section">
        <div class="container">
            <div class="as-section-head">
                <span class="as-eyebrow">Why Apply Online</span>
                <h2>Designed for Clarity, Validation &amp; Speed</h2>
            </div>

            <div class="as-bento">
                <article class="as-bento-card">
                    <div class="as-icon-badge">&#9889;</div>
                    <h3>Dual-Layer Validation</h3>
                    <p>Instant jQuery feedback pairs with strict PHP server-side checks so typos are caught early without losing entered form data.</p>
                </article>
                <article class="as-bento-card">
                    <div class="as-icon-badge">&#128274;</div>
                    <h3>Secured File Vault</h3>
                    <p>Optional marksheets (up to 2 MB) undergo true MIME inspection, random renaming, and execution-blocked directory storage.</p>
                </article>
                <article class="as-bento-card">
                    <div class="as-icon-badge">&#128424;</div>
                    <h3>Instant Printable Receipt</h3>
                    <p>Generate a unique PHP application reference number and print or save a clean admission summary directly from your browser.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="as-section as-section-alt" id="process-steps">
        <div class="container">
            <div class="as-section-head">
                <span class="as-eyebrow">How It Works</span>
                <h2>Three Simple Steps to Complete Registration</h2>
            </div>

            <div class="as-steps-grid">
                <article class="as-step-card">
                    <span class="as-step-tag">Step 01</span>
                    <h3>Personal Details</h3>
                    <p>Enter your full name, date of birth, valid email address, 10-digit Indian mobile number, gender, and nationality.</p>
                </article>
                <article class="as-step-card">
                    <span class="as-step-tag">Step 02</span>
                    <h3>Academic Information</h3>
                    <p>Select your desired program, provide qualification &amp; institution details, optionally attach a document, and accept the declaration.</p>
                </article>
                <article class="as-step-card">
                    <span class="as-step-tag">Step 03</span>
                    <h3>Success Confirmation</h3>
                    <p>Review every escaped entry, copy your generated reference number, and print or save your confirmation slip as PDF.</p>
                </article>
            </div>

            <div class="as-contact-banner">
                <div>
                    <span class="as-eyebrow">Admissions Support Desk</span>
                    <h3>Questions Before Submitting?</h3>
                    <p>Admissions Cell, Bengaluru &bull; Mon–Sat, 9:00 AM to 5:00 PM IST &bull; +91 80 4120 7788</p>
                </div>
                <a href="personal-details.php" class="as-btn as-btn-indigo">Begin Step 1 Now &rarr;</a>
            </div>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
