<?php

require_once "../connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/staff.php");
    exit;
}

$full_name =
    trim($_POST["full_name"] ?? "");

$username =
    trim($_POST["username"] ?? "");

$password =
    $_POST["password"] ?? "";

$role =
    trim($_POST["role"] ?? "");


$allowedRoles = [
    "Administrator",
    "Receptionist"
];


if (
    $full_name === "" ||
    $username === "" ||
    $password === "" ||
    !in_array($role, $allowedRoles, true)
) {
    die("Please complete all staff information.");
}


/* CHECK USERNAME */

$stmt = $mysqli->prepare("
    SELECT id
    FROM users
    WHERE username = ?
");

$stmt->bind_param(
    "s",
    $username
);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    die("Username already exists.");

}

$stmt->close();


/* HASH PASSWORD */

$hashedPassword =
    password_hash(
        $password,
        PASSWORD_DEFAULT
    );


/* INSERT */

$stmt = $mysqli->prepare("
    INSERT INTO users
    (
        full_name,
        username,
        password,
        role,
        status
    )
    VALUES (?, ?, ?, ?, 'Active')
");

$stmt->bind_param(
    "ssss",
    $full_name,
    $username,
    $hashedPassword,
    $role
);

$stmt->execute();

$stmt->close();


header("Location: ../pages/staff.php");
exit;

?>