<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/student-auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../config/helpers.php';


/*
|--------------------------------------------------------------------------
| Get latest student information
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare(
    'SELECT id,
            full_name,
            email,
            college,
            semester,
            student_id
     FROM users
     WHERE id = :id
     LIMIT 1'
);

$stmt->execute([
    'id' => $_SESSION['user_id']
]);

$user = $stmt->fetch();

if (!$user) {
    redirect('../logout.php');
}


$currentSemester =
    (int) $user['semester'];


$success = flash('success');
$error = flash('error');


$pageTitle = 'My Profile | BCA Hub Nepal';

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?></title>


    <script>
    try {

        const t =
            localStorage.getItem("bcaHubTheme");

        if (
            t === "dark" ||
            (
                !t &&
                matchMedia(
                    "(prefers-color-scheme: dark)"
                ).matches
            )
        ) {

            document.documentElement
                .setAttribute(
                    "data-theme",
                    "dark"
                );
        }

    } catch (e) {}
    </script>


    <link rel="stylesheet" href="../assets/css/dashboard.css">


    <style>
    .profile-card {
        background: var(--card, #ffffff);
        border-radius: 20px;
        padding: 30px;
        margin-top: 25px;
        border: 1px solid rgba(128, 128, 128, .15);
    }

    .profile-header {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 30px;
    }

    .profile-avatar {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: #111827;
        color: white;
        font-size: 28px;
        font-weight: 800;
    }

    .profile-header h2 {
        margin: 0 0 5px;
    }

    .profile-header p {
        margin: 0;
        opacity: .7;
    }

    .profile-info {
        display: grid;
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .info-box {
        padding: 18px;
        border-radius: 14px;
        border: 1px solid rgba(128, 128, 128, .18);
    }

    .info-box small {
        display: block;
        margin-bottom: 7px;
        opacity: .65;
    }

    .info-box strong {
        font-size: 16px;
    }

    .semester-card {
        margin-top: 25px;
        padding: 25px;
        border-radius: 18px;
        border: 1px solid rgba(128, 128, 128, .18);
    }

    .semester-card h3 {
        margin-top: 0;
    }

    .semester-progress {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin: 20px 0;
    }

    .semester-item {
        min-width: 100px;
        padding: 13px 15px;
        text-align: center;
        border-radius: 12px;
        border: 1px solid rgba(128, 128, 128, .2);
    }

    .semester-item.completed {
        background: rgba(34, 197, 94, .12);
    }

    .semester-item.current {
        background: #111827;
        color: white;
    }

    .semester-item.locked {
        opacity: .45;
    }

    .semester-button {
        border: 0;
        background: #111827;
        color: white;
        padding: 14px 22px;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 700;
        font-size: 15px;
    }

    .semester-button:hover {
        opacity: .88;
    }

    .profile-alert {
        padding: 14px 16px;
        border-radius: 12px;
        margin-top: 20px;
    }

    .profile-alert.success {
        background: rgba(34, 197, 94, .15);
    }

    .profile-alert.error {
        background: rgba(239, 68, 68, .15);
    }

    .warning-box {
        margin: 20px 0;
        padding: 16px;
        border-radius: 12px;
        background: rgba(245, 158, 11, .12);
    }

    html[data-theme="dark"] .profile-card,

    html[data-theme="dark"] .semester-card,

    html[data-theme="dark"] .info-box {

        background: #111827;
        border-color: rgba(255, 255, 255, .1);
    }


    html[data-theme="dark"] .semester-item.current,

    html[data-theme="dark"] .semester-button {

        background: #ffffff;
        color: #111827;
    }


    @media(max-width:700px) {

        .profile-info {
            grid-template-columns: 1fr;
        }

    }
    </style>

</head>


<body>


    <div class="dashboard-layout">


        <!-- SIDEBAR -->

        <aside class="sidebar">

            <a class="dash-brand" href="../index.php">

                <span>B</span>

                <div>
                    <strong>BCA Hub Nepal</strong>
                    <small>Student Portal</small>
                </div>

            </a>


            <nav>

                <a href="dashboard.php">
                    ▦ Dashboard
                </a>

                <a class="active" href="profile.php">
                    👤 My Profile
                </a>

                <a href="saved.php">
                    ♡ Saved Resources
                </a>

                <a href="../notes.php">
                    📘 Notes
                </a>

                <a href="../labsheets.php">
                    💻 Lab Sheets
                </a>

                <a href="../past-questions.php">
                    📝 Past Questions
                </a>

                <a href="../cover-generator.php">
                    📄 Cover Generator
                </a>

                <a href="../gpa-calculator.php">
                    📊 GPA Calculator
                </a>

                <a href="../cgpa-calculator.php">
                    🎓 CGPA Calculator
                </a>

                <a href="../notices.php">
                    📢 Notices
                </a>

            </nav>


            <a class="logout-link" href="../logout.php">
                ↪ Logout
            </a>

        </aside>



        <!-- MAIN CONTENT -->

        <main class="dashboard-main">


            <header class="dashboard-top">

                <div>

                    <small>Student account</small>

                    <h1>My Profile</h1>

                </div>


                <div class="user-chip">

                    <span>
                        <?= strtoupper(
    substr(
        $user['full_name'],
        0,
        1
    )
) ?>
                    </span>

                    <div>

                        <strong>
                            <?= e($user['full_name']) ?>
                        </strong>

                        <small>
                            Semester <?= $currentSemester ?>
                        </small>

                    </div>

                </div>

            </header>



            <?php if ($success): ?>

            <div class="profile-alert success">

                <?= e($success) ?>

            </div>

            <?php endif; ?>


            <?php if ($error): ?>

            <div class="profile-alert error">

                <?= e($error) ?>

            </div>

            <?php endif; ?>



            <section class="profile-card">


                <div class="profile-header">

                    <div class="profile-avatar">

                        <?= strtoupper(
    substr(
        $user['full_name'],
        0,
        1
    )
) ?>

                    </div>


                    <div>

                        <h2>
                            <?= e($user['full_name']) ?>
                        </h2>

                        <p>
                            TU BCA Student
                        </p>

                    </div>

                </div>



                <div class="profile-info">


                    <div class="info-box">

                        <small>Full Name</small>

                        <strong>
                            <?= e($user['full_name']) ?>
                        </strong>

                    </div>



                    <div class="info-box">

                        <small>Email Address</small>

                        <strong>
                            <?= e($user['email']) ?>
                        </strong>

                    </div>



                    <div class="info-box">

                        <small>College</small>

                        <strong>
                            <?= e($user['college']) ?>
                        </strong>

                    </div>



                    <div class="info-box">

                        <small>Student ID</small>

                        <strong>
                            <?= e(
    $user['student_id']
    ?: 'Not provided'
) ?>
                        </strong>

                    </div>


                    <div class="info-box">

                        <small>Current Semester</small>

                        <strong>
                            Semester <?= $currentSemester ?>
                        </strong>

                    </div>


                </div>



                <!-- SEMESTER PROGRESS -->

                <div class="semester-card">

                    <h3>Academic Progress</h3>

                    <p>
                        Your current semester is
                        <strong>
                            Semester <?= $currentSemester ?>
                        </strong>.
                    </p>


                    <div class="semester-progress">


                        <?php for ($i = 1; $i <= 8; $i++): ?>


                        <?php

if ($i < $currentSemester) {

    $class = 'completed';
    $status = '✓ Completed';

} elseif ($i === $currentSemester) {

    $class = 'current';
    $status = 'Current';

} else {

    $class = 'locked';
    $status = 'Locked';

}

?>


                        <div class="semester-item <?= $class ?>">

                            <strong>
                                Semester <?= $i ?>
                            </strong>

                            <br>

                            <small>
                                <?= $status ?>
                            </small>

                        </div>


                        <?php endfor; ?>


                    </div>



                    <?php if ($currentSemester < 8): ?>


                    <div class="warning-box">

                        <strong>Important:</strong>

                        Only change your semester after you
                        have officially moved to the next
                        semester.

                        Once changed, your semester cannot
                        be moved backward from this page.

                    </div>


                    <form method="POST" action="../actions/update-semester.php" onsubmit="
        return confirm(
            'Are you sure you have moved to Semester <?= $currentSemester + 1 ?>?'
        );
    ">

                        <?= csrf_field() ?>


                        <button class="semester-button" type="submit">

                            Move to Semester
                            <?= $currentSemester + 1 ?>

                            →

                        </button>

                    </form>


                    <?php else: ?>


                    <div class="warning-box">

                        🎓 You are currently in Semester 8,
                        the final semester of the BCA program.

                    </div>


                    <?php endif; ?>


                </div>


            </section>


        </main>

    </div>


    <script src="../assets/js/dark-mode.js"></script>

</body>

</html>