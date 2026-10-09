<?php

require_once "../auth.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Profile | ImmuCare</title>

    <link rel="stylesheet" href="../style.css">

    <style>

        .profile-container {
            max-width: 700px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 18px;
        }

        .profile-container h1 {
            color: #315f68;
            margin-bottom: 25px;
        }

        .profile-row {
            padding: 15px 0;
            border-bottom: 1px solid #edf2f1;
        }

        .profile-label {
            font-size: 12px;
            color: #789297;
            margin-bottom: 5px;
        }

        .profile-value {
            font-size: 16px;
            color: #315f68;
            font-weight: bold;
        }

        .logout-btn {
            display: inline-block;
            margin-top: 25px;
            text-decoration: none;
            background: #ffe7ec;
            color: #b65369;
            padding: 11px 18px;
            border-radius: 9px;
            font-weight: bold;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #315f68;
            font-weight: bold;
        }

    </style>

</head>

<body>

<div class="profile-container">

    <a
        href="../index.php"
        class="back-btn"
    >
        ← Back to Dashboard
    </a>

    <h1>
        My Profile
    </h1>


    <div class="profile-row">

        <div class="profile-label">
            Full Name
        </div>

        <div class="profile-value">
            <?= htmlspecialchars($_SESSION["full_name"]) ?>
        </div>

    </div>


    <div class="profile-row">

        <div class="profile-label">
            Username
        </div>

        <div class="profile-value">
            <?= htmlspecialchars($_SESSION["username"]) ?>
        </div>

    </div>


    <div class="profile-row">

        <div class="profile-label">
            Role
        </div>

        <div class="profile-value">
            <?= htmlspecialchars($_SESSION["role"]) ?>
        </div>

    </div>


    <a
        href="../backend/logout.php"
        class="logout-btn"
        onclick="return confirm('Log out of ImmuCare?');"
    >
        Logout
    </a>

</div>

</body>

</html>