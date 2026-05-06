<?php
session_start();

require_once __DIR__ . "/../db_connect.php";
require_once __DIR__ . "/activity.php";

$isAjax = isset($_POST['ajax']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = $mysqli->prepare("SELECT * FROM admin_accounts WHERE username = ? LIMIT 1");
    if (!$stmt) {
        die("Prepare failed: " . $mysqli->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();
    $admin  = $result->fetch_assoc();

    // ✅ KEEP YOUR ORIGINAL PASSWORD CHECK (no other changes)
    if ($admin && $password === $admin['password']) {

        // Set all inactive
        $mysqli->query("UPDATE admin_accounts SET status = 'inactive'");

        // Set this admin active
        $setActive = $mysqli->prepare("UPDATE admin_accounts SET status = 'active' WHERE id = ?");
        $setActive->bind_param("i", $admin['id']);
        $setActive->execute();
        $setActive->close();

        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username']  = $admin['username'];
        $_SESSION['admin_id']        = $admin['id'];

        // ✅ ADD THESE (this is what your dashboard needs)
        $_SESSION['admin_campus']    = $admin['campus'] ?? 'Malolos';
        $_SESSION['admin_role']      = $admin['role'] ?? '';

        add_activity("Admin '{$admin['username']}' logged in successfully.");

        if ($isAjax) {
            echo "admin";
        } else {
            header("Location: index.php"); // admin dashboard
        }
        exit();
    }

    add_activity("Failed login attempt for username: {$username}");

    if ($isAjax) {
        echo "error";
    } else {
        header("Location: login.php?error=1");
    }
    exit();
}
?>
