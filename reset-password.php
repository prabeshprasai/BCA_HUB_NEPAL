<?php
declare(strict_types=1);

require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/csrf.php';
require_once __DIR__ . '/config/helpers.php';

$token = trim($_GET['token'] ?? $_POST['token'] ?? '');

$error = flash('error');

$validToken = false;

if ($token !== '') {

    $tokenHash = hash('sha256', $token);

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

    $validToken = (bool) $stmt->fetch();
}

$pageTitle = 'Reset Password | BCA Hub Nepal';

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

            <span class="auth-badge">
                New Password
            </span>

            <h1>Create a new password.</h1>

            <p>
                Choose a strong password for your
                BCA Hub Nepal account.
            </p>

        </div>

    </section>


    <section class="auth-form-side">

        <div class="auth-card">

            <?php if (!$validToken): ?>

            <div class="auth-heading">

                <span>Password Reset</span>

                <h2>Invalid or expired link</h2>

                <p>
                    This password reset link is invalid
                    or has already expired.
                </p>

            </div>

            <a href="forgot-password.php" class="auth-button" style="
                display:block;
                text-align:center;
                text-decoration:none;
            ">
                Request New Link
            </a>

            <?php else: ?>

            <div class="auth-heading">

                <span>Password Reset</span>

                <h2>Create new password</h2>

                <p>
                    Your new password must contain
                    at least 8 characters.
                </p>

            </div>


            <?php if ($error): ?>

            <div class="auth-alert error">
                <p><?= e($error) ?></p>
            </div>

            <?php endif; ?>


            <form action="actions/reset-password-action.php" method="POST">

                <?= csrf_field() ?>

                <input type="hidden" name="token" value="<?= e($token) ?>">


                <div class="field">

                    <label>New Password</label>

                    <div class="password-field">

                        <input id="new_password" type="password" name="password" placeholder="Minimum 8 characters"
                            required>

                        <button type="button" data-toggle-password="new_password">
                            Show
                        </button>

                    </div>

                </div>


                <div class="field">

                    <label>Confirm Password</label>

                    <div class="password-field">

                        <input id="confirm_password" type="password" name="confirm_password"
                            placeholder="Repeat password" required>

                        <button type="button" data-toggle-password="confirm_password">
                            Show
                        </button>

                    </div>

                </div>


                <button type="submit" class="auth-button">
                    Update Password
                </button>

            </form>

            <?php endif; ?>

        </div>

    </section>

</main>

<?php require __DIR__ . '/includes/auth-footer.php'; ?>