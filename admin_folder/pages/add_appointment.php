<?php

require_once "../connect.php";


/* GET PATIENTS */

$patientsResult = $mysqli->query("
    SELECT
        id,
        baby_name
    FROM patients
    ORDER BY baby_name ASC
");

$patients = $patientsResult->fetch_all(MYSQLI_ASSOC);


/* GET AVAILABLE VACCINES */

$vaccineResult = $mysqli->query("
    SELECT
        id,
        vaccine_name,
        dose,
        status
    FROM vaccines
    WHERE status IN ('Available', 'Low Stock')
    ORDER BY vaccine_name ASC, dose ASC
");

$vaccines = $vaccineResult->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Add Appointment | ImmuCare</title>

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
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .form-container h1 {
            color: #315f68;
            margin-bottom: 25px;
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
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #dcebea;
            border-radius: 9px;
            box-sizing: border-box;
            font-size: 14px;
            background: white;
        }

        .button-area {
            margin-top: 25px;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .submit-btn {
            background: #58af98;
            color: white;
            border: none;
            padding: 13px 24px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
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

    <h1>
        Add Appointment
    </h1>

    <form
        action="../backend/add_appointment.php"
        method="POST"
    >

        <div class="form-group">

            <label>
                Patient
            </label>

            <select
                name="patient_id"
                required
            >

                <option value="">
                    Select Patient
                </option>

                <?php foreach ($patients as $patient): ?>

                    <option
                        value="<?= htmlspecialchars($patient["id"]) ?>"
                    >
                        <?= htmlspecialchars($patient["baby_name"]) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <div class="form-group">

            <label>
                Vaccine
            </label>

            <select
                name="vaccine"
                required
            >

                <option value="">
                    Select Vaccine
                </option>

                <?php foreach ($vaccines as $vaccine): ?>

                    <?php

                    $vaccineLabel =
                        $vaccine["vaccine_name"] .
                        " - " .
                        $vaccine["dose"];

                    ?>

                    <option
                        value="<?= htmlspecialchars($vaccineLabel) ?>"
                    >
                        <?= htmlspecialchars($vaccineLabel) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <div class="form-group">

            <label>
                Appointment Date
            </label>

            <input
                type="date"
                name="appointment_date"
                required
            >

        </div>


        <div class="form-group">

            <label>
                Appointment Time
            </label>

            <input
                type="time"
                name="appointment_time"
                required
            >

        </div>


        <div class="button-area">

            <button
                type="submit"
                class="submit-btn"
            >
                Save Appointment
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

</body>

</html>