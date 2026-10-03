<?php

$id = $_GET["id"] ?? null;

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

</head>

<body>

<div style="
    max-width:700px;
    margin:50px auto;
    background:white;
    padding:30px;
    border-radius:18px;
">

    <h1>
        Edit Announcement
    </h1>

    <br>

    <p>
        Announcement ID:
        <?= htmlspecialchars($id ?? "") ?>
    </p>

    <br>

    <p>
        Editing functionality will be added later.
    </p>

    <br>

    <a href="announcements.php">
        ← Back to Announcements
    </a>

</div>

</body>

</html>