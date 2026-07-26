<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/helpers.php';

$pageTitle = 'Explore Resources | BCA Hub Nepal';
$pageHeading = 'Explore BCA Resources';
$pageDescription = 'Explore notes, lab sheets, and past-year questions for all TU BCA semesters.';
$base = '';

/*
|--------------------------------------------------------------------------
| Get filter values
|--------------------------------------------------------------------------
*/

$resourceType = trim($_GET['type'] ?? '');
$semester = filter_input(INPUT_GET, 'semester', FILTER_VALIDATE_INT);
$syllabus = trim($_GET['syllabus'] ?? '');
$search = trim($_GET['search'] ?? '');

/*
|--------------------------------------------------------------------------
| Check logged-in student
|--------------------------------------------------------------------------
*/

$isStudent =
    isset($_SESSION['user_id']) &&
    ($_SESSION['role'] ?? '') === 'student';

/*
|--------------------------------------------------------------------------
| Start SQL query
|--------------------------------------------------------------------------
*/

$sql = "SELECT resources.*";

$params = [];

/*
|--------------------------------------------------------------------------
| Check whether each resource is saved by the logged-in student
|--------------------------------------------------------------------------
*/

if ($isStudent) {
    $sql .= ",
        EXISTS(
            SELECT 1
            FROM saved_resources
            WHERE saved_resources.user_id = :saved_user_id
            AND saved_resources.resource_id = resources.id
        ) AS is_saved
    ";

    $params['saved_user_id'] = (int) $_SESSION['user_id'];
}

/*
|--------------------------------------------------------------------------
| Show all published resources
|--------------------------------------------------------------------------
*/

$sql .= "
    FROM resources
    WHERE status = 'published'
";

/*
|--------------------------------------------------------------------------
| Resource type filter
|--------------------------------------------------------------------------
|
| Supported values:
| note
| lab_sheet
| past_question
|
*/

$allowedTypes = [
    'note',
    'lab_sheet',
    'past_question'
];

if (in_array($resourceType, $allowedTypes, true)) {
    $sql .= " AND resource_type = :resource_type";
    $params['resource_type'] = $resourceType;
}

/*
|--------------------------------------------------------------------------
| Semester filter
|--------------------------------------------------------------------------
*/

if ($semester !== false && $semester !== null) {
    if ($semester >= 1 && $semester <= 8) {
        $sql .= " AND semester = :semester";
        $params['semester'] = $semester;
    }
}

/*
|--------------------------------------------------------------------------
| Syllabus filter
|--------------------------------------------------------------------------
*/

if (in_array($syllabus, ['old', 'new'], true)) {
    $sql .= " AND syllabus_version = :syllabus";
    $params['syllabus'] = $syllabus;
}

/*
|--------------------------------------------------------------------------
| Search filter
|--------------------------------------------------------------------------
|
| Unique placeholders are used to prevent:
| SQLSTATE[HY093]: Invalid parameter number
|
*/

if ($search !== '') {
    $sql .= "
        AND (
            title LIKE :search_title
            OR subject_name LIKE :search_subject
            OR subject_code LIKE :search_code
            OR description LIKE :search_description
            OR exam_year LIKE :search_year
        )
    ";

    $searchValue = '%' . $search . '%';

    $params['search_title'] = $searchValue;
    $params['search_subject'] = $searchValue;
    $params['search_code'] = $searchValue;
    $params['search_description'] = $searchValue;
    $params['search_year'] = $searchValue;
}

/*
|--------------------------------------------------------------------------
| Sort resources
|--------------------------------------------------------------------------
*/

$sql .= "
    ORDER BY
        semester ASC,
        subject_name ASC,
        created_at DESC
";

/*
|--------------------------------------------------------------------------
| Run query
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$resources = $stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Count each resource type
|--------------------------------------------------------------------------
*/

$totalResources = count($resources);

$noteCount = 0;
$labSheetCount = 0;
$pastQuestionCount = 0;

foreach ($resources as $resource) {
    if ($resource['resource_type'] === 'note') {
        $noteCount++;
    }

    if ($resource['resource_type'] === 'lab_sheet') {
        $labSheetCount++;
    }

    if ($resource['resource_type'] === 'past_question') {
        $pastQuestionCount++;
    }
}

/*
|--------------------------------------------------------------------------
| Load public header
|--------------------------------------------------------------------------
*/

require __DIR__ . '/includes/public-header.php';
?>
<main>

<section class="page-hero">
    <div class="container">

        <span class="badge">
            TU BCA Resource Library
        </span>

        <h1><?= e($pageHeading) ?></h1>

        <p><?= e($pageDescription) ?></p>

        <div class="hero-stats">

            <div class="hero-stat">
                <strong><?= $totalResources ?></strong>
                <span>Total Resources</span>
            </div>

            <div class="hero-stat">
                <strong><?= $noteCount ?></strong>
                <span>Notes</span>
            </div>

            <div class="hero-stat">
                <strong><?= $labSheetCount ?></strong>
                <span>Lab Sheets</span>
            </div>

            <div class="hero-stat">
                <strong><?= $pastQuestionCount ?></strong>
                <span>Past Questions</span>
            </div>

        </div>

    </div>
</section>


<section class="section">

<div class="container">

<form class="filter-bar" method="GET">

<input
type="search"
name="search"
placeholder="Search title, subject or code..."
value="<?= e($search) ?>">

<select name="type">

<option value="">All Resources</option>

<option value="note"
<?= $resourceType=='note'?'selected':'' ?>>
Notes
</option>

<option value="lab_sheet"
<?= $resourceType=='lab_sheet'?'selected':'' ?>>
Lab Sheets
</option>

<option value="past_question"
<?= $resourceType=='past_question'?'selected':'' ?>>
Past Questions
</option>

</select>


<select name="semester">

<option value="">All Semesters</option>

<?php for($i=1;$i<=8;$i++): ?>

<option
value="<?= $i ?>"
<?= $semester==$i?'selected':'' ?>>

Semester <?= $i ?>

</option>

<?php endfor; ?>

</select>


<select name="syllabus">

<option value="">All Syllabus</option>

<option
value="new"
<?= $syllabus=='new'?'selected':'' ?>>
New
</option>

<option
value="old"
<?= $syllabus=='old'?'selected':'' ?>>
Old
</option>

</select>

<button class="btn btn-primary">
Filter
</button>

<a class="btn btn-light" href="<?= strtok($_SERVER['REQUEST_URI'], '?') ?>">
    Reset
</a>

</form>


<div class="results-row">

<strong>

<?= count($resources) ?>

resource<?= count($resources)==1 ? '' : 's' ?>

found

</strong>

</div>


<?php if(empty($resources)): ?>

<div class="empty-state">

<span>📂</span>

<h2>No Resources Found</h2>

<p>

Try another search keyword or change your filters.

</p>

</div>

<?php else: ?>

<div class="resource-grid">

<?php foreach($resources as $resource): ?>

<article class="resource-card">

<div class="resource-top">

<span class="type-badge">

<?= e(resource_label($resource['resource_type'])) ?>

</span>

<span class="semester-badge">

Semester <?= (int)$resource['semester'] ?>

</span>

</div>


<h3>

<?= e($resource['title']) ?>

</h3>


<p>

<?= e($resource['description'] ?: 'No description available.') ?>

</p>


<div class="resource-meta-list">

<span>

<?= ucfirst($resource['syllabus_version']) ?>

Syllabus

</span>

<span>

<?= e($resource['subject_code']) ?>

</span>

<?php if(!empty($resource['exam_year'])): ?>

<span>

<?= e($resource['exam_year']) ?>

</span>

<?php endif; ?>

</div>


<div class="subject-row">

Subject :

<strong>

<?= e($resource['subject_name']) ?>

</strong>

</div>


<div class="resource-stats">

<span>

👁 <?= (int)$resource['view_count'] ?>

</span>

<span>

⬇ <?= (int)$resource['download_count'] ?>

</span>

</div>


<div class="card-actions">

<a
class="btn btn-light"
href="resource.php?id=<?= (int)$resource['id'] ?>">

Details & Preview

</a>

<a
class="btn btn-primary"
href="actions/download-resource.php?id=<?= (int)$resource['id'] ?>">

Download

</a>

<?php if ($isStudent): ?>

    <?php if (!empty($resource['is_saved'])): ?>

        <form method="POST" action="actions/unsave-resource.php">

            <input
                type="hidden"
                name="resource_id"
                value="<?= (int) $resource['id'] ?>"
            >

            <input
                type="hidden"
                name="return_to"
                value="../explore-resources.php"
            >

            <button class="btn btn-saved" type="submit">
                Saved ✓
            </button>

        </form>

    <?php else: ?>

        <form method="POST" action="actions/save-resource.php">

            <input
                type="hidden"
                name="resource_id"
                value="<?= (int) $resource['id'] ?>"
            >

            <input
                type="hidden"
                name="return_to"
                value="../explore-resources.php"
            >

            <button class="btn btn-light" type="submit">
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