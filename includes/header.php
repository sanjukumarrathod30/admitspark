<?php
/**
 * AdmitSpark - Shared HTML Header & Top Navigation
 */
if (!isset($pageTitle)) {
    $pageTitle = 'AdmitSpark — Online Student Application Portal';
}
if (!isset($activePage)) {
    $activePage = 'home';
}
$hasStep1     = !empty($_SESSION['admitspark']['step1_completed']);
$hasSubmitted = !empty($_SESSION['admitspark']['submitted']);
$flash        = consume_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <meta name="description" content="AdmitSpark — Seamless Admissions, Smarter Starts. VTU BCSL504 Online Student Application Portal.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="as-body">
    <header class="as-header no-print">
        <div class="container as-nav-wrap">
            <a href="index.php" class="as-brand">
                <img src="assets/images/brand-mark.svg" alt="AdmitSpark Logo" width="38" height="38">
                <div>
                    <span class="as-brand-name">AdmitSpark</span>
                    <span class="as-brand-tag">Admissions Portal</span>
                </div>
            </a>

            <button type="button" class="as-burger" id="asBurger" aria-label="Toggle Menu" aria-expanded="false" aria-controls="asNav">
                <span></span><span></span><span></span>
            </button>

            <nav class="as-nav" id="asNav" aria-label="Primary Navigation">
                <a href="index.php" class="as-nav-link <?php echo $activePage === 'home' ? 'is-active' : ''; ?>">Overview</a>
                <a href="personal-details.php" class="as-nav-link <?php echo $activePage === 'personal' ? 'is-active' : ''; ?>">Personal</a>
                <?php if ($hasStep1): ?>
                    <a href="academic-details.php" class="as-nav-link <?php echo $activePage === 'academic' ? 'is-active' : ''; ?>">Academic</a>
                <?php else: ?>
                    <span class="as-nav-link is-locked" title="Complete Step 1 first">Academic</span>
                <?php endif; ?>
                <?php if ($hasSubmitted): ?>
                    <a href="confirmation.php" class="as-nav-link <?php echo $activePage === 'confirmation' ? 'is-active' : ''; ?>">Receipt</a>
                <?php endif; ?>
                <?php if ($hasStep1 || $hasSubmitted): ?>
                    <a href="reset-session.php" class="as-nav-reset" id="navResetLink">Clear Session</a>
                <?php else: ?>
                    <a href="personal-details.php" class="as-nav-cta">Start Application</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <?php if ($flash): ?>
        <div class="container as-flash-wrap no-print">
            <div class="as-alert as-alert-<?php echo e($flash['type']); ?>" role="status">
                <span><?php echo e($flash['message']); ?></span>
                <button type="button" class="as-alert-close" aria-label="Dismiss">&times;</button>
            </div>
        </div>
    <?php endif; ?>
