<?php

require_once "../connect.php";

$id = (int) ($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: announcements.php");
    exit;
}

$stmt = $mysqli->prepare("
    SELECT
        id,
        title,
        message,
        date_posted,
        status
    FROM announcements
    WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$announcement = $result->fetch_assoc();

$stmt->close();

if (!$announcement) {
    die("Announcement not found.");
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

    <title>Edit Announcement | ImmuCare</title>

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

        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #315f68;
            font-weight: bold;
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
            color: #416f72;
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            border: 1px solid #dcebea;
            border-radius: 9px;
            font-size: 14px;
        }

        .form-group textarea {
            resize: vertical;
        }

        .date-posted {
            background: #f5f8f7;
            color: #789297;
        }

        .button-area {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 25px;
        }

        .save-btn {
            border: none;
            background: #58af98;
            color: white;
            padding: 12px 22px;
            border-radius: 9px;
            font-weight: bold;
            cursor: pointer;
        }

        .save-btn:hover {
            background: #489b86;
        }

        .cancel-btn {
            text-decoration: none;
            background: #edf2f1;
            color: #677f82;
            padding: 12px 22px;
            border-radius: 9px;
            font-weight: bold;
        }

    </style>

</head>

<body>

<div class="form-container">

    <a
        href="announcements.php"
        class="back-btn"
    >
        ← Back to Announcements
    </a>

    <h1>
        Edit Announcement
    </h1>

    <form
        action="../backend/update_announcement.php"
        method="POST"
    >

        <input
            type="hidden"
            name="id"
            value="<?= (int) $announcement["id"] ?>"
        >


        <div class="form-group">

            <label>
                Title
            </label>

            <input
                type="text"
                name="title"
                value="<?= htmlspecialchars($announcement["title"]) ?>"
                required
            >

        </div>


        <div class="form-group">

            <label>
                Message
            </label>

            <textarea
                name="message"
                rows="6"
                required
            ><?= htmlspecialchars($announcement["message"]) ?></textarea>

        </div>


        <div class="form-group">

            <label>
                Date Posted
            </label>

            <input
                type="text"
                class="date-posted"
                value="<?= date(
                    "F j, Y g:i A",
                    strtotime($announcement["date_posted"])
                ) ?>"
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
                    value="Active"
                    <?= $announcement["status"] === "Active" ? "selected" : "" ?>
                >
                    Active
                </option>

                <option
                    value="Inactive"
                    <?= $announcement["status"] === "Inactive" ? "selected" : "" ?>
                >
                    Inactive
                </option>

            </select>

        </div>


        <div class="button-area">

            <button
                type="submit"
                class="save-btn"
            >
                Save Changes
            </button>

            <a
                href="announcements.php"
                class="cancel-btn"
            >
                Cancel
            </a>

        </div>

    </form>

</div>

</body>

</html>