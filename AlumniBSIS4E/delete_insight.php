<?php
session_start();
require "db_connect.php"; // $mysqli

if (!isset($_SESSION['user_id'])) {
    echo "not_logged_in";
    exit;
}

if (!isset($_POST['id']) || empty($_POST['id'])) {
    echo "not_found";
    exit;
}

$user_id = $_SESSION['user_id'];
$id = intval($_POST['id']);

$check = $mysqli->prepare("SELECT id FROM insights WHERE id = ? AND user_id = ?");
$check->bind_param("ii", $id, $user_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    $verify = $mysqli->prepare("SELECT id FROM insights WHERE id = ?");
    $verify->bind_param("i", $id);
    $verify->execute();
    $verifyResult = $verify->get_result();

    if ($verifyResult->num_rows === 0) {
        echo "not_found";
    } else {
        echo "not_owner";
    }
    exit;
}

$delete = $mysqli->prepare("DELETE FROM insights WHERE id = ? AND user_id = ?");
$delete->bind_param("ii", $id, $user_id);

if ($delete->execute()) {
    echo "success";
} else {
    echo "error";
}
?>