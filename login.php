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
$oldEmail = $_SESSION['login_email'] ?? '';
unset($_SESSION['login_email']);

$pageTitle = 'Login | BCA Hub Nepal';
require __DIR__ . '/includes/auth-header.php';
?>
<main class="auth-layout">
    <section class="auth-visual">
        <a class="auth-brand" href="index.php">
            <span>B</span>
            <div><strong>BCA Hub Nepal</strong><small>TU BCA Learning Platform</small></div>
        </a>

        <div class="auth-copy">
            <span class="auth-badge">Welcome back</span>
            <h1>Continue your BCA learning journey.</h1>
            <p>Login to access saved materials, student tools, and your dashboard.</p>

            <div class="stat-strip">
                <div><strong>8</strong><small>Semesters</small></div>
                <div><strong>2</strong><small>Syllabuses</small></div>
                <div><strong>Free</strong><small>Student Access</small></div>
            </div>
        </div>
    </section>

    <section class="auth-form-side">
        <div class="auth-card login-card">
            <div class="auth-heading">
                <span>Account access</span>
                <h2>Login to your account</h2>
                <p>Enter your registered email and password.</p>
            </div>

            <?php if ($error): ?><div class="auth-alert error">
                <p><?= e($error) ?></p>
            </div><?php endif; ?>
            <?php if ($success): ?><div class="auth-alert success">
                <p><?= e($success) ?></p>
            </div><?php endif; ?>

            <form method="POST" action="actions/login-action.php">
                <?= csrf_field() ?>

                <div class="field">
                    <label>Email address</label>
                    <input type="email" name="email" value="<?= e($oldEmail) ?>" placeholder="you@example.com" required>
                </div>

                <div class="field">
                    <label>Password</label>
                    <div class="password-field">
                        <input id="password" type="password" name="password" placeholder="Enter your password" required>
                        <button type="button" data-toggle-password="password">Show</button>
                    </div>
                </div>

                <button class="auth-button" type="submit">Login</button>
                <p class="auth-switch">
                    <a href="forgot-password.php">Forgot your password?</a>
                </p>
            </form>

            <p class="auth-switch">No account yet? <a href="register.php">Create one</a></p>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/auth-footer.php'; ?>