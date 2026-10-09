<?php

require_once "../connect.php";

$result = $mysqli->query("
    SELECT
        vaccination_records.id,
        patients.baby_name,
        vaccination_records.vaccine,
        vaccination_records.date_given,
        vaccination_records.remarks

    FROM vaccination_records

    INNER JOIN patients
        ON vaccination_records.patient_id = patients.id

    ORDER BY vaccination_records.date_given DESC
");

$records = $result->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Vaccination History | ImmuCare</title>

    <link rel="stylesheet" href="../style.css">

    <style>

        .history-container {
            padding: 20px;
            overflow-y: auto;
        }

        .table-wrapper {
            background: white;
            padding: 20px;
            border-radius: 15px;
            overflow-x: auto;
            box-shadow: 0 4px 12px rgba(70,110,110,0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #e8f8f3;
            color: #315f68;
            padding: 13px;
            text-align: left;
        }

        td {
            padding: 13px;
            border-bottom: 1px solid #edf2f1;
            color: #55777d;
        }

    </style>

</head>

<body>

<div class="dashboard">

    <aside class="sidebar">

        <div class="logo">

            <img
                src="../images/logo.png"
                alt="ImmuCare"
                width="150"
            >

        </div>

        <nav>

            <a href="../index.php">
                Dashboard
            </a>

            <a href="records.php">
                Records
            </a>

            <a href="management.php">
                Management
            </a>

            <a href="monitoring.php">
                Monitoring
            </a>

            <a href="vaccination_history.php" class="active">
                Vaccination History
            </a>

            <a href="announcements.php">
                Announcements
            </a>

            <a href="reports.php">
                Reports
            </a>

            <a href="settings.php">
                Settings
            </a>

        </nav>

    </aside>

    <main class="main">

        <header class="topbar">

            <div class="welcome-admin">
                Vaccination History
            </div>

            <div class="profile">
                🔔 👤 Profile
            </div>

        </header>

        <div class="history-container">

            <h1>
                Vaccination History
            </h1>

            <br>

            <div class="table-wrapper">

                <table>

                    <thead>

                    <tr>

                        <th>ID</th>
                        <th>Baby</th>
                        <th>Vaccine</th>
                        <th>Date Given</th>
                        <th>Remarks</th>

                    </tr>

                    </thead>

                    <tbody>

                    <?php if (count($records) > 0): ?>

                        <?php foreach ($records as $record): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($record["id"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($record["baby_name"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($record["vaccine"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($record["date_given"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($record["remarks"] ?? "") ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="5">
                                No vaccination records yet.
                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

</body>

</html>