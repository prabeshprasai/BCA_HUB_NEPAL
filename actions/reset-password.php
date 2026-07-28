<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/helpers.php';
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$token = $_POST['token'] ?? '';
$password = $_POST['password'] ?? '';
if (!$email || strlen($password) < 8)
    redirect('../login.php');
$stmt = $pdo->prepare("UPDATE users SET password=:p,reset_token=NULL,reset_expires_at=NULL WHERE email=:e AND reset_token=:t AND reset_expires_at>NOW()");
$stmt->execute(['p' => password_hash($password, PASSWORD_DEFAULT), 'e' => $email, 't' => hash('sha256', $token)]);
flash($stmt->rowCount() ? 'success' : 'error', $stmt->rowCount() ? 'Password updated.' : 'Invalid or expired reset link.');
redirect('../login.php');