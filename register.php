<?php
declare(strict_types=1);

require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/csrf.php';
require_once __DIR__ . '/config/helpers.php';

if (isset($_SESSION['user_id'])) {
    redirect('index.php');
}

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

$pageTitle = 'Register | BCA Hub Nepal';
require __DIR__ . '/includes/auth-header.php';
?>
<main class="auth-layout">
<section class="auth-visual">
    <a class="auth-brand" href="index.php">
        <span>B</span>
        <div><strong>BCA Hub Nepal</strong><small>TU BCA Learning Platform</small></div>
    </a>

    <div class="auth-copy">
        <span class="auth-badge">Student Learning Platform</span>
        <h1>Build your future, one semester at a time.</h1>
        <p>Join a modern platform created for TU BCA students.</p>

        <div class="auth-points">
            <div><b>✓</b><span><strong>Old and new syllabus</strong><small>Resources for both TU structures.</small></span></div>
            <div><b>✓</b><span><strong>Notes and lab sheets</strong><small>Study and practise more efficiently.</small></span></div>
            <div><b>✓</b><span><strong>Student tools</strong><small>GPA, CGPA, and cover generator.</small></span></div>
        </div>
    </div>
</section>

<section class="auth-form-side">
    <div class="auth-card">
        <div class="auth-heading">
            <span>Create account</span>
            <h2>Student registration</h2>
            <p>Your account will require administrator approval.</p>
        </div>

        <?php if ($errors !== []): ?>
        <div class="auth-alert error">
            <?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="actions/register-action.php">
            <?= csrf_field() ?>

            <div class="field">
                <label>Full name</label>
                <input type="text" name="full_name" value="<?= e($old['full_name'] ?? '') ?>" placeholder="Enter your full name" required>
            </div>

            <div class="field">
                <label>Email address</label>
                <input type="email" name="email" value="<?= e($old['email'] ?? '') ?>" placeholder="you@example.com" required>
            </div>

            <div class="field">
                <label>College name</label>
                <input type="text" name="college" value="<?= e($old['college'] ?? '') ?>" placeholder="Your college name" required>
            </div>

            <div class="field-grid">
                <div class="field">
                    <label>Semester</label>
                    <select name="semester" required>
                        <option value="">Select</option>
                        <?php for ($i = 1; $i <= 8; $i++): ?>
                            <option value="<?= $i ?>" <?= (int)($old['semester'] ?? 0) === $i ? 'selected' : '' ?>>Semester <?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="field">
                    <label>Student ID</label>
                    <input type="text" name="student_id" value="<?= e($old['student_id'] ?? '') ?>" placeholder="Optional">
                </div>
            </div>

            <div class="field-grid">
                <div class="field">
                    <label>Password</label>
                    <div class="password-field">
                        <input id="password" type="password" name="password" placeholder="Minimum 8 characters" required>
                        <button type="button" data-toggle-password="password">Show</button>
                    </div>
                </div>

                <div class="field">
                    <label>Confirm password</label>
                    <div class="password-field">
                        <input id="confirm_password" type="password" name="confirm_password" placeholder="Repeat password" required>
                        <button type="button" data-toggle-password="confirm_password">Show</button>
                    </div>
                </div>
            </div>

            <label class="check-row">
                <input type="checkbox" name="terms" value="1" required>
                <span>I agree to use the platform responsibly.</span>
            </label>

            <button class="auth-button" type="submit">Create Account</button>
        </form>

        <p class="auth-switch">Already registered? <a href="login.php">Login here</a></p>
    </div>
</section>
</main>
<?php require __DIR__ . '/includes/auth-footer.php'; ?>
