<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../register.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Invalid request.');
}

$fullName = trim($_POST['full_name'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$college = trim($_POST['college'] ?? '');
$semester = filter_var($_POST['semester'] ?? null, FILTER_VALIDATE_INT);
$studentId = trim($_POST['student_id'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';
$terms = ($_POST['terms'] ?? '') === '1';

$_SESSION['old'] = [
    'full_name' => $fullName,
    'email' => $email,
    'college' => $college,
    'semester' => $semester ?: '',
    'student_id' => $studentId
];

$errors = [];

if (mb_strlen($fullName) < 3) $errors[] = 'Enter your full name.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
if ($college === '') $errors[] = 'Enter your college name.';
if (!$semester || $semester < 1 || $semester > 8) $errors[] = 'Select a valid semester.';
if (strlen($password) < 8) $errors[] = 'Password must contain at least 8 characters.';
if ($password !== $confirmPassword) $errors[] = 'Passwords do not match.';
if (!$terms) $errors[] = 'You must accept the responsible-use agreement.';

if ($errors !== []) {
    $_SESSION['errors'] = $errors;
    redirect('../register.php');
}

$check = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
$check->execute(['email' => $email]);

if ($check->fetch()) {
    $_SESSION['errors'] = ['An account already exists with this email.'];
    redirect('../register.php');
}

$stmt = $pdo->prepare(
    'INSERT INTO users
    (full_name, email, password, college, semester, student_id, role, status)
    VALUES
    (:full_name, :email, :password, :college, :semester, :student_id, :role, :status)'
);

$stmt->execute([
    'full_name' => $fullName,
    'email' => $email,
    'password' => password_hash($password, PASSWORD_DEFAULT),
    'college' => $college,
    'semester' => $semester,
    'student_id' => $studentId !== '' ? $studentId : null,
    'role' => 'student',
    'status' => 'pending'
]);

unset($_SESSION['old'], $_SESSION['errors']);

$_SESSION['registration_email'] = $email;
$_SESSION['status'] = 'pending';

redirect('../approval-status.php');
