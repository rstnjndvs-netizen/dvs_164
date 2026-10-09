<?php

require_once "../auth.php";
require_once "../connect.php";


/* =========================
   VALIDATE APPOINTMENT ID
========================= */

if (!isset($_GET["id"])) {
    header("Location: appointments.php");
    exit;
}

$id = (int) $_GET["id"];


/* =========================
   GET APPOINTMENT
========================= */

$stmt = $mysqli->prepare("
    SELECT
        appointments.*,
        patients.baby_name

    FROM appointments

    INNER JOIN patients
        ON appointments.patient_id = patients.id

    WHERE appointments.id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$appointment = $result->fetch_assoc();

$stmt->close();


if (!$appointment) {
    die("Appointment not found.");
}


/* =========================
   ONLY ALLOW APPROVED OR
   RESCHEDULED APPOINTMENTS
========================= */

if (
    $appointment["status"] !== "Approved" &&
    $appointment["status"] !== "Rescheduled"
) {
    die("This appointment cannot be completed.");
}


/* =========================
   GET AVAILABLE VACCINES
========================= */

$vaccineResult = $mysqli->query("
    SELECT
        id,
        vaccine_name,
        dose,
        status

    FROM vaccines

    WHERE status IN (
        'Available',
        'Low Stock'
    )

    ORDER BY
        vaccine_name ASC,
        dose ASC
");

$vaccines =
    $vaccineResult->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Complete Appointment | ImmuCare</title>

    <link rel="stylesheet" href="../style.css">

    <style>

        body {
            background: #edf4f2;
        }

        .form-container {
            max-width: 650px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 18px;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,0.05);
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #315f68;
            font-weight: bold;
        }

        .form-container h1 {
            color: #315f68;
            margin-bottom: 20px;
        }

        .patient-info {
            background: #f5fbf9;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 25px;

            color: #315f68;
        }

        .patient-info p {
            margin: 6px 0;
        }

        .staff-info {
            margin-top: 10px;
            font-size: 13px;
            color: #789297;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            color: #416f72;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;

            border:
                1px solid
                #dcebea;

            border-radius: 9px;

            box-sizing: border-box;

            font-size: 14px;

            background: white;
        }

        .form-group textarea {
            resize: vertical;
        }

        .helper-text {
            display: block;
            margin-top: 6px;
            font-size: 12px;
            color: #80969a;
        }

        .button-area {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 25px;
        }

        .submit-btn {
            background: #58af98;
            color: white;

            border: none;

            padding: 13px 25px;

            border-radius: 10px;

            cursor: pointer;

            font-weight: bold;
        }

        .submit-btn:hover {
            background: #489b86;
        }

        .cancel-btn {
            text-decoration: none;

            background: #edf2f1;
            color: #677f82;

            padding: 13px 20px;

            border-radius: 10px;

            font-weight: bold;
        }

    </style>

</head>

<body>


<div class="form-container">


    <a
        href="appointments.php"
        class="back-btn"
    >
        ← Back to Appointments
    </a>


    <h1>
        Complete Appointment
    </h1>


    <div class="patient-info">

        <p>

            <strong>
                Patient:
            </strong>

            <?= htmlspecialchars(
                $appointment["baby_name"]
            ) ?>

        </p>


        <p>

            <strong>
                Vaccine Given:
            </strong>

            <?= htmlspecialchars(
                $appointment["vaccine"]
            ) ?>

        </p>


        <p>

            <strong>
                Appointment Date:
            </strong>

            <?= date(
                "F j, Y",
                strtotime(
                    $appointment["appointment_date"]
                )
            ) ?>

        </p>


        <div class="staff-info">

            Completing staff:

            <strong>

                <?= htmlspecialchars(
                    $_SESSION["full_name"]
                ) ?>

            </strong>

            (
            <?= htmlspecialchars(
                $_SESSION["role"]
            ) ?>
            )

        </div>

    </div>



    <form
        action="../backend/complete_appointment.php"
        method="POST"
    >


        <!-- APPOINTMENT ID -->

        <input
            type="hidden"
            name="appointment_id"
            value="<?= (int) $appointment["id"] ?>"
        >


        <!-- PATIENT ID -->

        <input
            type="hidden"
            name="patient_id"
            value="<?= (int) $appointment["patient_id"] ?>"
        >


        <!-- CURRENT VACCINE -->

        <input
            type="hidden"
            name="vaccine"
            value="<?= htmlspecialchars(
                $appointment["vaccine"]
            ) ?>"
        >



        <!-- DATE GIVEN -->

        <div class="form-group">

            <label>
                Date Given
            </label>

            <input
                type="date"
                name="date_given"
                value="<?= date("Y-m-d") ?>"
                max="<?= date("Y-m-d") ?>"
                required
            >

        </div>



        <!-- REMARKS -->

        <div class="form-group">

            <label>
                Remarks
            </label>

            <textarea
                name="remarks"
                rows="4"
                placeholder="Example: Vaccine administered successfully. No immediate adverse reaction observed."
            ></textarea>

            <span class="helper-text">
                Remarks will appear in the patient's vaccination history.
            </span>

        </div>



        <!-- NEXT VACCINE -->

        <div class="form-group">

            <label>
                Next Vaccine
            </label>

            <select
                name="next_vaccine"
                id="next_vaccine"
                onchange="updateNextVisitRequirement()"
            >

                <option value="">
                    No Next Vaccine / Immunization Completed
                </option>


                <?php foreach ($vaccines as $vaccine): ?>


                    <?php

                    $vaccineLabel =
                        $vaccine["vaccine_name"] .
                        " - " .
                        $vaccine["dose"];

                    ?>


                    <option
                        value="<?= htmlspecialchars(
                            $vaccineLabel
                        ) ?>"
                    >

                        <?= htmlspecialchars(
                            $vaccineLabel
                        ) ?>

                    </option>


                <?php endforeach; ?>


            </select>

        </div>



        <!-- NEXT VISIT -->

        <div class="form-group">

            <label>
                Next Visit
            </label>

            <input
                type="date"
                name="next_visit"
                id="next_visit"
                min="<?= date("Y-m-d") ?>"
            >

            <span
                class="helper-text"
                id="next_visit_help"
            >
                Select a next vaccine first if another visit is required.
            </span>

        </div>



        <!-- BUTTONS -->

        <div class="button-area">

            <button
                type="submit"
                class="submit-btn"
            >
                Mark as Completed
            </button>


            <a
                href="appointments.php"
                class="cancel-btn"
            >
                Cancel
            </a>

        </div>


    </form>


</div>



<script>

function updateNextVisitRequirement() {

    const nextVaccine =
        document.getElementById(
            "next_vaccine"
        );

    const nextVisit =
        document.getElementById(
            "next_visit"
        );

    const helpText =
        document.getElementById(
            "next_visit_help"
        );


    if (nextVaccine.value !== "") {

        nextVisit.required = true;

        helpText.textContent =
            "Next Visit is required because another vaccine is scheduled.";

    } else {

        nextVisit.required = false;

        nextVisit.value = "";

        helpText.textContent =
            "No next visit is required when immunization is completed.";

    }

}


/* RUN ON PAGE LOAD */

updateNextVisitRequirement();

</script>


</body>

</html>