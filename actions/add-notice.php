<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/admin-auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$category = trim($_POST['category'] ?? 'General');
$isImportant = isset($_POST['is_important']) ? 1 : 0;
$status = $_POST['status'] ?? 'published';

if ($title === '' || $description === '') {
    flash('error', 'Title and description are required.');
    redirect('../admin/notices.php');
}

$stmt = $pdo->prepare(
    'INSERT INTO notices
    (title, description, category, is_important, status, created_by)
    VALUES
    (:title, :description, :category, :is_important, :status, :created_by)'
);

$stmt->execute([
    'title' => $title,
    'description' => $description,
    'category' => $category !== '' ? $category : 'General',
    'is_important' => $isImportant,
    'status' => in_array($status, ['published', 'draft'], true) ? $status : 'published',
    'created_by' => $_SESSION['user_id']
]);

flash('success', 'Notice added.');
redirect('../admin/notices.php');
