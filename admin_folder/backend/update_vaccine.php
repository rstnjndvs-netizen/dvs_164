<?php

require_once "../auth.php";
require_once "../connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/vaccines.php");
    exit;
}

$id = (int) ($_POST["id"] ?? 0);
$status = trim($_POST["status"] ?? "");

$allowedStatuses = [
    "Available",
    "Low Stock",
    "Out of Stock",
    "Expired"
];

if (
    $id <= 0 ||
    !in_array($status, $allowedStatuses, true)
) {
    die("Invalid vaccine status.");
}


/* GET VACCINE NAME */

$stmt = $mysqli->prepare("
    SELECT vaccine_name, dose
    FROM vaccines
    WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$vaccine = $stmt->get_result()->fetch_assoc();

$stmt->close();

if (!$vaccine) {
    die("Vaccine not found.");
}


/* UPDATE STATUS */

$stmt = $mysqli->prepare("
    UPDATE vaccines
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


/* ACTIVITY LOG */

$user_id = (int) $_SESSION["user_id"];

$action = "Updated Vaccine Status";

$description =
    $_SESSION["full_name"] .
    " changed " .
    $vaccine["vaccine_name"] .
    " - " .
    $vaccine["dose"] .
    " to " .
    $status . ".";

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


header("Location: ../pages/vaccines.php");
exit;

?>