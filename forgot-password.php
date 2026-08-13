<?php
declare(strict_types=1);

require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/csrf.php';
require_once __DIR__ . '/config/helpers.php';

if (isset($_SESSION['user_id'])) {
    redirect('index.php');
}

$error = flash('error');
$success = flash('success');

$pageTitle = 'Forgot Password | BCA Hub Nepal';
require __DIR__ . '/includes/auth-header.php';
?>

<main class="auth-layout">

    <section class="auth-visual">
        <a class="auth-brand" href="index.php">
            <span>B</span>
            <div>
                <strong>BCA Hub Nepal</strong>
                <small>TU BCA Learning Platform</small>
            </div>
        </a>

        <div class="auth-copy">
            <span class="auth-badge">Account Recovery</span>

            <h1>Forgot your password?</h1>

            <p>
                Enter your registered email address and we will send
                you a secure password reset link.
            </p>
        </div>
    </section>

    <section class="auth-form-side">

        <div class="auth-card">

            <div class="auth-heading">
                <span>Password Recovery</span>

                <h2>Reset your password</h2>

                <p>
                    Enter the email address connected with your
                    BCA Hub Nepal account.
                </p>
            </div>

            <?php if ($error): ?>
            <div class="auth-alert error">
                <p><?= e($error) ?></p>
            </div>
            <?php endif; ?>

            <?php if ($success): ?>
            <div class="auth-alert success">
                <p><?= e($success) ?></p>
            </div>
            <?php endif; ?>

            <form method="POST" action="actions/forgot-password-action.php">

                <?= csrf_field() ?>

                <div class="field">
                    <label>Email address</label>

                    <input type="email" name="email" placeholder="you@example.com" required>
                </div>

                <button class="auth-button" type="submit">
                    Send Reset Link
                </button>

            </form>

            <p class="auth-switch">
                Remember your password?
                <a href="login.php">Back to login</a>
            </p>

        </div>

    </section>

</main>

<?php require __DIR__ . '/includes/auth-footer.php'; ?>