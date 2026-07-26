<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../login.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Invalid request.');
}

$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

$_SESSION['login_email'] = $email;

$stmt = $pdo->prepare(
    'SELECT id, full_name, email, password, college, semester, role, status
     FROM users
     WHERE email = :email
     LIMIT 1'
);

$stmt->execute(['email' => $email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    flash('error', 'The email or password is incorrect.');
    redirect('../login.php');
}

session_regenerate_id(true);

$_SESSION['user_id'] = (int) $user['id'];
$_SESSION['full_name'] = $user['full_name'];
$_SESSION['email'] = $user['email'];
$_SESSION['college'] = $user['college'];
$_SESSION['semester'] = (int) $user['semester'];
$_SESSION['role'] = $user['role'];
$_SESSION['status'] = $user['status'];

unset($_SESSION['login_email']);

if ($user['role'] === 'admin') {
    redirect('../admin/dashboard.php');
}

if ($user['status'] === 'approved') {
    redirect('../student/dashboard.php');
}

redirect('../approval-status.php');
