<?php
require "db_connect.php";

$token = $_GET["token"] ?? "";
if (!$token) die("Invalid link.");

/* 1️⃣ Find the pending request */
$q = $mysqli->prepare("
    SELECT * FROM account_requests
    WHERE email_token=? AND token_expiry > NOW() AND is_verified=0
");
$q->bind_param("s", $token);
$q->execute();
$res = $q->get_result();

if ($res->num_rows === 0) {
    die("Verification link invalid or expired.");
}

$user = $res->fetch_assoc();

/* 2️⃣ SECURITY: CHECK AGAINST ALUMNI MASTER LIST */
$checkAlumni = $mysqli->prepare("
    SELECT id FROM alumni
    WHERE student_id = ? AND full_name = ? AND email = ?
");
$checkAlumni->bind_param(
    "sss",
    $user["student_id"],
    $user["full_name"],
    $user["email"]
);
$checkAlumni->execute();
$checkAlumni->store_result();

if ($checkAlumni->num_rows === 0) {
    die("Your information does not match our alumni records.");
}
$checkAlumni->close();

/* 3️⃣ Prevent duplicate accounts */
$checkDup = $mysqli->prepare("
    SELECT id FROM alumni_accounts
    WHERE student_id = ? OR email = ?
");
$checkDup->bind_param("ss", $user["student_id"], $user["email"]);
$checkDup->execute();
$checkDup->store_result();

if ($checkDup->num_rows > 0) {
    die("Account already verified. Please login.");
}
$checkDup->close();

/* 4️⃣ Move to alumni_accounts */
$ins = $mysqli->prepare("
    INSERT INTO alumni_accounts 
    (student_id, username, email, password, created_at)
    VALUES (?, ?, ?, ?, NOW())
");

$username = $user["email"];

$ins->bind_param(
    "ssss",
    $user["student_id"],
    $username,
    $user["email"],
    $user["password"]
);
$ins->execute();
$ins->close();

/* 5️⃣ Clean up */
$del = $mysqli->prepare("DELETE FROM account_requests WHERE id=?");
$del->bind_param("i", $user["id"]);
$del->execute();
$del->close();

?>

<h2>✅ Email Verified</h2>
<p>Your account is now active.</p>
<a href='index.php'>Login</a>
