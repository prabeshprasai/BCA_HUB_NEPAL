<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    http_response_code(400);
    exit('Invalid resource.');
}

$stmt = $pdo->prepare(
    "SELECT id, drive_link
     FROM resources
     WHERE id = :id AND status = 'published'
     LIMIT 1"
);

$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();

if (!$resource || !safe_drive_url($resource['drive_link'])) {
    http_response_code(404);
    exit('Resource not found.');
}

$pdo->prepare('UPDATE resources SET view_count = view_count + 1 WHERE id = :id')
    ->execute(['id' => $id]);

redirect($resource['drive_link']);
