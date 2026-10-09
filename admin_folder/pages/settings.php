<?php

require_once "../auth.php";
require_once "../connect.php";


/* =========================
   STAFF COUNT
========================= */

$result = $mysqli->query("
    SELECT COUNT(*) AS total
    FROM users
    WHERE status = 'Active'
");

$activeStaff = $result->fetch_assoc()["total"];


/* =========================
   OPEN FEEDBACK COUNT
========================= */

$result = $mysqli->query("
    SELECT COUNT(*) AS total
    FROM feedback
    WHERE status = 'Open'
");

$openFeedback = $result->fetch_assoc()["total"];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Settings | ImmuCare</title>

    <link rel="stylesheet" href="../style.css">

    <style>

        .settings-container {
            padding: 20px;
        }

        .settings-header {
            margin-bottom: 25px;
        }

        .settings-header h1 {
            color: #315f68;
            font-size: 26px;
        }

        .settings-header p {
            color: #789297;
            margin-top: 5px;
        }

        .settings-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .settings-card {
            background: white;
            padding: 25px;
            border-radius: 16px;

            box-shadow:
                0 4px 12px
                rgba(70,110,110,0.08);
        }

        .settings-card h2 {
            color: #315f68;
            margin-bottom: 10px;
        }

        .settings-card p {
            color: #637f80;
            margin-bottom: 18px;
            line-height: 1.5;
        }

        .settings-number {
            font-size: 32px;
            font-weight: bold;
            color: #40977f;
            margin-bottom: 10px;
        }

        .settings-btn {
            display: inline-block;
            text-decoration: none;

            background: #58af98;
            color: white;

            border: none;

            padding: 10px 16px;

            border-radius: 9px;

            font-weight: bold;

            cursor: pointer;
        }

        .settings-btn:hover {
            background: #489b86;
        }

        .theme-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .theme-btn {
            padding: 10px 16px;
            border: 1px solid #dcebea;
            border-radius: 9px;
            background: #f5fbf9;
            color: #315f68;
            cursor: pointer;
            font-weight: bold;
        }

        @media (max-width: 800px) {

            .settings-grid {
                grid-template-columns: 1fr;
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

            <a href="reports.php">
                Reports
            </a>

            <a
                href="settings.php"
                class="active"
            >
                Settings
            </a>

        </nav>

    </aside>


    <main class="main">

        <header class="topbar">

            <div class="welcome-admin">
                Settings
            </div>

            <div class="profile">
                🔔 👤 Profile
            </div>

        </header>


        <div class="settings-container">

            <div class="settings-header">

                <h1>
                    System Settings
                </h1>

                <p>
                    Manage appearance, staff accounts and feedback.
                </p>

            </div>


            <div class="settings-grid">


                <!-- THEME -->

                <div class="settings-card">

                    <h2>
                        Appearance
                    </h2>

                    <p>
                        Choose how ImmuCare appears on this device.
                    </p>

                    <div class="theme-buttons">

                        <button
                            type="button"
                            class="theme-btn"
                            onclick="setTheme('light')"
                        >
                            ☀️ Light Mode
                        </button>

                        <button
                            type="button"
                            class="theme-btn"
                            onclick="setTheme('dark')"
                        >
                            🌙 Dark Mode
                        </button>

                    </div>

                </div>


                <!-- STAFF -->

                <div class="settings-card">

                    <h2>
                        Staff Accounts
                    </h2>

                    <div class="settings-number">
                        <?= (int) $activeStaff ?>
                    </div>

                    <p>
                        Manage administrators and receptionists
                        who can use ImmuCare.
                    </p>

                    <a
                        href="staff.php"
                        class="settings-btn"
                    >
                        Manage Staff
                    </a>

                </div>


                <!-- FEEDBACK -->

                <div class="settings-card">

                    <h2>
                        User Feedback
                    </h2>

                    <div class="settings-number">
                        <?= (int) $openFeedback ?>
                    </div>

                    <p>
                        View feedback submitted by users and mark
                        concerns as resolved.
                    </p>

                    <a
                        href="feedback.php"
                        class="settings-btn"
                    >
                        View Feedback
                    </a>

                </div>


                <!-- SYSTEM -->

                <div class="settings-card">

                    <h2>
                        System Information
                    </h2>

                    <p>
                        <strong>System:</strong>
                        ImmuCare
                    </p>

                    <p>
                        <strong>Facility:</strong>
                        Rural Health Unit
                    </p>

                    <p>
                        <strong>Location:</strong>
                        Tagbina, Surigao del Sur
                    </p>

                </div>


            </div>

        </div>

    </main>

</div>


<script>

function setTheme(theme) {

    localStorage.setItem(
        "immucare-theme",
        theme
    );

    if (theme === "dark") {

        document.body.classList.add(
            "dark-mode"
        );

    } else {

        document.body.classList.remove(
            "dark-mode"
        );

    }

}

if (
    localStorage.getItem("immucare-theme") === "dark"
) {

    document.body.classList.add(
        "dark-mode"
    );

}

</script>


</body>

</html>