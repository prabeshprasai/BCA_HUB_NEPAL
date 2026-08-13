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

$email = strtolower(trim($_POST['email'] ?? ''));

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash('error', 'Please enter a valid email address.');
    redirect('../forgot-password.php');
}


/*
|--------------------------------------------------------------------------
| Find student
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare(
    'SELECT id, full_name, email
     FROM users
     WHERE email = :email
     LIMIT 1'
);

$stmt->execute([
    'email' => $email
]);

$user = $stmt->fetch();


/*
|--------------------------------------------------------------------------
| Don't reveal if email exists
|--------------------------------------------------------------------------
*/

if (!$user) {

    flash(
        'success',
        'If an account exists with this email, a password reset link has been sent.'
    );

    redirect('../forgot-password.php');
}


/*
|--------------------------------------------------------------------------
| Generate secure token
|--------------------------------------------------------------------------
*/

$token = bin2hex(random_bytes(32));

/*
 Store the HASH in database.
 The real token only goes inside the reset URL.
*/

$tokenHash = hash('sha256', $token);


/*
|--------------------------------------------------------------------------
| Token expires after 30 minutes
|--------------------------------------------------------------------------
*/

$expiresAt = date(
    'Y-m-d H:i:s',
    time() + (30 * 60)
);


$update = $pdo->prepare(
    'UPDATE users
     SET reset_token = :token,
         reset_expires_at = :expires
     WHERE id = :id'
);

$update->execute([
    'token' => $tokenHash,
    'expires' => $expiresAt,
    'id' => $user['id']
]);


/*
|--------------------------------------------------------------------------
| Create reset URL
|--------------------------------------------------------------------------
*/

$scheme = (
    !empty($_SERVER['HTTPS'])
    && $_SERVER['HTTPS'] !== 'off'
) ? 'https' : 'http';

$host = $_SERVER['HTTP_HOST'];

/*
 Since this file is inside /actions/,
 go back to project root.
*/

$projectPath = dirname(
    dirname($_SERVER['SCRIPT_NAME'])
);

$projectPath = rtrim(
    str_replace('\\', '/', $projectPath),
    '/'
);

$resetUrl =
    $scheme
    . '://'
    . $host
    . $projectPath
    . '/reset-password.php?token='
    . urlencode($token);


/*
|--------------------------------------------------------------------------
| Send email
|--------------------------------------------------------------------------
|
| PHP mail() normally will NOT work automatically on XAMPP localhost.
| It will work only when your server/email system is configured.
|
*/

$subject = 'Reset your BCA Hub Nepal password';

$message =
    "Hello " . $user['full_name'] . ",\n\n"
    . "We received a request to reset your BCA Hub Nepal password.\n\n"
    . "Reset your password using this link:\n\n"
    . $resetUrl . "\n\n"
    . "This link will expire in 30 minutes.\n\n"
    . "If you did not request this reset, you can ignore this email.\n\n"
    . "BCA Hub Nepal";

$headers =
    "From: BCA Hub Nepal <noreply@bcahubnepal.com>\r\n"
    . "Reply-To: noreply@bcahubnepal.com\r\n"
    . "Content-Type: text/plain; charset=UTF-8\r\n";


@mail(
    $user['email'],
    $subject,
    $message,
    $headers
);


flash(
    'success',
    'If an account exists with this email, a password reset link has been sent.'
);

redirect('../forgot-password.php');