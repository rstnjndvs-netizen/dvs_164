<?php

require_once "../connect.php";

if (!isset($_GET["id"])) {
    header("Location: monitoring.php");
    exit;
}

$id = (int) $_GET["id"];


/* GET PATIENT */

$stmt = $mysqli->prepare("
    SELECT
        id,
        baby_name,
        last_vaccine,
        status,
        next_vaccine,
        next_visit
    FROM patients
    WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

$patient = $result->fetch_assoc();

if (!$patient) {
    die("Patient not found.");
}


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

    <title>Update Schedule | ImmuCare</title>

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
            margin-bottom: 20px;
        }

        .patient-name {
            margin-bottom: 25px;
            color: #55777d;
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
            background: white;
        }

        .button-area {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .save-btn {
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
        Update Vaccine Schedule
    </h1>

    <div class="patient-name">

        <strong>Patient:</strong>
        <?= htmlspecialchars($patient["baby_name"]) ?>

    </div>


    <form
        action="../backend/update_schedule.php"
        method="POST"
    >

        <input
            type="hidden"
            name="id"
            value="<?= $patient["id"] ?>"
        >


        <div class="form-group">

            <label>
                Last Vaccine
            </label>

            <input
                type="text"
                value="<?= htmlspecialchars($patient["last_vaccine"] ?? "") ?>"
                disabled
            >

        </div>


        <div class="form-group">

            <label>
                Next Vaccine
            </label>

            <select name="next_vaccine">

                <option value="">
                    No Next Vaccine / Completed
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
                        <?= $patient["next_vaccine"] === $vaccineLabel ? "selected" : "" ?>
                    >
                        <?= htmlspecialchars($vaccineLabel) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <div class="form-group">

            <label>
                Next Visit
            </label>

            <input
                type="date"
                name="next_visit"
                value="<?= htmlspecialchars($patient["next_visit"] ?? "") ?>"
            >

        </div>


        <div class="button-area">

            <button
                type="submit"
                class="save-btn"
            >
                Save Schedule
            </button>

            <a
                href="monitoring.php"
                class="cancel-btn"
            >
                Cancel
            </a>

        </div>

    </form>

</div>

</body>

</html>