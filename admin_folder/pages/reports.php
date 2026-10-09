<?php

require_once "../auth.php";
require_once "../connect.php";


/* TOTAL PATIENTS */

$result = $mysqli->query("
    SELECT COUNT(*) AS total
    FROM patients
");

$totalPatients = $result->fetch_assoc()["total"];


/* VACCINATIONS THIS MONTH */

$result = $mysqli->query("
    SELECT COUNT(*) AS total
    FROM vaccination_records
    WHERE YEAR(date_given) = YEAR(CURDATE())
      AND MONTH(date_given) = MONTH(CURDATE())
");

$vaccinationsThisMonth = $result->fetch_assoc()["total"];


/* COMPLETED APPOINTMENTS */

$result = $mysqli->query("
    SELECT COUNT(*) AS total
    FROM appointments
    WHERE status = 'Completed'
");

$completedAppointments = $result->fetch_assoc()["total"];


/* OVERDUE PATIENTS */

$result = $mysqli->query("
    SELECT COUNT(*) AS total
    FROM patients
    WHERE next_visit IS NOT NULL
      AND next_visit < CURDATE()
      AND status != 'Completed'
");

$overduePatients = $result->fetch_assoc()["total"];


/* VACCINE USAGE */

$result = $mysqli->query("
    SELECT
        vaccine,
        COUNT(*) AS total_given

    FROM vaccination_records

    GROUP BY vaccine

    ORDER BY total_given DESC
");

$vaccineUsage = $result->fetch_all(MYSQLI_ASSOC);


/* FIND HIGHEST VALUE FOR BAR WIDTH */

$maxUsage = 1;

foreach ($vaccineUsage as $usage) {

    if ((int) $usage["total_given"] > $maxUsage) {
        $maxUsage = (int) $usage["total_given"];
    }

}


/* RECENT VACCINATION RECORDS */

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

    ORDER BY
        vaccination_records.date_given DESC,
        vaccination_records.id DESC

    LIMIT 10
");

$recentVaccinations =
    $result->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Reports | ImmuCare</title>

    <link rel="stylesheet" href="../style.css">

    <style>

        .reports-container {
            padding: 20px;
            overflow-y: auto;
        }

        .reports-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .reports-header h1 {
            color: #315f68;
            font-size: 26px;
        }

        .download-btn {
            text-decoration: none;
            background: #58af98;
            color: white;
            padding: 11px 18px;
            border-radius: 10px;
            font-weight: bold;
        }

        .download-btn:hover {
            background: #489b86;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(70,110,110,0.08);
        }

        .summary-number {
            font-size: 30px;
            font-weight: bold;
            color: #40977f;
            margin-bottom: 7px;
        }

        .summary-label {
            font-size: 13px;
            color: #637f80;
        }

        .report-section {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(70,110,110,0.08);
        }

        .report-section h2 {
            color: #315f68;
            margin-bottom: 20px;
        }


        /* BAR GRAPH */

        .bar-item {
            margin-bottom: 18px;
        }

        .bar-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
            color: #55777d;
            font-size: 14px;
        }

        .bar-background {
            width: 100%;
            height: 24px;
            background: #edf3f1;
            border-radius: 12px;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            background: #58af98;
            border-radius: 12px;
            min-width: 4px;
        }


        /* TABLE */

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #e8f8f3;
            color: #315f68;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #edf2f1;
            color: #55777d;
        }

        .no-data {
            text-align: center;
            color: #8ba0a4;
            padding: 20px;
        }


        @media (max-width: 900px) {

            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }

        }

        @media (max-width: 600px) {

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .reports-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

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

            <a href="announcements.php">
                Announcements
            </a>

            <a
                href="reports.php"
                class="active"
            >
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
                Reports
            </div>

            <div class="profile">
                🔔 👤 Profile
            </div>

        </header>


        <div class="reports-container">


            <div class="reports-header">

                <div>

                    <h1>
                        Immunization Reports
                    </h1>

                    <p>
                        Summary of vaccination and patient activity.
                    </p>

                </div>


                <a
                    href="../backend/export_report.php"
                    class="download-btn"
                >
                    Download Report
                </a>

            </div>


            <!-- SUMMARY -->

            <div class="summary-grid">


                <div class="summary-card">

                    <div class="summary-number">
                        <?= $totalPatients ?>
                    </div>

                    <div class="summary-label">
                        Registered Infants
                    </div>

                </div>


                <div class="summary-card">

                    <div class="summary-number">
                        <?= $vaccinationsThisMonth ?>
                    </div>

                    <div class="summary-label">
                        Vaccinations This Month
                    </div>

                </div>


                <div class="summary-card">

                    <div class="summary-number">
                        <?= $completedAppointments ?>
                    </div>

                    <div class="summary-label">
                        Completed Appointments
                    </div>

                </div>


                <div class="summary-card">

                    <div class="summary-number">
                        <?= $overduePatients ?>
                    </div>

                    <div class="summary-label">
                        Overdue Patients
                    </div>

                </div>


            </div>



            <!-- BAR GRAPH -->

            <div class="report-section">

                <h2>
                    Vaccinations by Vaccine
                </h2>


                <?php if (count($vaccineUsage) > 0): ?>


                    <?php foreach ($vaccineUsage as $usage): ?>


                        <?php

                        $percentage =
                            ((int) $usage["total_given"] / $maxUsage)
                            * 100;

                        ?>


                        <div class="bar-item">

                            <div class="bar-label">

                                <span>

                                    <?= htmlspecialchars(
                                        $usage["vaccine"]
                                    ) ?>

                                </span>

                                <strong>

                                    <?= htmlspecialchars(
                                        $usage["total_given"]
                                    ) ?>

                                </strong>

                            </div>


                            <div class="bar-background">

                                <div
                                    class="bar-fill"
                                    style="width: <?= $percentage ?>%;"
                                ></div>

                            </div>

                        </div>


                    <?php endforeach; ?>


                <?php else: ?>

                    <div class="no-data">
                        No vaccination data available yet.
                    </div>

                <?php endif; ?>


            </div>



            <!-- VACCINE USAGE TABLE -->

            <div class="report-section">

                <h2>
                    Vaccine Usage Summary
                </h2>

                <table>

                    <thead>

                    <tr>

                        <th>
                            Vaccine
                        </th>

                        <th>
                            Total Given
                        </th>

                    </tr>

                    </thead>


                    <tbody>


                    <?php if (count($vaccineUsage) > 0): ?>


                        <?php foreach ($vaccineUsage as $usage): ?>


                            <tr>

                                <td>

                                    <?= htmlspecialchars(
                                        $usage["vaccine"]
                                    ) ?>

                                </td>

                                <td>

                                    <?= htmlspecialchars(
                                        $usage["total_given"]
                                    ) ?>

                                </td>

                            </tr>


                        <?php endforeach; ?>


                    <?php else: ?>


                        <tr>

                            <td
                                colspan="2"
                                class="no-data"
                            >
                                No data available.
                            </td>

                        </tr>


                    <?php endif; ?>


                    </tbody>

                </table>

            </div>



            <!-- RECENT RECORDS -->

            <div class="report-section">

                <h2>
                    Recent Vaccination Records
                </h2>

                <table>

                    <thead>

                    <tr>

                        <th>ID</th>
                        <th>Patient</th>
                        <th>Vaccine</th>
                        <th>Date Given</th>
                        <th>Remarks</th>

                    </tr>

                    </thead>


                    <tbody>


                    <?php if (count($recentVaccinations) > 0): ?>


                        <?php foreach (
                            $recentVaccinations as $record
                        ): ?>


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

                                    <?= date(
                                        "F j, Y",
                                        strtotime($record["date_given"])
                                    ) ?>

                                </td>

                                <td>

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

                            <td
                                colspan="5"
                                class="no-data"
                            >
                                No vaccination records available.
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