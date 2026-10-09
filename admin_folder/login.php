<?php

session_start();

if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$error = $_GET["error"] ?? "";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Login | ImmuCare</title>

    <link rel="stylesheet" href="style.css">

    <style>

        body {
            margin: 0;
            background: #edf4f2;
            font-family: Arial, sans-serif;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            width: 380px;
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(70,110,110,0.12);
        }

        .login-logo {
            text-align: center;
            margin-bottom: 25px;
        }

        .login-card h1 {
            text-align: center;
            color: #315f68;
            margin-bottom: 8px;
        }

        .login-card p {
            text-align: center;
            color: #789297;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            color: #416f72;
        }

        .form-group input {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            border: 1px solid #dcebea;
            border-radius: 9px;
        }

        .login-btn {
            width: 100%;
            border: none;
            background: #58af98;
            color: white;
            padding: 13px;
            border-radius: 9px;
            cursor: pointer;
            font-weight: bold;
            font-size: 15px;
        }

        .error-message {
            background: #ffe7ec;
            color: #b65369;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 18px;
            text-align: center;
        }

    </style>

</head>

<body>

<div class="login-page">

    <div class="login-card">

        <div class="login-logo">

            <img
                src="images/logo.png"
                alt="ImmuCare"
                width="160"
            >

        </div>

        <h1>
            Staff Login
        </h1>

        <p>
            Administrator and Receptionist Access
        </p>


        <?php if ($error !== ""): ?>

            <div class="error-message">
                Invalid username or password.
            </div>

        <?php endif; ?>


        <form
            action="backend/login.php"
            method="POST"
        >

            <div class="form-group">

                <label>
                    Username
                </label>

                <input
                    type="text"
                    name="username"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    required
                >

            </div>


            <button
                type="submit"
                class="login-btn"
            >
                Login
            </button>

        </form>

    </div>

</div>

</body>

</html>