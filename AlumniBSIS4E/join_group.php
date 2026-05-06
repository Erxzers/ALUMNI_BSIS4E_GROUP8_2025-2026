<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) { echo 'not_logged_in'; exit; }
$user_id = intval($_SESSION['user_id']);
$group_id = intval($_POST['group_id'] ?? 0);
if (!$group_id) { echo 'invalid_group'; exit; }

// try insert, ignore duplicates
$stmt = $mysqli->prepare("INSERT IGNORE INTO group_members (group_id, user_id) VALUES (?,?)");
$stmt->bind_param("ii",$group_id,$user_id);
if ($stmt->execute()) echo 'success'; else echo 'db_error: '.$mysqli->error;
$stmt->close();
?>