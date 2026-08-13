<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

$pageTitle = 'BCA Hub Nepal | TU BCA Resources';
$base = '';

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

$latest = $pdo->query(
    "SELECT * FROM resources
     WHERE status = 'published'
     ORDER BY created_at DESC
     LIMIT 6"
)->fetchAll();

require __DIR__ . '/includes/public-header.php';
?>
<main>
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-copy">
                <span class="badge">Built for TU BCA Students</span>
                <h1>Your complete BCA study companion.</h1>
                <p>Access notes, lab sheets, old and new syllabus resources, past-year questions, GPA tools, and a
                    professional cover-page generator.</p>
                <div class="hero-actions">
                    <a class="btn btn-primary btn-lg" href="explore-resouces.php">Explore Resources</a>
                    <a class="btn btn-outline btn-lg" href="register.php">Create Account</a>
                </div>
                <div class="hero-trust">
                    <div><strong>8</strong><span>Semesters</span></div>
                    <div><strong>2</strong><span>Syllabus Versions</span></div>
                    <div><strong><?= array_sum($counts) ?></strong><span>Resources</span></div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="dashboard-preview">
                    <div class="preview-top">
                        <span class="preview-logo">BCA</span>
                        <div><strong>Student Resource Hub</strong><small>Old and new TU syllabus</small></div>
                    </div>
                    <div class="preview-cards">
                        <div><span>📘</span><strong><?= $counts['note'] ?></strong><small>Notes</small></div>
                        <div><span>💻</span><strong><?= $counts['lab_sheet'] ?></strong><small>Lab Sheets</small></div>
                        <div><span>📝</span><strong><?= $counts['past_question'] ?></strong><small>Questions</small>
                        </div>
                    </div>
                    <div class="preview-list">
                        <div><span class="file-icon">PDF</span>
                            <p><strong>Semester Notes</strong><small>Google Drive access</small></p><b>→</b>
                        </div>
                        <div><span class="file-icon">LAB</span>
                            <p><strong>Practical Lab Sheets</strong><small>Old + New syllabus</small></p><b>→</b>
                        </div>
                        <div><span class="file-icon">GPA</span>
                            <p><strong>GPA Calculator</strong><small>Fast and simple</small></p><b>→</b>
                        </div>
                    </div>
                </div>
                <div class="float-pill pill-one">✓ Old and new syllabus</div>
                <div class="float-pill pill-two">☁ Drive-based resources</div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-heading center">
                <span class="badge">One platform, many tools</span>
                <h2>Everything a BCA student needs</h2>
                <p>Study resources and academic tools designed for speed, clarity, and convenience.</p>
            </div>

            <div class="category-grid">
                <a class="category-card" href="notes.php">
                    <span class="category-icon blue">📘</span>
                    <h3>Semester Notes</h3>
                    <p>Old and new TU syllabus notes organised by subject and semester.</p>
                    <strong>Browse Notes →</strong>
                </a>

                <a class="category-card" href="labsheets.php">
                    <span class="category-icon purple">💻</span>
                    <h3>Lab Sheets</h3>
                    <p>Programming and practical exercises with Google Drive access.</p>
                    <strong>Browse Labs →</strong>
                </a>

                <a class="category-card" href="past-questions.php">
                    <span class="category-icon orange">📝</span>
                    <h3>Past Questions</h3>
                    <p>Previous examination papers for both syllabus versions.</p>
                    <strong>Browse Questions →</strong>
                </a>

                <a class="category-card" href="cover-generator.php">
                    <span class="category-icon green">📄</span>
                    <h3>Cover Generator</h3>
                    <p>Create and print professional assignment cover pages.</p>
                    <strong>Generate Cover →</strong>
                </a>

                <a class="category-card" href="gpa-calculator.php">
                    <span class="category-icon blue">📊</span>
                    <h3>GPA Calculator</h3>
                    <p>Calculate semester GPA using credits and grade points.</p>
                    <strong>Calculate GPA →</strong>
                </a>

                <a class="category-card" href="cgpa-calculator.php">
                    <span class="category-icon purple">🎓</span>
                    <h3>CGPA Calculator</h3>
                    <p>Calculate overall CGPA across multiple semesters.</p>
                    <strong>Calculate CGPA →</strong>
                </a>
            </div>
        </div>
    </section>

    <?php if ($latest !== []): ?>
    <section class="section soft-bg">
        <div class="container">
            <div class="section-heading row-heading">
                <div>
                    <span class="badge">Recently added</span>
                    <h2>Latest resources</h2>
                </div>
            </div>

            <div class="resource-grid">
                <?php foreach ($latest as $resource): ?>
                <article class="resource-card">
                    <div class="resource-top">
                        <span class="type-badge"><?= e(resource_label($resource['resource_type'])) ?></span>
                        <span class="semester-badge"><?= ucfirst(e($resource['syllabus_version'])) ?> syllabus</span>
                    </div>
                    <h3><?= e($resource['title']) ?></h3>
                    <p><?= e($resource['description'] ?: 'Open this resource using Google Drive.') ?></p>
                    <div class="resource-bottom">
                        <span>Semester <?= (int) $resource['semester'] ?> · <?= e($resource['subject_name']) ?></span>
                        <a href="actions/open-resource.php?id=<?= (int) $resource['id'] ?>" target="_blank"
                            rel="noopener">Open →</a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/public-footer.php'; ?>