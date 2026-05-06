<?php
session_start();

if (!isset($_SESSION['username'])) {
    echo "User not logged in";
    exit;
}

$username = $_SESSION['username'];

if (!isset($_FILES['profile_pic']) || $_FILES['profile_pic']['error'] !== 0) {
    echo "No file selected";
    exit;
}

// Connect to DB
include "db_connect.php";

// Fetch current profile pic to delete old picture later (if any)
$stmt = $mysqli->prepare("SELECT profile_pic FROM user_profiles WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$profile = $result ? $result->fetch_assoc() : null;
$oldPic = ($profile && !empty($profile['profile_pic'])) ? $profile['profile_pic'] : "";
$stmt->close();


// --- HANDLE UPLOAD ---
$file = $_FILES['profile_pic'];
$targetDir = "uploads/";

if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
}

// Prevent filename conflict
$newFileName = uniqid() . "_" . basename($file["name"]);
$targetFile = $targetDir . $newFileName;

if (move_uploaded_file($file["tmp_name"], $targetFile)) {

    // Delete old profile pic if it exists (and is a real file)
    if (!empty($oldPic) && file_exists($oldPic)) {
        unlink($oldPic);
    }

    // ✅ IMPORTANT FIX:
    // If user_profile row does not exist yet, INSERT it.
    // If it exists, UPDATE it.
    $check = $mysqli->prepare("SELECT id FROM user_profiles WHERE username = ? LIMIT 1");
    $check->bind_param("s", $username);
    $check->execute();
    $checkRes = $check->get_result();
    $exists = ($checkRes && $checkRes->num_rows > 0);
    $check->close();

    if ($exists) {
        // Update existing row
        $update = $mysqli->prepare("UPDATE user_profiles SET profile_pic = ? WHERE username = ?");
        $update->bind_param("ss", $targetFile, $username);
        $update->execute();
        $update->close();
    } else {
        // Insert new row (so you don't need to click Edit Profile first)
        $insert = $mysqli->prepare("INSERT INTO user_profiles (username, profile_pic) VALUES (?, ?)");
        $insert->bind_param("ss", $username, $targetFile);
        $insert->execute();
        $insert->close();
    }

    echo "success";

} else {
    echo "Error uploading file";
}

$mysqli->close();
?>
