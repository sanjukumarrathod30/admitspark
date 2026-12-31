<?php
/**
 * AdmitSpark - Core Session, Security & Helper Bootstrap
 * VTU BCSL504 Web Technology Lab (Sanjukumar Rathod - 1MV24CS175)
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

if (!isset($_SESSION['admitspark']) || !is_array($_SESSION['admitspark'])) {
    $_SESSION['admitspark'] = [
        'step1_completed'  => false,
        'submitted'        => false,
        'reference_number' => '',
        'submitted_at'     => '',
        'personal'         => [],
        'academic'         => [],
    ];
}

const ADMITSPARK_GENDERS = [
    'Male',
    'Female',
    'Non-Binary',
    'Prefer not to say',
];

const ADMITSPARK_COURSES = [
    'B.E. Computer Science & Engineering',
    'B.E. Artificial Intelligence & Machine Learning',
    'B.E. Information Science & Engineering',
    'B.E. Electronics & Communication Engineering',
    'B.E. Mechanical Engineering',
    'Bachelor of Computer Applications (BCA)',
    'Master of Computer Applications (MCA)',
    'M.Tech Computer Science & Engineering',
];

const ADMITSPARK_QUALIFICATIONS = [
    '10+2 / PUC (Science)',
    '10+2 / Equivalent (Commerce / Arts)',
    'Diploma in Engineering',
    'Bachelor\'s Degree (B.E. / B.Tech / B.Sc / BCA)',
    '10th / SSLC',
];

const ADMITSPARK_UPLOAD_MAX_BYTES = 2097152; // 2 MB
const ADMITSPARK_UPLOAD_DIR = __DIR__ . '/../uploads';

function e(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function get_csrf_token(): string
{
    if (empty($_SESSION['admitspark_csrf'])) {
        $_SESSION['admitspark_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['admitspark_csrf'];
}

function verify_csrf_token(?string $token): bool
{
    if (empty($token) || empty($_SESSION['admitspark_csrf'])) {
        return false;
    }
    return hash_equals($_SESSION['admitspark_csrf'], $token);
}

function set_flash(string $type, string $message): void
{
    $_SESSION['admitspark_flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

function consume_flash(): ?array
{
    if (!empty($_SESSION['admitspark_flash'])) {
        $flash = $_SESSION['admitspark_flash'];
        unset($_SESSION['admitspark_flash']);
        return $flash;
    }
    return null;
}

function require_step1(): void
{
    if (empty($_SESSION['admitspark']['step1_completed'])) {
        set_flash('warning', 'Complete Step 1 (Personal Information) before accessing Academic Information.');
        header('Location: personal-details.php');
        exit;
    }
}

function require_submitted(): void
{
    if (empty($_SESSION['admitspark']['submitted'])) {
        if (empty($_SESSION['admitspark']['step1_completed'])) {
            set_flash('warning', 'Start your registration at Step 1 (Personal Information).');
            header('Location: personal-details.php');
        } else {
            set_flash('warning', 'Complete and submit Step 2 (Academic Information) to view your confirmation.');
            header('Location: academic-details.php');
        }
        exit;
    }
}

function generate_reference_number(): string
{
    return 'AS-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3))) . '-' . random_int(100, 999);
}

function format_bytes(int $bytes): string
{
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    }
    return number_format(max(1, $bytes / 1024), 1) . ' KB';
}

function reset_admitspark_session(): void
{
    $oldFile = $_SESSION['admitspark']['academic']['saved_filename'] ?? '';
    if ($oldFile !== '') {
        $path = ADMITSPARK_UPLOAD_DIR . '/' . basename($oldFile);
        if (is_file($path)) {
            @unlink($path);
        }
    }

    $_SESSION['admitspark'] = [
        'step1_completed'  => false,
        'submitted'        => false,
        'reference_number' => '',
        'submitted_at'     => '',
        'personal'         => [],
        'academic'         => [],
    ];
    unset($_SESSION['admitspark_csrf']);
}
