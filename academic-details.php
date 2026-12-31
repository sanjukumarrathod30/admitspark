<?php
require_once __DIR__ . '/includes/init.php';
require_step1();

$pageTitle   = 'Step 2: Academic Details — AdmitSpark';
$activePage  = 'academic';
$currentStep = 2;

$saved = $_SESSION['admitspark']['academic'] ?? [];

$values = [
    'course'          => $saved['course'] ?? '',
    'qualification'   => $saved['qualification'] ?? '',
    'institution'     => $saved['institution'] ?? '',
    'passing_year'    => $saved['passing_year'] ?? '',
    'address'         => $saved['address'] ?? '',
    'additional_info' => $saved['additional_info'] ?? '',
    'declaration'     => !empty($saved['declaration']),
];

$existingDoc = $saved['original_filename'] ?? '';
$errors      = [];
$currentYear = (int)date('Y');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors['general'] = 'Your session security token expired. Please submit again.';
    } else {
        $values['course']          = trim((string)($_POST['course'] ?? ''));
        $values['qualification']   = trim((string)($_POST['qualification'] ?? ''));
        $values['institution']     = trim((string)($_POST['institution'] ?? ''));
        $values['passing_year']    = trim((string)($_POST['passing_year'] ?? ''));
        $values['address']         = trim((string)($_POST['address'] ?? ''));
        $values['additional_info'] = trim((string)($_POST['additional_info'] ?? ''));
        $values['declaration']     = isset($_POST['declaration']) && $_POST['declaration'] === '1';

        if (!in_array($values['course'], ADMITSPARK_COURSES, true)) {
            $errors['course'] = 'Please select the course you are applying for.';
        }

        if (!in_array($values['qualification'], ADMITSPARK_QUALIFICATIONS, true)) {
            $errors['qualification'] = 'Please select your highest qualification.';
        }

        if ($values['institution'] === '' || mb_strlen($values['institution']) < 3) {
            $errors['institution'] = 'Please enter your school or college name.';
        }

        if (!preg_match('/^\d{4}$/', $values['passing_year'])) {
            $errors['passing_year'] = 'Enter a valid 4-digit passing year.';
        } else {
            $yr = (int)$values['passing_year'];
            if ($yr < 1980 || $yr > $currentYear + 1) {
                $errors['passing_year'] = 'Year of passing must be between 1980 and ' . ($currentYear + 1) . '.';
            }
        }

        if ($values['address'] === '' || mb_strlen($values['address']) < 10) {
            $errors['address'] = 'Please enter a complete residential address (at least 10 characters).';
        }

        if (!$values['declaration']) {
            $errors['declaration'] = 'You must confirm the declaration before submitting.';
        }

        $uploadedMeta = [
            'original_filename' => $saved['original_filename'] ?? '',
            'saved_filename'    => $saved['saved_filename'] ?? '',
            'mime_type'         => $saved['mime_type'] ?? '',
            'file_size'         => $saved['file_size'] ?? 0,
        ];

        $newFileProvided = false;
        $tmpUploadPath   = '';

        if (isset($_FILES['document']) && $_FILES['document']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['document'];

            if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
                $errors['document'] = 'Uploaded file exceeds the 2 MB maximum limit.';
            } elseif ($file['error'] !== UPLOAD_ERR_OK) {
                $errors['document'] = 'File upload failed (error code ' . (int)$file['error'] . ').';
            } elseif ($file['size'] <= 0 || $file['size'] > ADMITSPARK_UPLOAD_MAX_BYTES) {
                $errors['document'] = 'File size must be between 1 byte and 2 MB.';
            } else {
                $origName = basename((string)$file['name']);
                $ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
                $allowedExtMime = [
                    'pdf'  => ['application/pdf'],
                    'jpg'  => ['image/jpeg'],
                    'jpeg' => ['image/jpeg'],
                    'png'  => ['image/png'],
                ];

                if (!array_key_exists($ext, $allowedExtMime)) {
                    $errors['document'] = 'Invalid file format. Only PDF, JPG, JPEG, and PNG files are allowed.';
                } else {
                    $finfo        = new finfo(FILEINFO_MIME_TYPE);
                    $detectedMime = (string)$finfo->file($file['tmp_name']);
                    if (!in_array($detectedMime, $allowedExtMime[$ext], true)) {
                        $errors['document'] = 'File content does not match allowed PDF/Image MIME type (' . $detectedMime . ').';
                    } else {
                        $newFileProvided = true;
                        $tmpUploadPath   = $file['tmp_name'];
                        $uploadedMeta = [
                            'original_filename' => $origName,
                            'saved_filename'    => 'doc_' . date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . $ext,
                            'mime_type'         => $detectedMime,
                            'file_size'         => (int)$file['size'],
                        ];
                    }
                }
            }
        }

        if (empty($errors)) {
            if ($newFileProvided) {
                if (!is_dir(ADMITSPARK_UPLOAD_DIR)) {
                    mkdir(ADMITSPARK_UPLOAD_DIR, 0755, true);
                }

                $destPath = ADMITSPARK_UPLOAD_DIR . '/' . $uploadedMeta['saved_filename'];
                if (!move_uploaded_file($tmpUploadPath, $destPath)) {
                    $errors['document'] = 'Unable to save the uploaded file to the uploads directory.';
                } else {
                    @chmod($destPath, 0644);
                    if (!empty($saved['saved_filename']) && $saved['saved_filename'] !== $uploadedMeta['saved_filename']) {
                        $oldPath = ADMITSPARK_UPLOAD_DIR . '/' . basename($saved['saved_filename']);
                        if (is_file($oldPath)) {
                            @unlink($oldPath);
                        }
                    }
                }
            }
        }

        if (empty($errors)) {
            $_SESSION['admitspark']['academic'] = array_merge($values, $uploadedMeta);

            if (empty($_SESSION['admitspark']['submitted']) || empty($_SESSION['admitspark']['reference_number'])) {
                $_SESSION['admitspark']['reference_number'] = generate_reference_number();
            }
            $_SESSION['admitspark']['submitted']    = true;
            $_SESSION['admitspark']['submitted_at'] = date('d M Y, h:i A');

            header('Location: confirmation.php');
            exit;
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<main class="as-main as-studio-wrap">
    <div class="container as-studio-grid">
        <?php require_once __DIR__ . '/includes/sidebar.php'; ?>

        <section class="as-card" aria-labelledby="academicHeading">
            <div class="as-card-head">
                <span class="as-step-chip">Step 2 of 3</span>
                <h1 id="academicHeading">Academic Information</h1>
                <p>Select your desired program, qualification details, and attach an optional supporting document.</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="as-alert as-alert-error" role="alert">
                    <div>
                        <strong>Please resolve the validation errors highlighted below.</strong>
                        <?php if (!empty($errors['general'])): ?>
                            <p><?php echo e($errors['general']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <form action="academic-details.php" method="post" enctype="multipart/form-data" id="academicForm" class="as-form" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo e(get_csrf_token()); ?>">

                <div class="as-form-grid">
                    <div class="as-field as-col-2 <?php echo isset($errors['course']) ? 'has-error' : ''; ?>">
                        <label for="course">Course Applying For <span class="req">*</span></label>
                        <select id="course" name="course" required>
                            <option value="">-- Select Program --</option>
                            <?php foreach (ADMITSPARK_COURSES as $c): ?>
                                <option value="<?php echo e($c); ?>" <?php echo $values['course'] === $c ? 'selected' : ''; ?>>
                                    <?php echo e($c); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="as-error-msg"><?php echo isset($errors['course']) ? e($errors['course']) : ''; ?></small>
                    </div>

                    <div class="as-field <?php echo isset($errors['qualification']) ? 'has-error' : ''; ?>">
                        <label for="qualification">Highest Qualification <span class="req">*</span></label>
                        <select id="qualification" name="qualification" required>
                            <option value="">-- Select Qualification --</option>
                            <?php foreach (ADMITSPARK_QUALIFICATIONS as $q): ?>
                                <option value="<?php echo e($q); ?>" <?php echo $values['qualification'] === $q ? 'selected' : ''; ?>>
                                    <?php echo e($q); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="as-error-msg"><?php echo isset($errors['qualification']) ? e($errors['qualification']) : ''; ?></small>
                    </div>

                    <div class="as-field <?php echo isset($errors['passing_year']) ? 'has-error' : ''; ?>">
                        <label for="passing_year">Year of Passing <span class="req">*</span></label>
                        <input
                            type="number"
                            id="passing_year"
                            name="passing_year"
                            value="<?php echo e($values['passing_year']); ?>"
                            placeholder="<?php echo e((string)$currentYear); ?>"
                            min="1980"
                            max="<?php echo e((string)($currentYear + 1)); ?>"
                            required
                        >
                        <small class="as-error-msg"><?php echo isset($errors['passing_year']) ? e($errors['passing_year']) : ''; ?></small>
                    </div>

                    <div class="as-field as-col-2 <?php echo isset($errors['institution']) ? 'has-error' : ''; ?>">
                        <label for="institution">School / College Name <span class="req">*</span></label>
                        <input
                            type="text"
                            id="institution"
                            name="institution"
                            value="<?php echo e($values['institution']); ?>"
                            placeholder="e.g., Sir M. Visvesvaraya Institute of Technology"
                            maxlength="160"
                            required
                        >
                        <small class="as-error-msg"><?php echo isset($errors['institution']) ? e($errors['institution']) : ''; ?></small>
                    </div>

                    <div class="as-field as-col-2 <?php echo isset($errors['address']) ? 'has-error' : ''; ?>">
                        <label for="address">Residential Address <span class="req">*</span></label>
                        <textarea
                            id="address"
                            name="address"
                            rows="3"
                            placeholder="House/Flat No., Street, City, State, PIN Code"
                            maxlength="350"
                            required
                        ><?php echo e($values['address']); ?></textarea>
                        <small class="as-error-msg"><?php echo isset($errors['address']) ? e($errors['address']) : ''; ?></small>
                    </div>

                    <div class="as-field as-col-2">
                        <label for="additional_info">Additional Information <span class="opt">(Optional)</span></label>
                        <textarea
                            id="additional_info"
                            name="additional_info"
                            rows="2"
                            placeholder="Scholarship category, hostel preference, or extracurricular notes..."
                            maxlength="300"
                        ><?php echo e($values['additional_info']); ?></textarea>
                    </div>

                    <div class="as-field as-col-2 <?php echo isset($errors['document']) ? 'has-error' : ''; ?>">
                        <label for="document">Supporting Document Upload <span class="opt">(Optional &bull; PDF, JPG, JPEG, PNG &bull; Max 2 MB)</span></label>
                        <label class="as-dropzone" for="document" id="dropzoneBox">
                            <input
                                type="file"
                                id="document"
                                name="document"
                                accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                            >
                            <span class="as-drop-icon">&#128196;</span>
                            <span class="as-drop-title" id="fileLabel">
                                <?php if ($existingDoc !== ''): ?>
                                    Uploaded previously: <?php echo e($existingDoc); ?> (choose new file to replace)
                                <?php else: ?>
                                    Click to browse or select Marks Card / ID proof
                                <?php endif; ?>
                            </span>
                            <small>Allowed: PDF, JPG, JPEG, PNG up to 2 MB</small>
                        </label>
                        <small class="as-error-msg"><?php echo isset($errors['document']) ? e($errors['document']) : ''; ?></small>
                    </div>

                    <div class="as-field as-col-2 <?php echo isset($errors['declaration']) ? 'has-error' : ''; ?>">
                        <label class="as-checkbox">
                            <input type="checkbox" id="declaration" name="declaration" value="1" <?php echo $values['declaration'] ? 'checked' : ''; ?> required>
                            <span>I hereby declare that all information submitted in this application is accurate and true to the best of my knowledge. <span class="req">*</span></span>
                        </label>
                        <small class="as-error-msg"><?php echo isset($errors['declaration']) ? e($errors['declaration']) : ''; ?></small>
                    </div>
                </div>

                <div class="as-form-actions">
                    <a href="personal-details.php" class="as-btn as-btn-muted">&larr; Back to Personal</a>
                    <button type="submit" class="as-btn as-btn-gold">Submit Application &rarr;</button>
                </div>
            </form>
        </section>
    </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
