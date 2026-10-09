<?php

require_once "../connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: ../pages/appointments.php");
    exit;

}


/* =========================
   GET FORM DATA
========================= */

$appointment_id =
    (int) ($_POST["appointment_id"] ?? 0);

$patient_id =
    (int) ($_POST["patient_id"] ?? 0);

$vaccine =
    trim($_POST["vaccine"] ?? "");

$date_given =
    trim($_POST["date_given"] ?? "");

$remarks =
    trim($_POST["remarks"] ?? "");

$next_vaccine =
    trim($_POST["next_vaccine"] ?? "");

$next_visit =
    trim($_POST["next_visit"] ?? "");


/* =========================
   VALIDATION
========================= */

if (
    $appointment_id <= 0 ||
    $patient_id <= 0 ||
    $vaccine === "" ||
    $date_given === ""
) {

    die("Invalid vaccination information.");

}


/* OPTIONAL NEXT VISIT */

if ($next_visit === "") {
    $next_visit = null;
}


/* =========================
   START TRANSACTION
========================= */

$mysqli->begin_transaction();

try {


    /* =========================
       SAVE VACCINATION HISTORY
    ========================= */

    $stmt = $mysqli->prepare("
        INSERT INTO vaccination_records
        (
            patient_id,
            appointment_id,
            vaccine,
            date_given,
            remarks
        )
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "iisss",
        $patient_id,
        $appointment_id,
        $vaccine,
        $date_given,
        $remarks
    );

    $stmt->execute();
    $stmt->close();


    /* =========================
       COMPLETE APPOINTMENT
    ========================= */

    $stmt = $mysqli->prepare("
        UPDATE appointments
        SET status = 'Completed'
        WHERE id = ?
    ");

    $stmt->bind_param(
        "i",
        $appointment_id
    );

    $stmt->execute();
    $stmt->close();


    /* =========================
       UPDATE PATIENT RECORD
    ========================= */

    $stmt = $mysqli->prepare("
        UPDATE patients

        SET
            last_vaccine = ?,
            next_vaccine = ?,
            next_visit = ?,
            status = ?

        WHERE id = ?
    ");


    /*
       If there is another vaccine:
       status = Pending

       If no next vaccine:
       status = Completed
    */

    if ($next_vaccine !== "") {

        $patient_status = "Pending";

    } else {

        $patient_status = "Completed";

    }


    $stmt->bind_param(
        "ssssi",
        $vaccine,
        $next_vaccine,
        $next_visit,
        $patient_status,
        $patient_id
    );

    $stmt->execute();
    $stmt->close();


    /* =========================
       COMMIT EVERYTHING
    ========================= */

    $mysqli->commit();


} catch (Throwable $e) {

    $mysqli->rollback();

    die(
        "Unable to complete appointment: " .
        $e->getMessage()
    );

}


/* =========================
   RETURN
========================= */

header(
    "Location: ../pages/appointments.php"
);

exit;

?>