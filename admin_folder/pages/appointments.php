<?php

require_once "../auth.php";
require_once "../connect.php";

$result = $mysqli->query("
    SELECT
        appointments.id,
        appointments.patient_id,
        appointments.vaccine,
        appointments.appointment_date,
        appointments.appointment_time,
        appointments.status,

        patients.baby_name,
        patients.guardian,
        patients.phone_number,

        vaccination_records.remarks

    FROM appointments

    INNER JOIN patients
        ON appointments.patient_id = patients.id

    LEFT JOIN vaccination_records
        ON vaccination_records.appointment_id = appointments.id

    ORDER BY
        appointments.appointment_date ASC,
        appointments.appointment_time ASC
");

$appointments = $result->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Appointments | ImmuCare</title>

    <link rel="stylesheet" href="../style.css">

    <style>

        .appointments-container {
            padding: 20px;
            overflow-y: auto;
        }

        .appointments-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .appointments-header h1 {
            font-size: 26px;
            color: #315f68;
        }

        .add-btn {
            background: #58af98;
            color: white;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 10px;
            font-weight: bold;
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
            min-width: 1250px;
        }

        th {
            background: #e8f8f3;
            color: #315f68;
            padding: 13px;
            text-align: left;
            white-space: nowrap;
        }

        td {
            padding: 13px;
            border-bottom: 1px solid #edf2f1;
            color: #55777d;
            vertical-align: top;
        }

        tr:hover {
            background: #f8fcfb;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .pending {
            background: #fff1d8;
            color: #b17b34;
        }

        .approved {
            background: #e4f8ef;
            color: #3f8b74;
        }

        .rejected,
        .cancelled {
            background: #ffe7ec;
            color: #b65369;
        }

        .rescheduled {
            background: #e4f5ff;
            color: #377a99;
        }

        .completed {
            background: #eceff1;
            color: #68777c;
        }

        .action-btn {
            display: inline-block;
            padding: 7px 10px;
            margin: 2px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
        }

        .approve-btn {
            background: #e4f8ef;
            color: #3f8b74;
        }

        .reject-btn {
            background: #ffe7ec;
            color: #b65369;
        }

        .reschedule-btn {
            background: #e4f5ff;
            color: #377a99;
        }

        .complete-btn {
            background: #dff7ef;
            color: #2f8069;
        }

        .remarks-cell {
            max-width: 260px;
            white-space: normal;
            line-height: 1.4;
        }

        .no-remarks {
            color: #9aa9ac;
            font-style: italic;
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

            <a
                href="management.php"
                class="active"
            >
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
                Appointment Management
            </div>

            <div class="profile">
                🔔 👤 Profile
            </div>

        </header>

        <div class="appointments-container">

            <div class="appointments-header">

                <h1>
                    Appointments
                </h1>

                <a
                    href="add_appointment.php"
                    class="add-btn"
                >
                    + Add Appointment
                </a>
                <a href="management.php" class="back-btn">
    ← Back to Management
</a>

            </div>

            <div class="table-wrapper">

                <table>

                    <thead>

                    <tr>

                        <th>ID</th>
                        <th>Baby</th>
                        <th>Guardian</th>
                        <th>Phone</th>
                        <th>Vaccine</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Remarks</th>
                        <th>Actions</th>

                    </tr>

                    </thead>

                    <tbody>

                    <?php if (count($appointments) > 0): ?>

                        <?php foreach ($appointments as $appointment): ?>

                            <?php

                            $statusClass = strtolower(
                                str_replace(
                                    " ",
                                    "-",
                                    $appointment["status"]
                                )
                            );

                            ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($appointment["id"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($appointment["baby_name"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($appointment["guardian"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($appointment["phone_number"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($appointment["vaccine"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($appointment["appointment_date"]) ?>
                                </td>

                                <td>
                                    <?= date(
                                        "g:i A",
                                        strtotime($appointment["appointment_time"])
                                    ) ?>
                                </td>

                                <td>

                                    <span class="status-badge <?= $statusClass ?>">

                                        <?= htmlspecialchars($appointment["status"]) ?>

                                    </span>

                                </td>

                                <td class="remarks-cell">

                                    <?php if (!empty($appointment["remarks"])): ?>

                                        <?= htmlspecialchars($appointment["remarks"]) ?>

                                    <?php else: ?>

                                        <span class="no-remarks">
                                            No remarks
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <?php if ($appointment["status"] === "Pending"): ?>

                                        <a
                                            href="../backend/update_appointment_status.php?id=<?= $appointment["id"] ?>&status=Approved"
                                            class="action-btn approve-btn"
                                        >
                                            Approve
                                        </a>

                                        <a
                                            href="../backend/update_appointment_status.php?id=<?= $appointment["id"] ?>&status=Rejected"
                                            class="action-btn reject-btn"
                                        >
                                            Reject
                                        </a>

                                    <?php endif; ?>


                                    <?php if (
                                        $appointment["status"] === "Approved" ||
                                        $appointment["status"] === "Rescheduled"
                                    ): ?>

                                        <a
                                            href="complete_appointment.php?id=<?= $appointment["id"] ?>"
                                            class="action-btn complete-btn"
                                        >
                                            Complete
                                        </a>

                                    <?php endif; ?>


                                    <?php if (
                                        $appointment["status"] !== "Completed" &&
                                        $appointment["status"] !== "Rejected" &&
                                        $appointment["status"] !== "Cancelled"
                                    ): ?>

                                        <a
                                            href="reschedule_appointment.php?id=<?= $appointment["id"] ?>"
                                            class="action-btn reschedule-btn"
                                        >
                                            Reschedule
                                        </a>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="10">
                                No appointments found.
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