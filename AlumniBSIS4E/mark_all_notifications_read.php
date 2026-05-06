<?php
session_start();
require_once "db_connect.php";
date_default_timezone_set('Asia/Manila');


if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    echo "not_logged_in";
    exit;
}

$username = trim($_SESSION['username']);

$stmt = $mysqli->prepare("
    UPDATE user_notifications
    SET is_read = 1
    WHERE username = ? AND is_read = 0
");
$stmt->bind_param("s", $username);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "error";
}

$stmt->close();
?>