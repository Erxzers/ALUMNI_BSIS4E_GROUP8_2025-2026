<?php
session_start();
require_once "db_connect.php";

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo "not_logged_in";
    exit();
}

date_default_timezone_set('Asia/Manila');

function sendReminderEmail($toEmail, $fullname = '') {
    $toEmail = trim($toEmail);

    if ($toEmail === "" || !filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    $subject = "Reminder to Update Your Alumni Profile Information";

    $message = "
Hello" . ($fullname !== "" ? " {$fullname}" : "") . ",

Good day!

This is a friendly reminder from the Alumni Information and Graduation Data Monitoring System.

We encourage you to update your alumni profile information so that your records remain accurate and complete. Keeping your details updated helps improve alumni tracking, communication, and graduate monitoring.

Please log in to the system and review or update your profile at your earliest convenience.

Thank you for your participation.

Best regards,
Bulacan Polytechnic College
Alumni Information and Graduation Data Monitoring System
";

    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/plain; charset=UTF-8\r\n";
    $headers .= "From: Bulacan Polytechnic College <no-reply@alumnicapstone.com>\r\n";

    return mail($toEmail, $subject, $message, $headers);
}

function saveUserNotification($mysqli, $username, $message) {
    $username = trim($username);
    $message  = trim($message);

    if ($username === '' || $message === '') {
        return false;
    }

    $createdAt = date('Y-m-d H:i:s');

    $stmt = $mysqli->prepare("INSERT INTO user_notifications (username, message, is_read, created_at) VALUES (?, ?, 0, ?)");
    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("sss", $username, $message, $createdAt);
    $ok = $stmt->execute();
    $stmt->close();

    return $ok;
}

function getUsernameByEmail($mysqli, $email) {
    $email = trim($email);
    if ($email === '') return '';

    $stmt = $mysqli->prepare("SELECT username FROM user_profiles WHERE TRIM(email) = ? LIMIT 1");
    if (!$stmt) {
        return '';
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    $username = '';
    if ($row = $result->fetch_assoc()) {
        $username = trim($row['username'] ?? '');
    }

    $stmt->close();
    return $username;
}

/* -----------------------------------
   BULK SEND
----------------------------------- */
if (isset($_POST['bulk']) && $_POST['bulk'] == "1") {
    $emails = json_decode($_POST['emails'] ?? '[]', true);
    $usernames = json_decode($_POST['usernames'] ?? '[]', true);

    if (!is_array($emails) || count($emails) === 0) {
        echo "no_emails";
        exit();
    }

    $sent = 0;

    foreach ($emails as $i => $email) {
        $email = trim($email);
        $fullname = trim($usernames[$i] ?? '');

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            continue;
        }

        if (sendReminderEmail($email, $fullname)) {
            $sent++;

            $accountUsername = getUsernameByEmail($mysqli, $email);
            if ($accountUsername !== '') {
                saveUserNotification(
                    $mysqli,
                    $accountUsername,
                    "Admin sent you a reminder to update your alumni profile information."
                );
            }
        }
    }

    if ($sent > 0) {
        echo "success";
    } else {
        echo "mail_failed";
    }
    exit();
}

/* -----------------------------------
   SINGLE SEND
----------------------------------- */
$email = trim($_POST['email'] ?? '');
$username = trim($_POST['username'] ?? '');

if ($email === '') {
    echo "no_email";
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "invalid_email";
    exit();
}

if (sendReminderEmail($email, $username)) {
    $accountUsername = getUsernameByEmail($mysqli, $email);

    if ($accountUsername !== '') {
        saveUserNotification(
            $mysqli,
            $accountUsername,
            "Admin sent you a reminder to update your alumni profile information."
        );
    }

    echo "success";
} else {
    echo "mail_failed";
}
?>