<?php

require_once "../connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/announcements.php");
    exit;
}

$id = (int) ($_POST["id"] ?? 0);

if ($id <= 0) {
    die("Invalid announcement.");
}

$stmt = $mysqli->prepare("
    DELETE FROM announcements
    WHERE id = ?
");

$stmt->bind_param("i", $id);

$stmt->execute();
$stmt->close();

header("Location: ../pages/announcements.php");
exit;

?>