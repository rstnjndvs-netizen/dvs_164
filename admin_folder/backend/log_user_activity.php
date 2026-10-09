<?php

function logUserActivity(
    $mysqli,
    $user_id,
    $activity
) {

    if ($user_id <= 0 || trim($activity) === "") {
        return;
    }


    /* GET DEVICE / BROWSER INFORMATION */

    $userAgent =
        $_SERVER["HTTP_USER_AGENT"]
        ?? "Unknown";


    /* SIMPLE DEVICE DETECTION */

    if (
        preg_match(
            "/android/i",
            $userAgent
        )
    ) {

        $device = "Android";

    } elseif (
        preg_match(
            "/iphone|ipad|ipod/i",
            $userAgent
        )
    ) {

        $device = "iOS";

    } elseif (
        preg_match(
            "/windows/i",
            $userAgent
        )
    ) {

        $device = "Windows Desktop";

    } elseif (
        preg_match(
            "/macintosh|mac os/i",
            $userAgent
        )
    ) {

        $device = "Mac";

    } else {

        $device = "Other Device";

    }


    /* IP ADDRESS */

    $ip_address =
        $_SERVER["REMOTE_ADDR"]
        ?? null;


    /* INSERT ACTIVITY */

    $stmt = $mysqli->prepare("
        INSERT INTO user_activity_logs
        (
            user_id,
            activity,
            device,
            ip_address
        )
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "isss",
        $user_id,
        $activity,
        $device,
        $ip_address
    );

    $stmt->execute();
    $stmt->close();


    /* UPDATE LAST LOGIN / ACTIVITY */

    $stmt = $mysqli->prepare("
        UPDATE parent_users
        SET last_login = NOW()
        WHERE id = ?
    ");

    $stmt->bind_param(
        "i",
        $user_id
    );

    $stmt->execute();
    $stmt->close();

}

?>