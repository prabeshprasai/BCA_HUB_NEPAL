<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/helpers.php';

$type = 'note';
$pageTitle = 'Notes | BCA Hub Nepal';
$pageHeading = 'TU BCA Notes';
$pageDescription = 'Browse old and new syllabus notes by semester, subject, and code.';
$base = '';

$semester = filter_input(INPUT_GET, 'semester', FILTER_VALIDATE_INT);
$syllabus = $_GET['syllabus'] ?? '';
$search = trim($_GET['search'] ?? '');

$isStudent =
    isset($_SESSION['user_id']) &&
    ($_SESSION['role'] ?? '') === 'student';

$sql = "SELECT resources.*";
$params = [
    'type' => $type
];

if ($isStudent) {
    $sql .= ",
        EXISTS (
            SELECT 1
            FROM saved_resources
            WHERE saved_resources.user_id = :saved_user_id
            AND saved_resources.resource_id = resources.id
        ) AS is_saved
    ";

    $params['saved_user_id'] = (int) $_SESSION['user_id'];
}

$sql .= "
    FROM resources
    WHERE resource_type = :type
    AND status = 'published'
";

if ($semester && $semester >= 1 && $semester <= 8) {
    $sql .= " AND semester = :semester";
    $params['semester'] = $semester;
}

if (in_array($syllabus, ['old', 'new'], true)) {
    $sql .= " AND syllabus_version = :syllabus";
    $params['syllabus'] = $syllabus;
}

if ($search !== '') {
    $sql .= "
        AND (
            title LIKE :search_title
            OR subject_name LIKE :search_subject
            OR subject_code LIKE :search_code
            OR description LIKE :search_description
        )
    ";

    $searchValue = '%' . $search . '%';

    $params['search_title'] = $searchValue;
    $params['search_subject'] = $searchValue;
    $params['search_code'] = $searchValue;
    $params['search_description'] = $searchValue;
}

$sql .= "
    ORDER BY
        semester ASC,
        subject_name ASC,
        created_at DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$resources = $stmt->fetchAll();

require __DIR__ . '/includes/public-header.php';
?>

<main>
    <section class="page-hero">
        <div class="container">
            <span class="badge">TU BCA Resource Library</span>
            <h1><?= e($pageHeading) ?></h1>
            <p><?= e($pageDescription) ?></p>
        </div>
    </section>

    <section class="section">
        <div class="container">

            <form class="filter-bar" method="GET">
                <input
                    type="search"
                    name="search"
                    value="<?= e($search) ?>"
                    placeholder="Search title, subject or code"
                >

                <select name="semester">
                    <option value="">All semesters</option>

                    <?php for ($i = 1; $i <= 8; $i++): ?>
                        <option
                            value="<?= $i ?>"
                            <?= (int) $semester === $i ? 'selected' : '' ?>
                        >
                            Semester <?= $i ?>
                        </option>
                    <?php endfor; ?>
                </select>

                <select name="syllabus">
                    <option value="">All syllabuses</option>

                    <option
                        value="new"
                        <?= $syllabus === 'new' ? 'selected' : '' ?>
                    >
                        New syllabus
                    </option>

                    <option
                        value="old"
                        <?= $syllabus === 'old' ? 'selected' : '' ?>
                    >
                        Old syllabus
                    </option>
                </select>

                <button class="btn btn-primary" type="submit">
                    Filter
                </button>

                <a
                    class="btn btn-light"
                    href="<?= e(basename($_SERVER['PHP_SELF'])) ?>"
                >
                    Reset
                </a>
            </form>

            <div class="results-row">
                <strong>
                    <?= count($resources) ?>
                    resource<?= count($resources) === 1 ? '' : 's' ?> found
                </strong>
            </div>

            <?php if ($resources === []): ?>

                <div class="empty-state">
                    <span>📂</span>
                    <h2>No resources found</h2>
                    <p>Try another semester, syllabus, or keyword.</p>
                </div>

            <?php else: ?>

                <div class="resource-grid">

                    <?php foreach ($resources as $resource): ?>

                        <article class="resource-card">

                            <div class="resource-top">
                                <span class="type-badge">
                                    <?= e(resource_label($resource['resource_type'])) ?>
                                </span>

                                <span class="semester-badge">
                                    <?= e(ucfirst($resource['syllabus_version'])) ?>
                                    syllabus
                                </span>
                            </div>

                            <h3><?= e($resource['title']) ?></h3>

                            <p>
                                <?= e(
                                    $resource['description']
                                    ?: 'Open this resource using Google Drive.'
                                ) ?>
                            </p>

                            <div class="resource-meta-list">
                                <span>
                                    Semester <?= (int) $resource['semester'] ?>
                                </span>

                                <span>
                                    <?= e($resource['subject_code'] ?: 'No code') ?>
                                </span>

                                <?php if (!empty($resource['exam_year'])): ?>
                                    <span>
                                        <?= e($resource['exam_year']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="subject-row">
                                Subject:
                                <strong>
                                    <?= e($resource['subject_name']) ?>
                                </strong>
                            </div>

                            <div class="resource-stats">
                                <span>
                                    👁 <?= (int) $resource['view_count'] ?> views
                                </span>

                                <span>
                                    ⬇ <?= (int) $resource['download_count'] ?> downloads
                                </span>
                            </div>

                            <div class="card-actions">

                                <a
                                    class="btn btn-light"
                                    href="actions/open-resource.php?id=<?= (int) $resource['id'] ?>"
                                    target="_blank"
                                    rel="noopener"
                                >
                                    View
                                </a>

                                <a
                                    class="btn btn-primary"
                                    href="actions/download-resource.php?id=<?= (int) $resource['id'] ?>"
                                >
                                    Download
                                </a>

                                <?php if ($isStudent): ?>

                                    <?php if (!empty($resource['is_saved'])): ?>

                                        <form
                                            method="POST"
                                            action="actions/unsave-resource.php"
                                        >
                                            <input
                                                type="hidden"
                                                name="resource_id"
                                                value="<?= (int) $resource['id'] ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="return_to"
                                                value="../<?= e(basename($_SERVER['PHP_SELF'])) ?>"
                                            >

                                            <button
                                                class="btn btn-saved"
                                                type="submit"
                                            >
                                                Saved ✓
                                            </button>
                                        </form>

                                    <?php else: ?>

                                        <form
                                            method="POST"
                                            action="actions/save-resource.php"
                                        >
                                            <input
                                                type="hidden"
                                                name="resource_id"
                                                value="<?= (int) $resource['id'] ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="return_to"
                                                value="../<?= e(basename($_SERVER['PHP_SELF'])) ?>"
                                            >

                                            <button
                                                class="btn btn-light"
                                                type="submit"
                                            >
                                                Save
                                            </button>
                                        </form>

                                    <?php endif; ?>

                                <?php endif; ?>

                            </div>
                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/public-footer.php'; ?>