<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/admin-auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$students = $pdo->query(
    "SELECT *
     FROM users
     WHERE role = 'student'
     ORDER BY created_at DESC"
)->fetchAll();

$success = flash('success');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Students</title>
<script>try{const t=localStorage.getItem("bcaHubTheme");if(t==="dark"||(!t&&matchMedia("(prefers-color-scheme: dark)").matches))document.documentElement.setAttribute("data-theme","dark")}catch(e){}</script>
<link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
<div class="dashboard-layout">

<aside class="sidebar">
    <a class="dash-brand" href="../index.php">
        <span>B</span>
        <div><strong>BCA Hub Nepal</strong><small>Admin Portal</small></div>
    </a>

    <nav>
        <a class="" href="dashboard.php">▦ Dashboard</a>
        <a class="active" href="students.php">👥 Students</a>
        <a class="" href="resources.php">📚 Resources</a>
        <a class="" href="notices.php">📢 Notices</a>
        <a href="../index.php">🌐 View Website</a>
    </nav>

    <a class="logout-link" href="../logout.php">↪ Logout</a>
</aside>

<main class="dashboard-main">
<header class="dashboard-top">
    <div><small>User management</small><h1>Students</h1></div>
</header>

<?php if ($success): ?><div class="dash-alert success"><?= e($success) ?></div><?php endif; ?>

<section class="dashboard-section">
    <div class="dashboard-table">
        <?php foreach ($students as $student): ?>
        <div class="table-row student-row">
            <span class="avatar-small"><?= strtoupper(substr($student['full_name'], 0, 1)) ?></span>
            <div class="table-main">
                <strong><?= e($student['full_name']) ?></strong>
                <small><?= e($student['email']) ?> · Semester <?= (int) $student['semester'] ?> · <?= e($student['college']) ?></small>
            </div>

            <span class="status-badge <?= e($student['status']) ?>"><?= ucfirst(e($student['status'])) ?></span>

            <form class="inline-form" method="POST" action="../actions/update-student.php">
                <input type="hidden" name="id" value="<?= (int) $student['id'] ?>">
                <select name="status">
                    <?php foreach (['pending', 'approved', 'rejected', 'suspended'] as $status): ?>
                        <option value="<?= $status ?>" <?= $student['status'] === $status ? 'selected' : '' ?>><?= ucfirst($status) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="small-btn" type="submit">Update</button>
            </form>
        </div>
        <?php endforeach; ?>
    </div>
</section>
</main>
</div>
<script src="../assets/js/dark-mode.js"></script>
</body>
</html>
