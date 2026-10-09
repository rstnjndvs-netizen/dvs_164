<?php

require_once "../auth.php";
require_once "../connect.php";

$result = $mysqli->query("
    SELECT *
    FROM vaccines
    ORDER BY id ASC
");

$vaccines = $result->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Vaccines | ImmuCare</title>

    <link rel="stylesheet" href="../style.css">

    <style>

        .vaccines-container {
            padding: 20px;
            overflow-y: auto;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 18px;
            text-decoration: none;
            color: #315f68;
            font-weight: bold;
            background: #e8f8f3;
            padding: 9px 14px;
            border-radius: 9px;
        }

        .back-btn:hover {
            background: #d9f1ea;
        }

        .vaccines-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .vaccines-header h1 {
            font-size: 26px;
            color: #315f68;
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
            min-width: 1000px;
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

        .available {
            background: #e4f8ef;
            color: #3f8b74;
        }

        .low-stock {
            background: #fff1d8;
            color: #b17b34;
        }

        .out-of-stock {
            background: #ffe7ec;
            color: #b65369;
        }

        .expired {
            background: #eceff1;
            color: #68777c;
        }

        .edit-btn {
            display: inline-block;
            text-decoration: none;
            padding: 7px 12px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            background: #e4f5ff;
            color: #377a99;
        }

        .edit-btn:hover {
            background: #d6effd;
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
                Vaccination Management
            </div>

            <div class="profile">
                🔔 👤 Profile
            </div>

        </header>


        <div class="vaccines-container">

            <a
                href="management.php"
                class="back-btn"
            >
                ← Back to Management
            </a>


            <div class="vaccines-header">

                <h1>
                    Vaccine Inventory
                </h1>

            </div>


            <div class="table-wrapper">

                <table>

                    <thead>

                    <tr>

                        <th>ID</th>
                        <th>Vaccine Name</th>
                        <th>Dose</th>
                        <th>Recommended Age</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Action</th>

                    </tr>

                    </thead>

                    <tbody>

                    <?php if (count($vaccines) > 0): ?>

                        <?php foreach ($vaccines as $vaccine): ?>

                            <?php

                            $statusClass = "";

                            switch ($vaccine["status"]) {

                                case "Available":
                                    $statusClass = "available";
                                    break;

                                case "Low Stock":
                                    $statusClass = "low-stock";
                                    break;

                                case "Out of Stock":
                                    $statusClass = "out-of-stock";
                                    break;

                                case "Expired":
                                    $statusClass = "expired";
                                    break;

                                default:
                                    $statusClass = "";
                                    break;
                            }

                            ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($vaccine["id"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($vaccine["vaccine_name"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($vaccine["dose"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($vaccine["recommended_age"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($vaccine["description"]) ?>
                                </td>

                                <td>

                                    <span class="status-badge <?= $statusClass ?>">

                                        <?= htmlspecialchars($vaccine["status"]) ?>

                                    </span>

                                </td>

                                <td>

                                    <a
                                        href="edit_vaccine.php?id=<?= $vaccine["id"] ?>"
                                        class="edit-btn"
                                    >
                                        Edit Status
                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="7">
                                No vaccines found.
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