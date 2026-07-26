<?php
declare(strict_types=1);

require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/helpers.php';

$status = $_SESSION['status'] ?? 'pending';
$email = $_SESSION['email'] ?? $_SESSION['registration_email'] ?? '';

$pageTitle = 'Account Status | BCA Hub Nepal';
require __DIR__ . '/includes/auth-header.php';
?>
<main class="status-page">
<section class="status-card">
    <?php if ($status === 'rejected'): ?>
        <div class="status-icon red">×</div>
        <span class="status-label red-label">Application rejected</span>
        <h1>Your account was not approved.</h1>
        <p>Please contact the administrator if you believe this was a mistake.</p>
    <?php elseif ($status === 'suspended'): ?>
        <div class="status-icon red">!</div>
        <span class="status-label red-label">Account suspended</span>
        <h1>Your account is unavailable.</h1>
        <p>Please contact the administrator.</p>
    <?php else: ?>
        <div class="status-icon">✓</div>
        <span class="status-label">Registration submitted</span>
        <h1>Your account is under review.</h1>
        <p>An administrator must approve your account before dashboard access is enabled.</p>
    <?php endif; ?>

    <?php if ($email !== ''): ?>
        <div class="email-box"><small>Registered email</small><strong><?= e($email) ?></strong></div>
    <?php endif; ?>

    <div class="status-actions">
        <a class="auth-secondary" href="index.php">Homepage</a>
        <a class="auth-button inline" href="logout.php">Logout</a>
    </div>
</section>
</main>
<?php require __DIR__ . '/includes/auth-footer.php'; ?>
