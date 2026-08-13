<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/student-auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../config/helpers.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../student/profile.php');
}


if (!verify_csrf($_POST['csrf_token'] ?? null)) {

    http_response_code(403);

    exit('Invalid request.');
}


/*
|--------------------------------------------------------------------------
| Get current semester directly from database
|--------------------------------------------------------------------------
|
| Don't trust the semester stored in HTML or submitted by user.
|
*/

$stmt = $pdo->prepare(
    'SELECT semester
     FROM users
     WHERE id = :id
     AND role = :role
     LIMIT 1'
);


$stmt->execute([
    'id' => $_SESSION['user_id'],
    'role' => 'student'
]);


$user = $stmt->fetch();


if (!$user) {

    flash(
        'error',
        'Student account was not found.'
    );

    redirect('../student/profile.php');
}


$currentSemester =
    (int) $user['semester'];


/*
|--------------------------------------------------------------------------
| Semester 8 cannot move further
|--------------------------------------------------------------------------
*/

if ($currentSemester >= 8) {

    flash(
        'error',
        'You are already in Semester 8.'
    );

    redirect('../student/profile.php');
}


/*
|--------------------------------------------------------------------------
| Student can ONLY move one semester forward
|--------------------------------------------------------------------------
*/

$newSemester =
    $currentSemester + 1;


/*
|--------------------------------------------------------------------------
| Update database
|--------------------------------------------------------------------------
*/

$update = $pdo->prepare(
    'UPDATE users
     SET semester = :semester
     WHERE id = :id'
);


$update->execute([
    'semester' => $newSemester,
    'id' => $_SESSION['user_id']
]);


/*
|--------------------------------------------------------------------------
| IMPORTANT
|--------------------------------------------------------------------------
| Your dashboard reads semester from the session.
| So update session immediately.
|--------------------------------------------------------------------------
*/

$_SESSION['semester'] =
    $newSemester;


flash(
    'success',
    'Congratulations! Your profile has been updated to Semester '
    . $newSemester
    . '.'
);


redirect('../student/profile.php');