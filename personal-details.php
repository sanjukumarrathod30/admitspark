<?php
require_once __DIR__ . '/includes/init.php';

$pageTitle   = 'Step 1: Personal Details — AdmitSpark';
$activePage  = 'personal';
$currentStep = 1;

$saved = $_SESSION['admitspark']['personal'] ?? [];

$values = [
    'full_name'   => $saved['full_name'] ?? '',
    'dob'         => $saved['dob'] ?? '',
    'email'       => $saved['email'] ?? '',
    'mobile'      => $saved['mobile'] ?? '',
    'gender'      => $saved['gender'] ?? '',
    'nationality' => $saved['nationality'] ?? 'Indian',
];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors['general'] = 'Your session security token expired. Please submit the form again.';
    } else {
        $values['full_name']   = trim((string)($_POST['full_name'] ?? ''));
        $values['dob']         = trim((string)($_POST['dob'] ?? ''));
        $values['email']       = trim((string)($_POST['email'] ?? ''));
        $values['mobile']      = trim((string)($_POST['mobile'] ?? ''));
        $values['gender']      = trim((string)($_POST['gender'] ?? ''));
        $values['nationality'] = trim((string)($_POST['nationality'] ?? ''));

        if ($values['full_name'] === '' || mb_strlen($values['full_name']) < 2) {
            $errors['full_name'] = 'Please enter your full name (at least 2 characters).';
        } elseif (!preg_match('/^[\p{L}\s.\'-]+$/u', $values['full_name'])) {
            $errors['full_name'] = 'Full name can contain letters, spaces, periods, hyphens, and apostrophes only.';
        }

        if ($values['dob'] === '') {
            $errors['dob'] = 'Please select your date of birth.';
        } else {
            $dobObj = DateTimeImmutable::createFromFormat('Y-m-d', $values['dob']);
            $dobErr = DateTimeImmutable::getLastErrors();
            $hasParseErr = is_array($dobErr) && ($dobErr['warning_count'] > 0 || $dobErr['error_count'] > 0);
            if (!$dobObj || $hasParseErr || $dobObj->format('Y-m-d') !== $values['dob']) {
                $errors['dob'] = 'Please provide a valid date in YYYY-MM-DD format.';
            } else {
                $today = new DateTimeImmutable('today');
                if ($dobObj >= $today) {
                    $errors['dob'] = 'Date of birth must be earlier than today.';
                } else {
                    $age = $dobObj->diff($today)->y;
                    if ($age < 14 || $age > 100) {
                        $errors['dob'] = 'Applicant age must be between 14 and 100 years.';
                    }
                }
            }
        }

        if ($values['email'] === '' || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address (e.g., name@example.com).';
        }

        if (!preg_match('/^\d{10}$/', $values['mobile'])) {
            $errors['mobile'] = 'Enter a valid 10-digit Indian mobile number (digits only).';
        }

        if (!in_array($values['gender'], ADMITSPARK_GENDERS, true)) {
            $errors['gender'] = 'Please select your gender.';
        }

        if ($values['nationality'] === '' || mb_strlen($values['nationality']) < 2) {
            $errors['nationality'] = 'Please enter your nationality.';
        } elseif (!preg_match('/^[\p{L}\s-]+$/u', $values['nationality'])) {
            $errors['nationality'] = 'Nationality may only contain letters, spaces, and hyphens.';
        }

        if (empty($errors)) {
            $_SESSION['admitspark']['personal']        = $values;
            $_SESSION['admitspark']['step1_completed'] = true;

            header('Location: academic-details.php');
            exit;
        }
    }
}

$maxDob = date('Y-m-d', strtotime('-14 years'));
$minDob = date('Y-m-d', strtotime('-100 years'));

require_once __DIR__ . '/includes/header.php';
?>
<main class="as-main as-studio-wrap">
    <div class="container as-studio-grid">
        <?php require_once __DIR__ . '/includes/sidebar.php'; ?>

        <section class="as-card" aria-labelledby="personalHeading">
            <div class="as-card-head">
                <span class="as-step-chip">Step 1 of 3</span>
                <h1 id="personalHeading">Personal Information</h1>
                <p>Fields marked with <span class="req">*</span> are mandatory before advancing to Academic Details.</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="as-alert as-alert-error" role="alert">
                    <div>
                        <strong>Please correct the following errors:</strong>
                        <?php if (!empty($errors['general'])): ?>
                            <p><?php echo e($errors['general']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <form action="personal-details.php" method="post" id="personalForm" class="as-form" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo e(get_csrf_token()); ?>">

                <div class="as-form-grid">
                    <div class="as-field as-col-2 <?php echo isset($errors['full_name']) ? 'has-error' : ''; ?>">
                        <label for="full_name">Full Name <span class="req">*</span></label>
                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            value="<?php echo e($values['full_name']); ?>"
                            placeholder="e.g., Sanjukumar Rathod"
                            maxlength="100"
                            required
                        >
                        <small class="as-error-msg"><?php echo isset($errors['full_name']) ? e($errors['full_name']) : ''; ?></small>
                    </div>

                    <div class="as-field <?php echo isset($errors['dob']) ? 'has-error' : ''; ?>">
                        <label for="dob">Date of Birth <span class="req">*</span></label>
                        <input
                            type="date"
                            id="dob"
                            name="dob"
                            value="<?php echo e($values['dob']); ?>"
                            min="<?php echo e($minDob); ?>"
                            max="<?php echo e($maxDob); ?>"
                            required
                        >
                        <small class="as-error-msg"><?php echo isset($errors['dob']) ? e($errors['dob']) : ''; ?></small>
                    </div>

                    <div class="as-field <?php echo isset($errors['gender']) ? 'has-error' : ''; ?>">
                        <label for="gender">Gender <span class="req">*</span></label>
                        <select id="gender" name="gender" required>
                            <option value="">-- Select Gender --</option>
                            <?php foreach (ADMITSPARK_GENDERS as $g): ?>
                                <option value="<?php echo e($g); ?>" <?php echo $values['gender'] === $g ? 'selected' : ''; ?>>
                                    <?php echo e($g); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="as-error-msg"><?php echo isset($errors['gender']) ? e($errors['gender']) : ''; ?></small>
                    </div>

                    <div class="as-field <?php echo isset($errors['email']) ? 'has-error' : ''; ?>">
                        <label for="email">Email Address <span class="req">*</span></label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?php echo e($values['email']); ?>"
                            placeholder="sanjukumar55@gmail.com"
                            maxlength="120"
                            required
                        >
                        <small class="as-error-msg"><?php echo isset($errors['email']) ? e($errors['email']) : ''; ?></small>
                    </div>

                    <div class="as-field <?php echo isset($errors['mobile']) ? 'has-error' : ''; ?>">
                        <label for="mobile">Mobile Number (10 digits) <span class="req">*</span></label>
                        <div class="as-input-prefix">
                            <span>+91</span>
                            <input
                                type="tel"
                                id="mobile"
                                name="mobile"
                                value="<?php echo e($values['mobile']); ?>"
                                placeholder="9945655696"
                                inputmode="numeric"
                                maxlength="10"
                                required
                            >
                        </div>
                        <small class="as-error-msg"><?php echo isset($errors['mobile']) ? e($errors['mobile']) : ''; ?></small>
                    </div>

                    <div class="as-field as-col-2 <?php echo isset($errors['nationality']) ? 'has-error' : ''; ?>">
                        <label for="nationality">Nationality <span class="req">*</span></label>
                        <input
                            type="text"
                            id="nationality"
                            name="nationality"
                            value="<?php echo e($values['nationality']); ?>"
                            placeholder="Indian"
                            maxlength="60"
                            required
                        >
                        <small class="as-error-msg"><?php echo isset($errors['nationality']) ? e($errors['nationality']) : ''; ?></small>
                    </div>
                </div>

                <div class="as-form-actions">
                    <a href="index.php" class="as-btn as-btn-muted">&larr; Back to Overview</a>
                    <button type="submit" class="as-btn as-btn-indigo">Save &amp; Continue to Academic &rarr;</button>
                </div>
            </form>
        </section>
    </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
