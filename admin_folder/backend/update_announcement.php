<?php

require_once "../auth.php";
require_once "../connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/announcements.php");
    exit;
}

$id = (int) ($_POST["id"] ?? 0);
$title = trim($_POST["title"] ?? "");
$message = trim($_POST["message"] ?? "");
$status = trim($_POST["status"] ?? "");

$allowedStatuses = [
    "Active",
    "Inactive"
];

if (
    $id <= 0 ||
    $title === "" ||
    $message === "" ||
    !in_array($status, $allowedStatuses, true)
) {
    die("Invalid announcement information.");
}


/* UPDATE */

$stmt = $mysqli->prepare("
    UPDATE announcements
    SET
        title = ?,
        message = ?,
        status = ?
    WHERE id = ?
");

$stmt->bind_param(
    "sssi",
    $title,
    $message,
    $status,
    $id
);

$stmt->execute();
$stmt->close();


/* ACTIVITY LOG */

$user_id = (int) $_SESSION["user_id"];

$action = "Edited Announcement";

$description =
    $_SESSION["full_name"] .
    " edited announcement: " .
    $title . ".";

$stmt = $mysqli->prepare("
    INSERT INTO activity_logs
    (
        user_id,
        action,
        description
    )
    VALUES (?, ?, ?)
");

$stmt->bind_param(
    "iss",
    $user_id,
    $action,
    $description
);

$stmt->execute();
$stmt->close();


header("Location: ../pages/announcements.php");
exit;

?>