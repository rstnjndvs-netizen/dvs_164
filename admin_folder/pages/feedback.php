<?php

require_once "../connect.php";

$result = $mysqli->query("
    SELECT
        feedback.*,
        users.full_name AS resolver_name

    FROM feedback

    LEFT JOIN users
        ON feedback.resolved_by = users.id

    ORDER BY
        CASE
            WHEN feedback.status = 'Open'
            THEN 0
            ELSE 1
        END,
        feedback.date_submitted DESC
");

$feedbackItems =
    $result->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>User Feedback | ImmuCare</title>

    <link rel="stylesheet" href="../style.css">

    <style>

        .feedback-container {
            padding: 20px;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #315f68;
            font-weight: bold;
        }

        .feedback-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 15px;
            box-shadow: 0 4px 12px rgba(70,110,110,0.08);
        }

        .feedback-card h3 {
            color: #315f68;
            margin-bottom: 8px;
        }

        .feedback-card p {
            color: #637f80;
            line-height: 1.5;
        }

        .feedback-meta {
            margin-top: 12px;
            font-size: 12px;
            color: #80969a;
        }

        .resolve-btn {
            margin-top: 15px;
            border: none;
            background: #58af98;
            color: white;
            padding: 9px 14px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .resolved-badge {
            display: inline-block;
            margin-top: 15px;
            padding: 7px 12px;
            border-radius: 15px;
            background: #e4f8ef;
            color: #3f8b74;
            font-weight: bold;
            font-size: 12px;
        }

    </style>

</head>

<body>

<div class="feedback-container">

    <a
        href="settings.php"
        class="back-btn"
    >
        ← Back to Settings
    </a>

    <h1>
        User Feedback
    </h1>

    <br>


    <?php if (count($feedbackItems) > 0): ?>


        <?php foreach ($feedbackItems as $item): ?>

            <div class="feedback-card">

                <h3>
                    <?= htmlspecialchars($item["subject"]) ?>
                </h3>

                <p>
                    <strong>User:</strong>
                    <?= htmlspecialchars($item["user_name"]) ?>
                </p>

                <br>

                <p>
                    <?= nl2br(
                        htmlspecialchars($item["message"])
                    ) ?>
                </p>


                <div class="feedback-meta">

                    Submitted:

                    <?= date(
                        "F j, Y g:i A",
                        strtotime($item["date_submitted"])
                    ) ?>

                </div>


                <?php if ($item["status"] === "Open"): ?>

                    <form
                        action="../backend/resolve_feedback.php"
                        method="POST"
                    >

                        <input
                            type="hidden"
                            name="id"
                            value="<?= $item["id"] ?>"
                        >

                        <button
                            type="submit"
                            class="resolve-btn"
                        >
                            Mark Resolved
                        </button>

                    </form>

                <?php else: ?>

                    <span class="resolved-badge">
                        ✓ Resolved
                    </span>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>


    <?php else: ?>

        <p>
            No feedback submitted yet.
        </p>

    <?php endif; ?>


</div>

</body>

</html>