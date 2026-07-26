<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/student-auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$resourceId = filter_input(INPUT_POST, 'resource_id', FILTER_VALIDATE_INT);

if ($resourceId) {
    $stmt = $pdo->prepare(
        'INSERT IGNORE INTO saved_resources (user_id, resource_id)
         VALUES (:user_id, :resource_id)'
    );

    $stmt->execute([
        'user_id' => $_SESSION['user_id'],
        'resource_id' => $resourceId
    ]);
}

redirect($_SERVER['HTTP_REFERER'] ?? '../student/dashboard.php');
