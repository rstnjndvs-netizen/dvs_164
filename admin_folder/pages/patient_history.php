<?php

require_once "../connect.php";

if (!isset($_GET["id"])) {
    header("Location: records.php");
    exit;
}

$patient_id = (int) $_GET["id"];


/* GET PATIENT */

$stmt = $mysqli->prepare("
    SELECT *
    FROM patients
    WHERE id = ?
");

$stmt->bind_param("i", $patient_id);
$stmt->execute();

$result = $stmt->get_result();
$patient = $result->fetch_assoc();

if (!$patient) {
    die("Patient not found.");
}


/* GET VACCINATION HISTORY */

$stmt = $mysqli->prepare("
    SELECT
        id,
        vaccine,
        date_given,
        remarks,
        created_at
    FROM vaccination_records
    WHERE patient_id = ?
    ORDER BY date_given DESC
");

$stmt->bind_param("i", $patient_id);
$stmt->execute();

$result = $stmt->get_result();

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

    <title>
        Vaccination History | ImmuCare
    </title>

    <link rel="stylesheet" href="../style.css">

    <style>

        .history-container {
            padding: 20px;
            overflow-y: auto;
        }

        .patient-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(70,110,110,0.08);
        }

        .patient-card h1 {
            color: #315f68;
            margin-bottom: 10px;
        }

        .patient-card p {
            margin-bottom: 6px;
            color: #55777d;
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

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background: #58af98;
            color: white;
            padding: 10px 16px;
            border-radius: 9px;
            font-weight: bold;
        }

        .empty-message {
            padding: 20px;
            text-align: center;
            color: #80969a;
        }

        .remarks-cell {
            max-width: 300px;
            white-space: normal;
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

            <a
                href="records.php"
                class="active"
            >
                Records
            </a>

            <a href="management.php">
                Management
            </a>

            <a href="monitoring.php">
                Monitoring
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


            <div class="patient-card">

                <h1>
                    <?= htmlspecialchars($patient["baby_name"]) ?>
                </h1>

                <p>
                    <strong>Birthday:</strong>
                    <?= htmlspecialchars($patient["birthday"]) ?>
                </p>

                <p>
                    <strong>Age:</strong>
                    <?= htmlspecialchars($patient["age"]) ?>
                </p>

                <p>
                    <strong>Guardian:</strong>
                    <?= htmlspecialchars($patient["guardian"]) ?>
                </p>

                <p>
                    <strong>Relationship:</strong>
                    <?= htmlspecialchars($patient["relationship"]) ?>
                </p>

                <p>
                    <strong>Phone:</strong>
                    <?= htmlspecialchars($patient["phone_number"]) ?>
                </p>

            </div>


            <div class="table-wrapper">

                <h2>
                    Vaccination History
                </h2>

                <br>

                <table>

                    <thead>

                    <tr>
                        <th>ID</th>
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
                                    <?= htmlspecialchars($record["vaccine"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($record["date_given"]) ?>
                                </td>

                                <td class="remarks-cell">

                                    <?php if (!empty($record["remarks"])): ?>

                                        <?= htmlspecialchars($record["remarks"]) ?>

                                    <?php else: ?>

                                        No remarks

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="4">

                                <div class="empty-message">
                                    No vaccination history for this patient yet.
                                </div>

                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>


            <a
                href="records.php"
                class="back-btn"
            >
                ← Back to Patient Records
            </a>


        </div>

    </main>

</div>

</body>

</html>