<?php

require_once "../connect.php";

if (!isset($_GET["id"])) {

    header("Location: appointments.php");
    exit;

}

$id = (int) $_GET["id"];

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

if (!$appointment) {
    die("Appointment not found.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Reschedule Appointment | ImmuCare</title>

    <link rel="stylesheet" href="../style.css">

    <style>

        .form-container {
            max-width: 650px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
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

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #dcebea;
            border-radius: 9px;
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

        .cancel-btn {
            margin-left: 10px;
            text-decoration: none;
            color: #677f82;
        }

    </style>

</head>

<body>

<div class="form-container">

    <h1>
        Reschedule Appointment
    </h1>

    <br>

    <p>
        <strong>Patient:</strong>
        <?= htmlspecialchars($appointment["baby_name"]) ?>
    </p>

    <br>

    <p>
        <strong>Vaccine:</strong>
        <?= htmlspecialchars($appointment["vaccine"]) ?>
    </p>

    <br>

    <form
        action="../backend/reschedule_appointment.php"
        method="POST"
    >

        <input
            type="hidden"
            name="id"
            value="<?= htmlspecialchars($appointment["id"]) ?>"
        >

        <div class="form-group">

            <label>
                New Appointment Date
            </label>

            <input
                type="date"
                name="appointment_date"
                value="<?= htmlspecialchars($appointment["appointment_date"]) ?>"
                required
            >

        </div>

        <div class="form-group">

            <label>
                New Appointment Time
            </label>

            <input
                type="time"
                name="appointment_time"
                value="<?= htmlspecialchars($appointment["appointment_time"]) ?>"
                required
            >

        </div>

        <button
            type="submit"
            class="submit-btn"
        >
            Save New Schedule
        </button>

        <a
            href="appointments.php"
            class="cancel-btn"
        >
            Cancel
        </a>

    </form>

</div>

</body>

</html>