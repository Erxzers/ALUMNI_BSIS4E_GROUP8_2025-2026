<?php
session_start();

if (!isset($_SESSION['username'])) {
    echo "no_session";
    exit;
}

$conn = new mysqli("localhost", "u759721780_alumnicaps", "@Group8e", "u759721780_alumni_system");
if ($conn->connect_error) {
    echo "db_error";
    exit;
}

$username = $_SESSION['username'];

// Toggle publish status
$stmt = $conn->prepare("
    UPDATE user_profiles
    SET is_published = IF(is_published = 1, 0, 1)
    WHERE username = ?
");
if (!$stmt) {
    echo "stmt_error";
    $conn->close();
    exit;
}

$stmt->bind_param("s", $username);
$stmt->execute();

if ($stmt->affected_rows > 0) {

    $check = $conn->prepare("SELECT is_published FROM user_profiles WHERE username = ? LIMIT 1");
    if (!$check) {
        echo "stmt_error";
        $stmt->close();
        $conn->close();
        exit;
    }

    $check->bind_param("s", $username);
    $check->execute();

    $result = $check->get_result();
    $row = $result ? $result->fetch_assoc() : null;

    if ($row && (int)$row["is_published"] === 1) {
        echo "published";
    } else {
        echo "unpublished";
    }

    $check->close();

} else {
    // Either username not found OR update didn’t change anything
    // (most likely not found)
    echo "not_found";
}

$stmt->close();
$conn->close();
?>
