<?php
require_once __DIR__ . '/includes/init.php';
require_submitted();

$pageTitle   = 'Step 3: Application Confirmation — AdmitSpark';
$activePage  = 'confirmation';
$currentStep = 3;

$personal = $_SESSION['admitspark']['personal'] ?? [];
$academic = $_SESSION['admitspark']['academic'] ?? [];
$refNo    = $_SESSION['admitspark']['reference_number'] ?? '';
$subTime  = $_SESSION['admitspark']['submitted_at'] ?? '';

require_once __DIR__ . '/includes/header.php';
?>
<main class="as-main as-studio-wrap">
    <div class="container as-studio-grid">
        <?php require_once __DIR__ . '/includes/sidebar.php'; ?>

        <section class="as-card as-receipt-card" aria-labelledby="confirmHeading">
            <div class="as-success-banner">
                <div class="as-check-burst" aria-hidden="true">&#10003;</div>
                <div>
                    <span class="as-step-chip">Application Submitted Successfully</span>
                    <h1 id="confirmHeading">Thank you, <?php echo e($personal['full_name'] ?? 'Applicant'); ?>!</h1>
                    <p>Your online student registration has been recorded in this PHP session.</p>
                </div>
            </div>

            <div class="as-ref-strip">
                <div>
                    <span>Application Reference Number</span>
                    <strong><?php echo e($refNo); ?></strong>
                </div>
                <div>
                    <span>Submitted On</span>
                    <strong><?php echo e($subTime); ?></strong>
                </div>
            </div>

            <div class="as-summary-grid">
                <div class="as-summary-box">
                    <h2>Personal Information</h2>
                    <dl class="as-dl">
                        <div><dt>Full Name</dt><dd><?php echo e($personal['full_name'] ?? ''); ?></dd></div>
                        <div><dt>Date of Birth</dt><dd><?php echo e($personal['dob'] ?? ''); ?></dd></div>
                        <div><dt>Email Address</dt><dd><?php echo e($personal['email'] ?? ''); ?></dd></div>
                        <div><dt>Mobile Number</dt><dd>+91 <?php echo e($personal['mobile'] ?? ''); ?></dd></div>
                        <div><dt>Gender</dt><dd><?php echo e($personal['gender'] ?? ''); ?></dd></div>
                        <div><dt>Nationality</dt><dd><?php echo e($personal['nationality'] ?? ''); ?></dd></div>
                    </dl>
                </div>

                <div class="as-summary-box">
                    <h2>Academic Information</h2>
                    <dl class="as-dl">
                        <div><dt>Course Applying For</dt><dd><?php echo e($academic['course'] ?? ''); ?></dd></div>
                        <div><dt>Highest Qualification</dt><dd><?php echo e($academic['qualification'] ?? ''); ?></dd></div>
                        <div><dt>School / College</dt><dd><?php echo e($academic['institution'] ?? ''); ?></dd></div>
                        <div><dt>Year of Passing</dt><dd><?php echo e($academic['passing_year'] ?? ''); ?></dd></div>
                        <div><dt>Residential Address</dt><dd><?php echo nl2br(e($academic['address'] ?? '')); ?></dd></div>
                        <?php if (!empty($academic['additional_info'])): ?>
                            <div><dt>Additional Info</dt><dd><?php echo nl2br(e($academic['additional_info'])); ?></dd></div>
                        <?php endif; ?>
                        <div>
                            <dt>Supporting Document</dt>
                            <dd>
                                <?php if (!empty($academic['original_filename'])): ?>
                                    <?php echo e($academic['original_filename']); ?>
                                    (<?php echo e(format_bytes((int)($academic['file_size'] ?? 0))); ?>)
                                    &mdash; <span class="as-file-id">Stored safely as <?php echo e($academic['saved_filename'] ?? ''); ?></span>
                                <?php else: ?>
                                    No document uploaded (Optional)
                                <?php endif; ?>
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="as-session-notice">
                <strong>Session-Only Storage Notice:</strong> As required by the VTU BCSL504 lab assignment, this portal uses PHP <code>$_SESSION</code> rather than a permanent SQL database. Please print or save a PDF copy of this confirmation before ending your session.
            </div>

            <div class="as-form-actions no-print">
                <a href="academic-details.php" class="as-btn as-btn-muted">&larr; Edit Academic Details</a>
                <div class="as-btn-group">
                    <button type="button" id="printReceiptBtn" class="as-btn as-btn-indigo">&#128424; Print Application</button>
                    <form action="reset-session.php" method="post" class="inline-form">
                        <input type="hidden" name="csrf_token" value="<?php echo e(get_csrf_token()); ?>">
                        <button type="submit" class="as-btn as-btn-gold">Start New Application</button>
                    </form>
                </div>
            </div>
        </section>
    </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
