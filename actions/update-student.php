<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/admin-auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';

if (!$id || !in_array($status, ['pending', 'approved', 'rejected', 'suspended'], true)) {
    redirect('../admin/students.php');
}

$stmt = $pdo->prepare(
    "UPDATE users
     SET status = :status,
         approved_at = CASE WHEN :status = 'approved' THEN NOW() ELSE approved_at END
     WHERE id = :id AND role = 'student'"
);

$stmt->execute([
    'status' => $status,
    'id' => $id
]);

flash('success', 'Student status updated.');
redirect('../admin/students.php');
