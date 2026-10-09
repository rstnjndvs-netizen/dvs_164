<?php

require_once "../auth.php";
require_once "../connect.php";


/* =========================
   PENDING APPOINTMENTS
========================= */

$result = $mysqli->query("
    SELECT
        appointments.id,
        appointments.appointment_date,
        appointments.appointment_time,
        appointments.vaccine,
        patients.baby_name

    FROM appointments

    INNER JOIN patients
        ON appointments.patient_id = patients.id

    WHERE appointments.status = 'Pending'

    ORDER BY
        appointments.appointment_date ASC,
        appointments.appointment_time ASC
");

$pendingAppointments =
    $result->fetch_all(MYSQLI_ASSOC);


/* =========================
   OVERDUE PATIENTS
========================= */

$result = $mysqli->query("
    SELECT
        id,
        baby_name,
        next_vaccine,
        next_visit

    FROM patients

    WHERE next_visit IS NOT NULL
      AND next_visit < CURDATE()
      AND status != 'Completed'

    ORDER BY next_visit ASC
");

$overduePatients =
    $result->fetch_all(MYSQLI_ASSOC);


/* =========================
   VACCINE WARNINGS
========================= */

$result = $mysqli->query("
    SELECT
        id,
        vaccine_name,
        dose,
        status

    FROM vaccines

    WHERE status IN (
        'Low Stock',
        'Out of Stock',
        'Expired'
    )

    ORDER BY vaccine_name ASC
");

$vaccineWarnings =
    $result->fetch_all(MYSQLI_ASSOC);


/* =========================
   OPEN FEEDBACK
========================= */

$result = $mysqli->query("
    SELECT
        id,
        user_name,
        subject,
        date_submitted

    FROM feedback

    WHERE status = 'Open'

    ORDER BY date_submitted DESC
");

$openFeedback =
    $result->fetch_all(MYSQLI_ASSOC);


/* TOTAL */

$notificationCount =
    count($pendingAppointments) +
    count($overduePatients) +
    count($vaccineWarnings) +
    count($openFeedback);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Notifications | ImmuCare</title>

    <link rel="stylesheet" href="../style.css">

    <style>

        .notifications-container {
            padding: 20px;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #315f68;
            font-weight: bold;
        }

        .notification-section {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 18px;

            box-shadow:
                0 4px 12px
                rgba(70,110,110,0.08);
        }

        .notification-section h2 {
            color: #315f68;
            margin-bottom: 15px;
        }

        .notification-item {
            border-bottom: 1px solid #edf2f1;
            padding: 12px 0;
            color: #55777d;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-link {
            display: inline-block;
            margin-top: 8px;
            color: #3f8b74;
            font-weight: bold;
            text-decoration: none;
        }

        .notification-count {
            display: inline-block;
            margin-left: 8px;
            background: #ffe7ec;
            color: #b65369;
            padding: 4px 8px;
            border-radius: 15px;
            font-size: 12px;
        }

        .empty-message {
            color: #80969a;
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

                Notifications

                <?php if ($notificationCount > 0): ?>

                    <span class="notification-count">
                        <?= $notificationCount ?>
                    </span>

                <?php endif; ?>

            </div>


            <div class="profile">

                <a
                    href="notifications.php"
                    class="profile-link"
                >
                    🔔 Notifications
                </a>

                <a
                    href="profile.php"
                    class="profile-link"
                >
                    👤
                    <?= htmlspecialchars($_SESSION["full_name"]) ?>
                </a>

            </div>

        </header>


        <div class="notifications-container">

            <a
                href="../index.php"
                class="back-btn"
            >
                ← Back to Dashboard
            </a>



            <!-- PENDING APPOINTMENTS -->

            <div class="notification-section">

                <h2>
                    Pending Appointments
                    (<?= count($pendingAppointments) ?>)
                </h2>

                <?php if (count($pendingAppointments) > 0): ?>

                    <?php foreach ($pendingAppointments as $item): ?>

                        <div class="notification-item">

                            <strong>
                                <?= htmlspecialchars($item["baby_name"]) ?>
                            </strong>

                            <br>

                            <?= htmlspecialchars($item["vaccine"]) ?>

                            <br>

                            <?= date(
                                "F j, Y",
                                strtotime($item["appointment_date"])
                            ) ?>

                            at

                            <?= date(
                                "g:i A",
                                strtotime($item["appointment_time"])
                            ) ?>

                        </div>

                    <?php endforeach; ?>


                    <a
                        href="appointments.php"
                        class="notification-link"
                    >
                        View Appointments →
                    </a>

                <?php else: ?>

                    <p class="empty-message">
                        No pending appointments.
                    </p>

                <?php endif; ?>

            </div>



            <!-- OVERDUE -->

            <div class="notification-section">

                <h2>
                    Overdue Vaccinations
                    (<?= count($overduePatients) ?>)
                </h2>

                <?php if (count($overduePatients) > 0): ?>

                    <?php foreach ($overduePatients as $item): ?>

                        <div class="notification-item">

                            <strong>
                                <?= htmlspecialchars($item["baby_name"]) ?>
                            </strong>

                            <br>

                            <?= htmlspecialchars($item["next_vaccine"]) ?>

                            <br>

                            Due:

                            <?= date(
                                "F j, Y",
                                strtotime($item["next_visit"])
                            ) ?>

                        </div>

                    <?php endforeach; ?>


                    <a
                        href="monitoring.php"
                        class="notification-link"
                    >
                        View Monitoring →
                    </a>

                <?php else: ?>

                    <p class="empty-message">
                        No overdue vaccinations.
                    </p>

                <?php endif; ?>

            </div>



            <!-- VACCINE WARNINGS -->

            <div class="notification-section">

                <h2>
                    Vaccine Inventory Alerts
                    (<?= count($vaccineWarnings) ?>)
                </h2>

                <?php if (count($vaccineWarnings) > 0): ?>

                    <?php foreach ($vaccineWarnings as $item): ?>

                        <div class="notification-item">

                            <strong>
                                <?= htmlspecialchars($item["vaccine_name"]) ?>
                            </strong>

                            -

                            <?= htmlspecialchars($item["dose"]) ?>

                            <br>

                            Status:

                            <?= htmlspecialchars($item["status"]) ?>

                        </div>

                    <?php endforeach; ?>


                    <a
                        href="vaccines.php"
                        class="notification-link"
                    >
                        View Vaccine Inventory →
                    </a>

                <?php else: ?>

                    <p class="empty-message">
                        No vaccine inventory alerts.
                    </p>

                <?php endif; ?>

            </div>



            <!-- FEEDBACK -->

            <div class="notification-section">

                <h2>
                    Open User Feedback
                    (<?= count($openFeedback) ?>)
                </h2>

                <?php if (count($openFeedback) > 0): ?>

                    <?php foreach ($openFeedback as $item): ?>

                        <div class="notification-item">

                            <strong>
                                <?= htmlspecialchars($item["subject"]) ?>
                            </strong>

                            <br>

                            From:

                            <?= htmlspecialchars($item["user_name"]) ?>

                            <br>

                            <?= date(
                                "F j, Y g:i A",
                                strtotime($item["date_submitted"])
                            ) ?>

                        </div>

                    <?php endforeach; ?>


                    <a
                        href="feedback.php"
                        class="notification-link"
                    >
                        View Feedback →
                    </a>

                <?php else: ?>

                    <p class="empty-message">
                        No open feedback.
                    </p>

                <?php endif; ?>

            </div>


        </div>

    </main>

</div>

</body>

</html>