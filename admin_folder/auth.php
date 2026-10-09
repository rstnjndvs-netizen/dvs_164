<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user_id"])) {

    $currentPath =
        $_SERVER["PHP_SELF"] ?? "";


    if (strpos($currentPath, "/pages/") !== false) {

        header(
            "Location: ../login.php"
        );

    } else {

        header(
            "Location: login.php"
        );

    }

    exit;

}

?>