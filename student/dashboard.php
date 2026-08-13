<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/student-auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$counts = ['note' => 0, 'lab_sheet' => 0, 'past_question' => 0];

$rows = $pdo->query(
    "SELECT resource_type, COUNT(*) total
     FROM resources
     WHERE status = 'published'
     GROUP BY resource_type"
)->fetchAll();

foreach ($rows as $row) {
    $counts[$row['resource_type']] = (int) $row['total'];
}

$savedStmt = $pdo->prepare('SELECT COUNT(*) FROM saved_resources WHERE user_id = :id');
$savedStmt->execute(['id' => $_SESSION['user_id']]);
$savedCount = (int) $savedStmt->fetchColumn();

$recent = $pdo->query(
    "SELECT * FROM resources
     WHERE status = 'published'
     ORDER BY created_at DESC
     LIMIT 5"
)->fetchAll();

$pageTitle = 'Student Dashboard';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <script>
        try {
            const t = localStorage.getItem("bcaHubTheme");
            if (t === "dark" || (!t && matchMedia("(prefers-color-scheme: dark)").matches)) document.documentElement
                .setAttribute("data-theme", "dark")
        } catch (e) { }
    </script>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>

<body>
    <div class="dashboard-layout">

        <aside class="sidebar">
            <a class="dash-brand" href="../index.php">
                <span>B</span>
                <div><strong>BCA Hub Nepal</strong><small>Student Portal</small></div>
            </a>

            <nav>
                <a class="active" href="dashboard.php">▦ Dashboard</a>
                <a href="profile.php">👤 My Profile</a>
                <a class="" href="saved.php">♡ Saved Resources</a>
                <a href="../notes.php">📘 Notes</a>
                <a href="../labsheets.php">💻 Lab Sheets</a>
                <a href="../past-questions.php">📝 Past Questions</a>
                <a href="../cover-generator.php">📄 Cover Generator</a>
                <a href="../gpa-calculator.php">📊 GPA Calculator</a>
                <a href="../cgpa-calculator.php">🎓 CGPA Calculator</a>
                <a href="../notices.php">📢 Notices</a>
            </nav>

            <a class="logout-link" href="../logout.php">↪ Logout</a>
        </aside>

        <main class="dashboard-main">
            <header class="dashboard-top">
                <div><small>Welcome back</small>
                    <h1><?= e($_SESSION['full_name']) ?></h1>
                </div>
                <div class="user-chip">
                    <span><?= strtoupper(substr($_SESSION['full_name'], 0, 1)) ?></span>
                    <div><strong><?= e($_SESSION['full_name']) ?></strong><small>Semester
                            <?= (int) $_SESSION['semester'] ?></small></div>
                </div>
            </header>

            <section class="welcome-banner">
                <div>
                    <span>Semester <?= (int) $_SESSION['semester'] ?></span>
                    <h2>Ready to continue learning?</h2>
                    <p>Explore old and new TU syllabus resources.</p>
                </div>
                <a href="../explore-resouces.php">Browse Resources →</a>
            </section>

            <section class="stats-grid">
                <article><span class="stat-icon blue">📘</span>
                    <div><strong><?= $counts['note'] ?></strong><small>Notes</small></div>
                </article>
                <article><span class="stat-icon purple">💻</span>
                    <div><strong><?= $counts['lab_sheet'] ?></strong><small>Lab Sheets</small></div>
                </article>
                <article><span class="stat-icon orange">📝</span>
                    <div><strong><?= $counts['past_question'] ?></strong><small>Past Questions</small></div>
                </article>
                <article><span class="stat-icon green">♡</span>
                    <div><strong><?= $savedCount ?></strong><small>Saved Resources</small></div>
                </article>
            </section>

            <section class="dashboard-section">
                <div class="section-title">
                    <div><small>Latest uploads</small>
                        <h2>Recent resources</h2>
                    </div>
                </div>

                <div class="dashboard-table">
                    <?php foreach ($recent as $resource): ?>
                        <div class="table-row">
                            <span
                                class="file-badge"><?= strtoupper(substr(resource_label($resource['resource_type']), 0, 10)) ?></span>
                            <div class="table-main">
                                <strong><?= e($resource['title']) ?></strong>
                                <small>Semester <?= (int) $resource['semester'] ?> ·
                                    <?= ucfirst(e($resource['syllabus_version'])) ?> syllabus ·
                                    <?= e($resource['subject_name']) ?></small>
                            </div>
                            <a href="../actions/open-resource.php?id=<?= (int) $resource['id'] ?>" target="_blank">Open
                                →</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </main>
    </div>
    <script src="../assets/js/dark-mode.js"></script>
</body>

</html>