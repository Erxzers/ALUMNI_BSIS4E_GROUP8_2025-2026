<?php
session_start();
require_once "db_connect.php";
date_default_timezone_set('Asia/Manila');

if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    echo "not_logged_in";
    exit;
}

$id = intval($_POST['id'] ?? 0);
$username = trim($_SESSION['username']);

if ($id <= 0) {
    echo "invalid_id";
    exit;
}

$stmt = $mysqli->prepare("
    UPDATE user_notifications
    SET is_read = 1
    WHERE id = ? AND username = ?
");
$stmt->bind_param("is", $id, $username);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "error";
}

$stmt->close();
?>