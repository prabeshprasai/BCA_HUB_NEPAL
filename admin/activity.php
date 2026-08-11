<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/admin-auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$logs = $pdo
    ->query(
        "
        SELECT
            a.*,
            u.full_name
        FROM activity_logs a
        LEFT JOIN users u
            ON u.id = a.admin_id
        ORDER BY a.created_at DESC
        LIMIT 200
        "
    )
    ->fetchAll();

?>

<!doctype html>

<html>

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width">

    <title>
        Activity Log
    </title>


    <script>
    const savedTheme =
        localStorage.getItem(
            "bcaHubTheme"
        );

    if (
        savedTheme === "dark"
    ) {

        document
            .documentElement
            .setAttribute(
                "data-theme",
                "dark"
            );

    }
    </script>


    <link rel="stylesheet" href="../assets/css/dashboard.css?v=10">

</head>


<body>


    <main class="dashboard-main">


        <a href="dashboard.php">

            ← Dashboard

        </a>


        <section class="dashboard-section">


            <h1>
                Admin Activity Log
            </h1>


            <div class="dashboard-table">


                <?php foreach ($logs as $l): ?>


                <div class="table-row">


                    <div class="table-main">


                        <strong>

                            <?= e($l['action']) ?>

                        </strong>


                        <small>

                            <?= e(
                                $l['full_name']
                                ?? 'System'
                            ) ?>

                            ·

                            <?= e(
                                $l['details']
                            ) ?>

                            ·

                            <?= e(
                                $l['ip_address']
                            ) ?>

                        </small>


                    </div>


                    <span>

                        <?= e(
                            $l['created_at']
                        ) ?>

                    </span>


                </div>


                <?php endforeach; ?>


            </div>


        </section>


    </main>


</body>

</html>