<?php

require_once "../connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/monitoring.php");
    exit;
}

$id = (int) ($_POST["id"] ?? 0);

$next_vaccine =
    trim($_POST["next_vaccine"] ?? "");

$next_visit =
    trim($_POST["next_visit"] ?? "");


/* VALID STATUS */

if ($id <= 0) {
    die("Invalid patient schedule.");
}

/* EMPTY DATE = NULL */

if ($next_visit === "") {
    $next_visit = null;
}


/* IF NO NEXT VACCINE, MARK COMPLETED */

if ($next_vaccine === "") {

    $status = "Completed";
    $next_visit = null;

} elseif (
    $next_visit !== null &&
    $next_visit < date("Y-m-d")
) {

    $status = "Overdue";

} else {

    $status = "Pending";

}


/* UPDATE */

$stmt = $mysqli->prepare("
    UPDATE patients

    SET
        next_vaccine = ?,
        next_visit = ?,
        status = ?

    WHERE id = ?
");

$stmt->bind_param(
    "sssi",
    $next_vaccine,
    $next_visit,
    $status,
    $id
);

$stmt->execute();
$stmt->close();


header("Location: ../pages/monitoring.php");
exit;
?>