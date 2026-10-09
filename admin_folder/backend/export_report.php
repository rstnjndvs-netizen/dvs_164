<?php

require_once "../connect.php";


/* FILE NAME */

$filename =
    "ImmuCare_Immunization_Report_" .
    date("Y-m-d") .
    ".csv";


header("Content-Type: text/csv; charset=utf-8");

header(
    "Content-Disposition: attachment; filename=\"$filename\""
);


$output = fopen("php://output", "w");


/* ADD UTF-8 BOM FOR EXCEL */

fprintf(
    $output,
    chr(0xEF) .
    chr(0xBB) .
    chr(0xBF)
);


/* REPORT TITLE */

fputcsv(
    $output,
    [
        "ImmuCare Immunization Report"
    ]
);

fputcsv(
    $output,
    [
        "Rural Health Unit - Tagbina, Surigao del Sur"
    ]
);

fputcsv(
    $output,
    [
        "Generated",
        date("F j, Y g:i A")
    ]
);

fputcsv(
    $output,
    []
);


/* SUMMARY */

$totalPatientsResult = $mysqli->query("
    SELECT COUNT(*) AS total
    FROM patients
");

$totalPatients =
    $totalPatientsResult->fetch_assoc()["total"];


$vaccinationResult = $mysqli->query("
    SELECT COUNT(*) AS total
    FROM vaccination_records
    WHERE YEAR(date_given) = YEAR(CURDATE())
      AND MONTH(date_given) = MONTH(CURDATE())
");

$vaccinationsThisMonth =
    $vaccinationResult->fetch_assoc()["total"];


$completedResult = $mysqli->query("
    SELECT COUNT(*) AS total
    FROM appointments
    WHERE status = 'Completed'
");

$completedAppointments =
    $completedResult->fetch_assoc()["total"];


$overdueResult = $mysqli->query("
    SELECT COUNT(*) AS total
    FROM patients
    WHERE next_visit IS NOT NULL
      AND next_visit < CURDATE()
      AND status != 'Completed'
");

$overduePatients =
    $overdueResult->fetch_assoc()["total"];


fputcsv(
    $output,
    [
        "SUMMARY"
    ]
);

fputcsv(
    $output,
    [
        "Registered Infants",
        $totalPatients
    ]
);

fputcsv(
    $output,
    [
        "Vaccinations This Month",
        $vaccinationsThisMonth
    ]
);

fputcsv(
    $output,
    [
        "Completed Appointments",
        $completedAppointments
    ]
);

fputcsv(
    $output,
    [
        "Overdue Patients",
        $overduePatients
    ]
);


fputcsv(
    $output,
    []
);

fputcsv(
    $output,
    []
);


/* VACCINE USAGE */

fputcsv(
    $output,
    [
        "VACCINE USAGE SUMMARY"
    ]
);

fputcsv(
    $output,
    [
        "Vaccine",
        "Total Given"
    ]
);


$result = $mysqli->query("
    SELECT
        vaccine,
        COUNT(*) AS total_given

    FROM vaccination_records

    GROUP BY vaccine

    ORDER BY total_given DESC
");


while ($row = $result->fetch_assoc()) {

    fputcsv(
        $output,
        [
            $row["vaccine"],
            $row["total_given"]
        ]
    );

}


fputcsv(
    $output,
    []
);

fputcsv(
    $output,
    []
);


/* DETAILED RECORDS */

fputcsv(
    $output,
    [
        "VACCINATION RECORDS"
    ]
);

fputcsv(
    $output,
    [
        "Patient",
        "Vaccine",
        "Date Given",
        "Remarks"
    ]
);


$result = $mysqli->query("
    SELECT
        patients.baby_name,
        vaccination_records.vaccine,
        vaccination_records.date_given,
        vaccination_records.remarks

    FROM vaccination_records

    INNER JOIN patients
        ON vaccination_records.patient_id = patients.id

    ORDER BY
        vaccination_records.date_given DESC,
        vaccination_records.id DESC
");


while ($row = $result->fetch_assoc()) {

    fputcsv(
        $output,
        [
            $row["baby_name"],
            $row["vaccine"],
            $row["date_given"],
            $row["remarks"]
        ]
    );

}


fclose($output);

exit;

?>