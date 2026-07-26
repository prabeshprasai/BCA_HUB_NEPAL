<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/student-auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$resourceId = filter_input(INPUT_POST, 'resource_id', FILTER_VALIDATE_INT);

if ($resourceId) {
    $stmt = $pdo->prepare(
        'DELETE FROM saved_resources
         WHERE user_id = :user_id AND resource_id = :resource_id'
    );

    $stmt->execute([
        'user_id' => $_SESSION['user_id'],
        'resource_id' => $resourceId
    ]);
}

$returnTo = $_POST['return_to'] ?? '../student/saved.php';
$allowed = ['../student/saved.php', '../notes.php', '../labsheets.php', '../past-questions.php'];
redirect(in_array($returnTo, $allowed, true) ? $returnTo : '../student/saved.php');
