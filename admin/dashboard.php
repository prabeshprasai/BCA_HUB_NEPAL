<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/admin-auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$totalStudents = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
$pendingStudents = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student' AND status = 'pending'")->fetchColumn();
$totalResources = (int) $pdo->query("SELECT COUNT(*) FROM resources")->fetchColumn();
$totalDownloads = (int) $pdo->query("SELECT COUNT(*) FROM downloads")->fetchColumn();

$recentStudents = $pdo->query(
    "SELECT full_name, email, college, semester, status, created_at
     FROM users
     WHERE role = 'student'
     ORDER BY created_at DESC
     LIMIT 5"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script>
    try {
        const t = localStorage.getItem("bcaHubTheme");
        if (t === "dark" || (!t && matchMedia("(prefers-color-scheme: dark)").matches)) document.documentElement
            .setAttribute("data-theme", "dark")
    } catch (e) {}
    </script>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
</head>

<body>
    <div class="dashboard-layout">

        <aside class="sidebar">
            <a class="dash-brand" href="../index.php">
                <span>B</span>
                <div><strong>BCA Hub Nepal</strong><small>Admin Portal</small></div>
            </a>

            <nav>
                <a class="active" href="dashboard.php">▦ Dashboard</a>
                <a class="" href="students.php">👥 Students</a>
                <a class="" href="resources.php">📚 Resources</a>
                <a class="" href="notices.php">📢 Notices</a>
                <a href="activity.php">📝 Activity Log</a>
                <a href="../index.php">🌐 View Website</a>
            </nav>

            <a class="logout-link" href="../logout.php">↪ Logout</a>
        </aside>

        <main class="dashboard-main">
            <header class="dashboard-top">
                <div><small>Administration</small>
                    <h1>Dashboard Overview</h1>
                </div>
                <div class="user-chip"><span>A</span>
                    <div><strong><?= e($_SESSION['full_name']) ?></strong><small>Administrator</small></div>
                </div>
            </header>

            <section class="stats-grid">
                <article><span class="stat-icon blue">👥</span>
                    <div><strong><?= $totalStudents ?></strong><small>Total Students</small></div>
                </article>
                <article><span class="stat-icon orange">⏳</span>
                    <div><strong><?= $pendingStudents ?></strong><small>Pending Approval</small></div>
                </article>
                <article><span class="stat-icon purple">📚</span>
                    <div><strong><?= $totalResources ?></strong><small>Total Resources</small></div>
                </article>
                <article><span class="stat-icon green">⬇</span>
                    <div><strong><?= $totalDownloads ?></strong><small>Confirmed Downloads</small></div>
                </article>
            </section>

            <section class="dashboard-section">
                <div class="chart-grid">
                    <article>
                        <h2>Downloads: last 14 days</h2><canvas id="downloadsChart"></canvas>
                    </article>
                    <article>
                        <h2>Resources by type</h2><canvas id="resourceTypesChart"></canvas>
                    </article>
                </div>
            </section>

            <section class="dashboard-section">
                <div class="section-title">
                    <div><small>Recently registered</small>
                        <h2>Latest students</h2>
                    </div>
                    <a href="students.php">Manage students →</a>
                </div>

                <div class="dashboard-table">
                    <?php foreach ($recentStudents as $student): ?>
                    <div class="table-row">
                        <span class="avatar-small"><?= strtoupper(substr($student['full_name'], 0, 1)) ?></span>
                        <div class="table-main">
                            <strong><?= e($student['full_name']) ?></strong>
                            <small><?= e($student['email']) ?> · Semester <?= (int) $student['semester'] ?> ·
                                <?= e($student['college']) ?></small>
                        </div>
                        <span
                            class="status-badge <?= e($student['status']) ?>"><?= ucfirst(e($student['status'])) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </main>
    </div>
    <script src="../assets/js/dark-mode.js"></script>
    <script src="../assets/js/admin-charts.js"></script>
</body>

</html>