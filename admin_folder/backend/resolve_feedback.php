<?php

require_once "../auth.php";
require_once "../connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/feedback.php");
    exit;
}

$id = (int) ($_POST["id"] ?? 0);

if ($id <= 0) {
    die("Invalid feedback.");
}

$user_id = (int) $_SESSION["user_id"];


/* GET FEEDBACK */

$stmt = $mysqli->prepare("
    SELECT
        subject,
        user_name,
        status
    FROM feedback
    WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$feedback = $stmt->get_result()->fetch_assoc();

$stmt->close();

if (!$feedback) {
    die("Feedback not found.");
}


/* UPDATE */

$stmt = $mysqli->prepare("
    UPDATE feedback
    SET
        status = 'Resolved',
        resolved_at = NOW(),
        resolved_by = ?
    WHERE id = ?
");

$stmt->bind_param(
    "ii",
    $user_id,
    $id
);

$stmt->execute();
$stmt->close();


/* LOG */

$action = "Resolved Feedback";

$description =
    $_SESSION["full_name"] .
    " resolved feedback \"" .
    $feedback["subject"] .
    "\" submitted by " .
    $feedback["user_name"] . ".";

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


header("Location: ../pages/feedback.php");
exit;

?>