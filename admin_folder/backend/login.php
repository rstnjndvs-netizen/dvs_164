<?php

session_start();

require_once "../connect.php";


if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: ../login.php");
    exit;

}


$username =
    trim($_POST["username"] ?? "");

$password =
    $_POST["password"] ?? "";


if (
    $username === "" ||
    $password === ""
) {

    header(
        "Location: ../login.php?error=1"
    );

    exit;

}


$stmt = $mysqli->prepare("
    SELECT
        id,
        full_name,
        username,
        password,
        role,
        status

    FROM users

    WHERE username = ?

    LIMIT 1
");

$stmt->bind_param(
    "s",
    $username
);

$stmt->execute();

$result = $stmt->get_result();

$user = $result->fetch_assoc();

$stmt->close();


if (
    !$user ||
    $user["status"] !== "Active" ||
    !password_verify(
        $password,
        $user["password"]
    )
) {

    header(
        "Location: ../login.php?error=1"
    );

    exit;

}


/* REGENERATE SESSION ID */

session_regenerate_id(true);


/* SAVE USER TO SESSION */

$_SESSION["user_id"] =
    $user["id"];

$_SESSION["full_name"] =
    $user["full_name"];

$_SESSION["username"] =
    $user["username"];

$_SESSION["role"] =
    $user["role"];


/* RECORD LOGIN */

$stmt = $mysqli->prepare("
    INSERT INTO activity_logs
    (
        user_id,
        action,
        description
    )
    VALUES (?, ?, ?)
");

$action =
    "Login";

$description =
    $user["full_name"] .
    " logged into ImmuCare.";

$stmt->bind_param(
    "iss",
    $user["id"],
    $action,
    $description
);

$stmt->execute();

$stmt->close();


header(
    "Location: ../index.php"
);

exit;

?>