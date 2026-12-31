<?php
/**
 * AdmitSpark - Vertical Studio Sidebar Step Rail for Form Steps
 */
if (!isset($currentStep)) {
    $currentStep = 1;
}
$hasStep1      = !empty($_SESSION['admitspark']['step1_completed']);
$hasSubmitted  = !empty($_SESSION['admitspark']['submitted']);
$applicantName = $_SESSION['admitspark']['personal']['full_name'] ?? '';
?>
<aside class="as-rail no-print" aria-label="Application Progress">
    <div class="as-rail-head">
        <span class="as-rail-badge">2026–27 Cycle</span>
        <h2>Admission Progress</h2>
        <p>Follow the 3 guided steps below. Your entries are stored safely in your PHP session.</p>
    </div>

    <ol class="as-rail-steps">
        <li class="as-rail-step <?php echo $currentStep === 1 ? 'is-current' : ($hasStep1 ? 'is-done' : ''); ?>">
            <span class="as-rail-num"><?php echo ($hasStep1 && $currentStep > 1) ? '&#10003;' : '01'; ?></span>
            <div>
                <strong>Personal Profile</strong>
                <small>Identity, email, 10-digit mobile &amp; nationality</small>
            </div>
        </li>
        <li class="as-rail-step <?php echo $currentStep === 2 ? 'is-current' : ($hasSubmitted ? 'is-done' : ''); ?>">
            <span class="as-rail-num"><?php echo ($hasSubmitted && $currentStep > 2) ? '&#10003;' : '02'; ?></span>
            <div>
                <strong>Academic &amp; Documents</strong>
                <small>Program choice, qualification &amp; optional upload</small>
            </div>
        </li>
        <li class="as-rail-step <?php echo $currentStep === 3 ? 'is-current is-done' : ''; ?>">
            <span class="as-rail-num"><?php echo $currentStep === 3 ? '&#10003;' : '03'; ?></span>
            <div>
                <strong>Application Receipt</strong>
                <small>Reference ID &amp; printable admission summary</small>
            </div>
        </li>
    </ol>

    <?php if ($applicantName !== ''): ?>
        <div class="as-rail-applicant">
            <span>Active Applicant</span>
            <strong><?php echo e($applicantName); ?></strong>
        </div>
    <?php endif; ?>

    <div class="as-rail-note">
        <strong>Session Storage</strong>
        <p>Per VTU BCSL504 guidelines, no permanent database is attached; data stays active during this browser session only.</p>
    </div>
</aside>
