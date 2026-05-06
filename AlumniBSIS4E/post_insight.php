<?php
session_start();
require_once "db_connect.php";  // This gives $mysqli

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    echo "not_logged_in";
    exit;
}

$user_id = $_SESSION['user_id'];

// Validate fields
$title = trim($_POST['title'] ?? '');
$type = trim($_POST['type'] ?? '');
$company = trim($_POST['company'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($title === '' || $type === '' || $description === '') {
    echo "missing_fields";
    exit;
}

// Handle image upload
$upload_dir = "uploads/insights/";

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$img = $_FILES['image'] ?? null;

if (!$img || $img['error'] !== 0) {
    echo "image_error";
    exit;
}

$ext = pathinfo($img['name'], PATHINFO_EXTENSION);
$filename = "ins_" . time() . "_" . rand(1000,9999) . "." . $ext;
$destination = $upload_dir . $filename;

move_uploaded_file($img['tmp_name'], $destination);

// Insert to DB
$stmt = $mysqli->prepare("
    INSERT INTO insights (user_id, type, title, company, description, image)
    VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->bind_param("isssss", $user_id, $type, $title, $company, $description, $destination);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "db_error";
}

$stmt->close();
?>
