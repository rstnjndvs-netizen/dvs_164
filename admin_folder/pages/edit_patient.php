<?php

require_once "../connect.php";

if (!isset($_GET["id"])) {
    header("Location: records.php");
    exit;
}

$id = (int) $_GET["id"];

$stmt = $mysqli->prepare("
    SELECT *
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

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Edit Patient | ImmuCare</title>

    <link rel="stylesheet" href="../style.css">

</head>

<body>

<div style="
    max-width:700px;
    margin:50px auto;
    background:white;
    padding:30px;
    border-radius:15px;
">

    <h1>Edit Patient</h1>

    <form action="../backend/update_patient.php" method="POST">

        <input
            type="hidden"
            name="id"
            value="<?= htmlspecialchars($patient["id"]) ?>"
        >

        <label>Baby Name</label>

        <input
            type="text"
            name="baby_name"
            value="<?= htmlspecialchars($patient["baby_name"]) ?>"
            required
        >

        <br><br>

        <label>Age</label>

        <input
            type="text"
            name="age"
            value="<?= htmlspecialchars($patient["age"]) ?>"
            required
        >

        <br><br>

        <label>Birthday</label>

        <input
            type="date"
            name="birthday"
            value="<?= htmlspecialchars($patient["birthday"]) ?>"
            required
        >

        <br><br>

        <label>Guardian</label>

        <input
            type="text"
            name="guardian"
            value="<?= htmlspecialchars($patient["guardian"]) ?>"
            required
        >

        <br><br>

        <label>Relationship</label>

        <input
            type="text"
            name="relationship"
            value="<?= htmlspecialchars($patient["relationship"]) ?>"
            required
        >

        <br><br>

        <label>Phone Number</label>

        <input
            type="text"
            name="phone_number"
            value="<?= htmlspecialchars($patient["phone_number"]) ?>"
            required
        >

        <br><br>

        <label>Last Vaccine</label>

        <input
            type="text"
            name="last_vaccine"
            value="<?= htmlspecialchars($patient["last_vaccine"] ?? "") ?>"
        >

        <br><br>

        <label>Status</label>

        <select name="status" required>

            <?php

            $statuses = [
                "Up to Date",
                "Pending",
                "Overdue",
                "Completed"
            ];

            foreach ($statuses as $status):

            ?>

                <option
                    value="<?= htmlspecialchars($status) ?>"
                    <?= $patient["status"] === $status ? "selected" : "" ?>
                >

                    <?= htmlspecialchars($status) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <br><br>

        <label>Next Vaccine</label>

        <input
            type="text"
            name="next_vaccine"
            value="<?= htmlspecialchars($patient["next_vaccine"] ?? "") ?>"
        >

        <br><br>

        <label>Next Visit</label>

        <input
            type="date"
            name="next_visit"
            value="<?= htmlspecialchars($patient["next_visit"] ?? "") ?>"
        >

        <br><br>

        <button type="submit">
            Update Patient
        </button>

        <a href="records.php">
            Cancel
        </a>

    </form>

</div>

</body>

</html>