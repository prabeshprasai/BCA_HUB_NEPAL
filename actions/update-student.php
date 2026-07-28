<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/admin-auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

// Get student ID and status
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';

// Allowed statuses
$allowedStatuses = [
    'pending',
    'approved',
    'rejected',
    'suspended'
];

// Validate input
if (!$id || !in_array($status, $allowedStatuses, true)) {
    flash('error', 'Invalid student information.');
    redirect('../admin/students.php');
    exit;
}

try {

    $stmt = $pdo->prepare("
        UPDATE users
        SET
            status = :status,
            approved_at = CASE
                WHEN :status_check = 'approved'
                THEN NOW()
                ELSE approved_at
            END
        WHERE id = :id
          AND role = 'student'
    ");

    $stmt->execute([
        ':status' => $status,
        ':status_check' => $status,
        ':id' => $id
    ]);

    flash('success', 'Student status updated successfully.');

} catch (PDOException $e) {

    flash('error', 'Database Error: ' . $e->getMessage());

}

redirect('../admin/students.php');
exit;