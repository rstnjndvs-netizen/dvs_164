<?php

require_once "../connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: ../pages/appointments.php");
    exit;

}

$id = (int) ($_POST["id"] ?? 0);

$appointment_date =
    trim($_POST["appointment_date"] ?? "");

$appointment_time =
    trim($_POST["appointment_time"] ?? "");

if (
    $id <= 0 ||
    $appointment_date === "" ||
    $appointment_time === ""
) {

    die("Please complete the new schedule.");

}

$stmt = $mysqli->prepare("
    UPDATE appointments
    SET
        appointment_date = ?,
        appointment_time = ?,
        status = 'Rescheduled'
    WHERE id = ?
");

$stmt->bind_param(
    "ssi",
    $appointment_date,
    $appointment_time,
    $id
);

$stmt->execute();

$stmt->close();

header("Location: ../pages/appointments.php");
exit;

?>