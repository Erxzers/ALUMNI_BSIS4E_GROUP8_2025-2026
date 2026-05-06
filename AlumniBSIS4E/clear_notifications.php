<?php
session_start();
require_once "db_connect.php";

if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    echo "not_logged_in";
    exit;
}

$username = trim($_SESSION['username']);

$stmt = $mysqli->prepare("DELETE FROM user_notifications WHERE username = ?");
$stmt->bind_param("s", $username);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "error";
}

$stmt->close();
?>