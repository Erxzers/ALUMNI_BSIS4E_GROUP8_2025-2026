<?php
session_start();
require_once "db_connect.php";

if (!isset($_SESSION['user_id'])) {
    echo "not_logged_in";
    exit;
}

$user_id = $_SESSION['user_id'];
$group = trim($_POST['group'] ?? '');
$content = trim($_POST['content'] ?? '');

if ($group === '' || $content === '') {
    echo "missing_fields";
    exit;
}

$upload_dir = "uploads/community/";

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$filePath = "";
if (!empty($_FILES['image']['name'])) {
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $fileName = "grp_" . time() . "_" . rand(1000,9999) . "." . $ext;
    $filePath = $upload_dir . $fileName;

    move_uploaded_file($_FILES['image']['tmp_name'], $filePath);
}

$stmt = $mysqli->prepare("
    INSERT INTO community_posts (user_id, group_type, content, image)
    VALUES (?, ?, ?, ?)
");

$stmt->bind_param("isss", $user_id, $group, $content, $filePath);

echo $stmt->execute() ? "success" : "db_error";
$stmt->close();
?>
