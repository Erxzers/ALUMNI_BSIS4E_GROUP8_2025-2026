<?php
function log_admin_activity(mysqli $mysqli, string $adminUsername, string $activityText): void
{
    $stmt = $mysqli->prepare("
        INSERT INTO admin_activity_logs 
        (admin_username, activity_text) 
        VALUES (?, ?)
    ");

    if (!$stmt) return;

    $stmt->bind_param("ss", $adminUsername, $activityText);
    $stmt->execute();
    $stmt->close();
}
