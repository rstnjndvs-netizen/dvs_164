<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Announcements | ImmuCare</title>

    <link rel="stylesheet" href="../style.css">

    <style>

        .announcement-container {
            padding: 20px;
            overflow-y: auto;
        }

        .announcement-header {
            display: flex;
            justify-content: space-between;
            align-items: center;

            margin-bottom: 20px;
        }

        .announcement-header h1 {
            font-size: 26px;
            color: #315f68;
        }

        .add-announcement-btn {
            text-decoration: none;

            background: #58af98;
            color: white;

            padding: 11px 18px;

            border-radius: 10px;

            font-weight: bold;

            transition: 0.2s ease;
        }

        .add-announcement-btn:hover {
            background: #459d86;
        }

        .announcement-grid {
            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 18px;
        }

        .announcement-card {
            background: white;

            border-radius: 16px;

            padding: 20px;

            box-shadow:
                0 4px 12px
                rgba(70, 110, 110, 0.08);
        }

        .announcement-card h2 {
            font-size: 19px;
            color: #315f68;

            margin-bottom: 8px;
        }

        .announcement-message {
            font-size: 14px;
            color: #637f80;

            line-height: 1.5;

            margin-bottom: 15px;
        }

        .announcement-info {
            display: flex;
            justify-content: space-between;
            align-items: center;

            margin-bottom: 15px;

            font-size: 12px;
            color: #80969a;
        }

        .status-badge {
            display: inline-block;

            padding: 6px 10px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: bold;
        }

        .published {
            background: #e4f8ef;
            color: #3f8b74;
        }

        .draft {
            background: #fff1d8;
            color: #b17b34;
        }

        .archived {
            background: #eceff1;
            color: #68777c;
        }

        .announcement-actions {
            display: flex;
            gap: 8px;
        }

        .edit-btn,
        .delete-btn {
            text-decoration: none;

            padding: 8px 12px;

            border-radius: 8px;

            font-size: 13px;
            font-weight: bold;
        }

        .edit-btn {
            background: #e4f5ff;
            color: #377a99;
        }

        .delete-btn {
            background: #ffe7ec;
            color: #b65369;
        }

        .empty-message {
            background: white;

            border-radius: 15px;

            padding: 30px;

            text-align: center;

            color: #80969a;
        }

        @media (max-width: 800px) {

            .announcement-grid {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->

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

            <a
                href="announcements.php"
                class="active"
            >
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


    <!-- MAIN -->

    <main class="main">

        <header class="topbar">

            <div class="welcome-admin">
                Announcements
            </div>

            <div class="profile">
                🔔 👤 Profile
            </div>

        </header>


        <div class="announcement-container">


            <!-- PAGE HEADER -->

            <div class="announcement-header">

                <h1>
                    Manage Announcements
                </h1>

                <a
                    href="add-announcement.php"
                    class="add-announcement-btn"
                >
                    + Set Announcement
                </a>

            </div>


            <!-- ANNOUNCEMENT LIST -->

            <div class="announcement-grid">


                <!-- SAMPLE ANNOUNCEMENT 1 -->

                <div class="announcement-card">

                    <h2>
                        Immunization Schedule Reminder
                    </h2>

                    <p class="announcement-message">

                        Parents and guardians are reminded to check
                        their child's upcoming vaccination schedule.

                    </p>

                    <div class="announcement-info">

                        <span>
                            October 3, 2026
                        </span>

                        <span class="status-badge published">
                            Published
                        </span>

                    </div>

                    <div class="announcement-actions">

                        <a
                            href="edit-announcement.php?id=1"
                            class="edit-btn"
                        >
                            Edit
                        </a>

                        <a
                            href="#"
                            class="delete-btn"
                            onclick="
                                alert(
                                    'Delete functionality will be added later.'
                                );
                                return false;
                            "
                        >
                            Remove
                        </a>

                    </div>

                </div>


                <!-- SAMPLE ANNOUNCEMENT 2 -->

                <div class="announcement-card">

                    <h2>
                        Health Center Schedule
                    </h2>

                    <p class="announcement-message">

                        Please check the health center schedule
                        before visiting for immunization services.

                    </p>

                    <div class="announcement-info">

                        <span>
                            October 5, 2026
                        </span>

                        <span class="status-badge draft">
                            Draft
                        </span>

                    </div>

                    <div class="announcement-actions">

                        <a
                            href="edit-announcement.php?id=2"
                            class="edit-btn"
                        >
                            Edit
                        </a>

                        <a
                            href="#"
                            class="delete-btn"
                            onclick="
                                alert(
                                    'Delete functionality will be added later.'
                                );
                                return false;
                            "
                        >
                            Remove
                        </a>

                    </div>

                </div>


            </div>

        </div>

    </main>

</div>

</body>

</html>