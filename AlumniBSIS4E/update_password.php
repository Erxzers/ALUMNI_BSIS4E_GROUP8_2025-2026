<?php
session_start();
header('Content-Type: text/plain; charset=utf-8');

require_once 'db_connect.php'; // $mysqli

$current = $_POST['currentPassword'] ?? null;
$newPass = $_POST['newPassword'] ?? null;

if (!$current || !$newPass) {
    echo "error:missing_fields";
    exit;
}

// Determine logged-in user
$userId = null;

if (!empty($_SESSION['username'])) {

    $username = $_SESSION['username'];
    $stmt = $mysqli->prepare("SELECT id FROM alumni_accounts WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();    // REQUIRED ON HOSTINGER

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($foundId);
        $stmt->fetch();
        $userId = $foundId;
    }
    $stmt->close();
}

if (!$userId) {
    echo "no_session";
    exit;
}

// FETCH CURRENT PASSWORD
$stmt = $mysqli->prepare("SELECT password_hash FROM alumni_accounts WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->store_result();     // REQUIRED ON HOSTINGER

if ($stmt->num_rows === 0) {
    echo "error:no_user";
    exit;
}

$stmt->bind_result($storedPassword);
$stmt->fetch();
$stmt->close();

// CHECK IF CURRENT PASSWORD MATCHES
if ($current !== $storedPassword) {
    echo "incorrect";
    exit;
}

// UPDATE WITH NEW PASSWORD
$upd = $mysqli->prepare("UPDATE alumni_accounts SET password_hash = ? WHERE id = ?");
$upd->bind_param("si", $newPass, $userId);

if ($upd->execute()) {
    echo "success";
} else {
    echo "error:" . $mysqli->error;
}

$upd->close();
exit;
?>
