<?php

require_once "../connect.php";

$result = $mysqli->query("
    SELECT
        id,
        full_name,
        username,
        role,
        status,
        created_at
    FROM users
    ORDER BY full_name ASC
");

$staff = $result->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Staff | ImmuCare</title>

    <link rel="stylesheet" href="../style.css">

    <style>

        .staff-container {
            padding: 20px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .page-header h1 {
            color: #315f68;
        }

        .add-btn {
            text-decoration: none;
            background: #58af98;
            color: white;
            padding: 10px 16px;
            border-radius: 9px;
            font-weight: bold;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 18px;
            text-decoration: none;
            color: #315f68;
            font-weight: bold;
        }

        .table-wrapper {
            background: white;
            padding: 20px;
            border-radius: 15px;
            overflow-x: auto;
        }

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

    </style>

</head>

<body>

<div class="dashboard">

    <aside class="sidebar">

        <div class="logo">

            <img
                src="../images/logo.png"
                width="150"
                alt="ImmuCare"
            >

        </div>

    </aside>


    <main class="main">

        <div class="staff-container">

            <a
                href="settings.php"
                class="back-btn"
            >
                ← Back to Settings
            </a>


            <div class="page-header">

                <h1>
                    Staff Accounts
                </h1>

                <a
                    href="add_staff.php"
                    class="add-btn"
                >
                    + Add Staff
                </a>

            </div>


            <div class="table-wrapper">

                <table>

                    <thead>

                    <tr>

                        <th>Name</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Date Added</th>

                    </tr>

                    </thead>


                    <tbody>

                    <?php if (count($staff) > 0): ?>

                        <?php foreach ($staff as $user): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($user["full_name"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($user["username"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($user["role"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($user["status"]) ?>
                                </td>

                                <td>
                                    <?= date(
                                        "F j, Y",
                                        strtotime($user["created_at"])
                                    ) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="5">
                                No staff accounts yet.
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