<?php
require_once __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Invalid security token. Please try clearing the session again.');
        header('Location: index.php');
        exit;
    }

    reset_admitspark_session();
    set_flash('success', 'Your application session has been cleared. You may start a new registration.');
    header('Location: index.php');
    exit;
}

$pageTitle  = 'Clear Session — AdmitSpark';
$activePage = 'home';
require_once __DIR__ . '/includes/header.php';
?>
<main class="as-main">
    <div class="container as-reset-wrap">
        <section class="as-card as-reset-card">
            <span class="as-step-chip">Session Management</span>
            <h1>Clear Application Session?</h1>
            <p>Clearing your session removes your entered personal details, academic records, and any uploaded temporary document from server memory.</p>
            <form action="reset-session.php" method="post" class="as-form-actions">
                <input type="hidden" name="csrf_token" value="<?php echo e(get_csrf_token()); ?>">
                <a href="index.php" class="as-btn as-btn-muted">Cancel &amp; Keep Data</a>
                <button type="submit" class="as-btn as-btn-gold">Yes, Clear Application Session</button>
            </form>
        </section>
    </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
