<?php
session_start();
require_once 'db_connect.php';
if (!isset($_SESSION['user_id'])) { echo 'not_logged_in'; exit; }
$user_id = intval($_SESSION['user_id']);
$group_id = intval($_POST['group_id'] ?? 0);
if (!$group_id) { echo 'invalid_group'; exit; }

$stmt = $mysqli->prepare("DELETE FROM group_members WHERE group_id=? AND user_id=?");
$stmt->bind_param("ii",$group_id,$user_id);
if ($stmt->execute()) echo 'success'; else echo 'db_error';
$stmt->close();
?>