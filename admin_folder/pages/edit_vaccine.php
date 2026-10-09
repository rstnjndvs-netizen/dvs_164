<?php

require_once "../connect.php";

$id = (int) ($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: vaccines.php");
    exit;
}

$stmt = $mysqli->prepare("
    SELECT *
    FROM vaccines
    WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

$vaccine = $result->fetch_assoc();

if (!$vaccine) {
    die("Vaccine not found.");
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

    <title>Edit Vaccine | ImmuCare</title>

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
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            color: #315f68;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            box-sizing: border-box;
            border: 1px solid #dcebea;
            border-radius: 9px;
        }

        .save-btn {
            background: #58af98;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 9px;
            cursor: pointer;
            font-weight: bold;
        }

        .cancel-btn {
            margin-left: 10px;
            text-decoration: none;
            color: #55777d;
        }

    </style>

</head>

<body>

<div class="form-container">

    <h1>
        Edit Vaccine Status
    </h1>

    <form
        action="../backend/update_vaccine.php"
        method="POST"
    >

        <input
            type="hidden"
            name="id"
            value="<?= $vaccine["id"] ?>"
        >

        <div class="form-group">

            <label>
                Vaccine Name
            </label>

            <input
                type="text"
                value="<?= htmlspecialchars($vaccine["vaccine_name"]) ?>"
                disabled
            >

        </div>


        <div class="form-group">

            <label>
                Dose
            </label>

            <input
                type="text"
                value="<?= htmlspecialchars($vaccine["dose"]) ?>"
                disabled
            >

        </div>


        <div class="form-group">

            <label>
                Status
            </label>

            <select
                name="status"
                required
            >

                <option
                    value="Available"
                    <?= $vaccine["status"] === "Available" ? "selected" : "" ?>
                >
                    Available
                </option>

                <option
                    value="Low Stock"
                    <?= $vaccine["status"] === "Low Stock" ? "selected" : "" ?>
                >
                    Low Stock
                </option>

                <option
                    value="Out of Stock"
                    <?= $vaccine["status"] === "Out of Stock" ? "selected" : "" ?>
                >
                    Out of Stock
                </option>

                <option
                    value="Expired"
                    <?= $vaccine["status"] === "Expired" ? "selected" : "" ?>
                >
                    Expired
                </option>

            </select>

        </div>


        <button
            type="submit"
            class="save-btn"
        >
            Save Status
        </button>


        <a
            href="vaccines.php"
            class="cancel-btn"
        >
            Cancel
        </a>

    </form>

</div>

</body>

</html>