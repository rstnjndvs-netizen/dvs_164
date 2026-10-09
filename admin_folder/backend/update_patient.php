<?php

require_once "../connect.php";

/* =========================
   ONLY ALLOW POST
========================= */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/records.php");
    exit;
}


/* =========================
   GET FORM DATA
========================= */

$id = (int) ($_POST["id"] ?? 0);

$baby_name = trim($_POST["baby_name"] ?? "");

$age = trim($_POST["age"] ?? "");

$birthday = trim($_POST["birthday"] ?? "");

$guardian = trim($_POST["guardian"] ?? "");

$relationship = trim($_POST["relationship"] ?? "");

$phone_number = trim($_POST["phone_number"] ?? "");

$last_vaccine = trim($_POST["last_vaccine"] ?? "");

$status = trim($_POST["status"] ?? "");

$next_vaccine = trim($_POST["next_vaccine"] ?? "");

$next_visit = trim($_POST["next_visit"] ?? "");


/* =========================
   VALIDATION
========================= */

if (
    $id <= 0 ||
    $baby_name === "" ||
    $age === "" ||
    $birthday === "" ||
    $guardian === "" ||
    $relationship === "" ||
    $phone_number === "" ||
    $status === ""
) {
    die("Please complete all required fields.");
}


/* =========================
   OPTIONAL NEXT VISIT
========================= */

if ($next_visit === "") {
    $next_visit = null;
}


/* =========================
   PREPARE UPDATE
========================= */

$sql = "
    UPDATE patients
    SET
        baby_name = ?,
        age = ?,
        birthday = ?,
        guardian = ?,
        relationship = ?,
        phone_number = ?,
        last_vaccine = ?,
        status = ?,
        next_vaccine = ?,
        next_visit = ?
    WHERE id = ?
";

$stmt = $mysqli->prepare($sql);


/* =========================
   BIND VALUES
========================= */

$stmt->bind_param(
    "ssssssssssi",
    $baby_name,
    $age,
    $birthday,
    $guardian,
    $relationship,
    $phone_number,
    $last_vaccine,
    $status,
    $next_vaccine,
    $next_visit,
    $id
);


/* =========================
   EXECUTE
========================= */

$stmt->execute();

$stmt->close();


/* =========================
   RETURN TO RECORDS
========================= */

header("Location: ../pages/records.php");
exit;

?>