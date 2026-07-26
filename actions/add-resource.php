<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/admin-auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$type = $_POST['resource_type'] ?? '';
$syllabus = $_POST['syllabus_version'] ?? '';
$semester = filter_var($_POST['semester'] ?? null, FILTER_VALIDATE_INT);
$subjectCode = trim($_POST['subject_code'] ?? '');
$subjectName = trim($_POST['subject_name'] ?? '');
$examYear = trim($_POST['exam_year'] ?? '');
$driveLink = trim($_POST['drive_link'] ?? '');
$status = $_POST['status'] ?? 'published';

$allowedTypes = ['note', 'lab_sheet', 'past_question'];
$allowedSyllabuses = ['old', 'new'];
$allowedStatuses = ['published', 'draft'];

if (
    $title === '' ||
    !in_array($type, $allowedTypes, true) ||
    !in_array($syllabus, $allowedSyllabuses, true) ||
    !$semester || $semester < 1 || $semester > 8 ||
    $subjectName === '' ||
    !safe_drive_url($driveLink) ||
    !in_array($status, $allowedStatuses, true)
) {
    flash('error', 'Please enter valid resource information and a Google Drive link.');
    redirect('../admin/resources.php');
}

$stmt = $pdo->prepare(
    'INSERT INTO resources
    (title, description, resource_type, syllabus_version, semester, subject_code, subject_name, exam_year, drive_link, uploaded_by, status)
    VALUES
    (:title, :description, :resource_type, :syllabus_version, :semester, :subject_code, :subject_name, :exam_year, :drive_link, :uploaded_by, :status)'
);

$stmt->execute([
    'title' => $title,
    'description' => $description !== '' ? $description : null,
    'resource_type' => $type,
    'syllabus_version' => $syllabus,
    'semester' => $semester,
    'subject_code' => $subjectCode !== '' ? $subjectCode : null,
    'subject_name' => $subjectName,
    'exam_year' => $examYear !== '' ? $examYear : null,
    'drive_link' => $driveLink,
    'uploaded_by' => $_SESSION['user_id'],
    'status' => $status
]);

$resourceId = (int) $pdo->lastInsertId();
$notify = $pdo->prepare("INSERT INTO notifications (user_id, title, message, link, type) VALUES (NULL, 'New resource available', :message, :link, 'resource')");
$notify->execute(['message' => $title, 'link' => 'resource.php?id=' . $resourceId]);
log_activity($pdo, 'create_resource', 'resource', $resourceId, $title);
flash('success', 'Resource added successfully.');
redirect('../admin/resources.php');
