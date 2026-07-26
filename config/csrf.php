<?php
declare(strict_types=1);

require_once __DIR__ . '/session.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function csrf_token(): string {
    return $_SESSION['csrf_token'] ?? '';
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' .
        htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function verify_csrf(?string $token): bool {
    $sessionToken = $_SESSION['csrf_token'] ?? '';

    return is_string($token)
        && $sessionToken !== ''
        && hash_equals($sessionToken, $token);
}
