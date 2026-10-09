<?php

require_once "../connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: ../pages/appointments.php");
    exit;

}

$patient_id = (int) ($_POST["patient_id"] ?? 0);

$vaccine = trim($_POST["vaccine"] ?? "");

$appointment_date =
    trim($_POST["appointment_date"] ?? "");

$appointment_time =
    trim($_POST["appointment_time"] ?? "");

if (
    $patient_id <= 0 ||
    $vaccine === "" ||
    $appointment_date === "" ||
    $appointment_time === ""
) {

    die("Please complete all appointment fields.");

}

$stmt = $mysqli->prepare("
    INSERT INTO appointments
    (
        patient_id,
        vaccine,
        appointment_date,
        appointment_time,
        status
    )
    VALUES (?, ?, ?, ?, 'Pending')
");

$stmt->bind_param(
    "isss",
    $patient_id,
    $vaccine,
    $appointment_date,
    $appointment_time
);

$stmt->execute();

$stmt->close();

header("Location: ../pages/appointments.php");
exit;

?>