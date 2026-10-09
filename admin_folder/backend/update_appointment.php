<?php

require_once "../connect.php";

$id = (int) ($_GET["id"] ?? 0);

$status = trim($_GET["status"] ?? "");

$allowedStatuses = [
    "Pending",
    "Approved",
    "Rejected",
    "Rescheduled",
    "Completed",
    "Cancelled"
];

if (
    $id <= 0 ||
    !in_array($status, $allowedStatuses, true)
) {
    die("Invalid appointment.");
}

$stmt = $mysqli->prepare("
    UPDATE appointments
    SET status = ?
    WHERE id = ?
");

$stmt->bind_param(
    "si",
    $status,
    $id
);

$stmt->execute();

$stmt->close();

header("Location: ../pages/appointments.php");
exit;
?>