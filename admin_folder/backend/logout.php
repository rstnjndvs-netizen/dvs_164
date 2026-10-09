<?php

session_start();

require_once "../connect.php";


if (isset($_SESSION["user_id"])) {

    $user_id =
        (int) $_SESSION["user_id"];

    $full_name =
        $_SESSION["full_name"] ?? "Staff";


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
        "Logout";

    $description =
        $full_name .
        " logged out of ImmuCare.";


    $stmt->bind_param(
        "iss",
        $user_id,
        $action,
        $description
    );

    $stmt->execute();

    $stmt->close();

}


$_SESSION = [];

session_destroy();


header(
    "Location: ../login.php"
);

exit;

?>