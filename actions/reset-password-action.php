<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../forgot-password.php');
}


if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Invalid request.');
}


$token = trim($_POST['token'] ?? '');

$password = $_POST['password'] ?? '';

$confirmPassword =
    $_POST['confirm_password'] ?? '';


if ($token === '') {
    flash('error', 'Invalid password reset request.');
    redirect('../forgot-password.php');
}


if (strlen($password) < 8) {

    flash(
        'error',
        'Password must contain at least 8 characters.'
    );

    redirect(
        '../reset-password.php?token='
        . urlencode($token)
    );
}


if ($password !== $confirmPassword) {

    flash(
        'error',
        'Passwords do not match.'
    );

    redirect(
        '../reset-password.php?token='
        . urlencode($token)
    );
}


/*
|--------------------------------------------------------------------------
| Hash submitted reset token
|--------------------------------------------------------------------------
*/

$tokenHash = hash('sha256', $token);


/*
|--------------------------------------------------------------------------
| Find valid reset request
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare(
    'SELECT id
     FROM users
     WHERE reset_token = :token
     AND reset_expires_at > NOW()
     LIMIT 1'
);

$stmt->execute([
    'token' => $tokenHash
]);

$user = $stmt->fetch();


if (!$user) {

    flash(
        'error',
        'This password reset link is invalid or has expired.'
    );

    redirect('../forgot-password.php');
}


/*
|--------------------------------------------------------------------------
| Update password
|--------------------------------------------------------------------------
*/

$newPasswordHash =
    password_hash(
        $password,
        PASSWORD_DEFAULT
    );


$update = $pdo->prepare(
    'UPDATE users
     SET password = :password,
         reset_token = NULL,
         reset_expires_at = NULL
     WHERE id = :id'
);


$update->execute([
    'password' => $newPasswordHash,
    'id' => $user['id']
]);


flash(
    'success',
    'Password changed successfully. You can now login with your new password.'
);

redirect('../login.php');