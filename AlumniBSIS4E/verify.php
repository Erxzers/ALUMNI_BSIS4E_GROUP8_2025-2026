<?php
require_once "db_connect.php";

$token = $_GET["token"] ?? "";

if (!$token) {
    die("Invalid verification link.");
}

/* =========================
   FIND REQUEST BY TOKEN
========================= */
$stmt = $mysqli->prepare("
    SELECT * FROM account_requests
    WHERE email_token = ?
      AND token_expiry > NOW()
      AND is_verified = 0
");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Verification link is invalid or expired.");
}

$user = $result->fetch_assoc();

/* =========================
   CREATE REAL ACCOUNT
========================= */
$insert = $mysqli->prepare("
    INSERT INTO alumni_accounts (
        student_id,
        username,
        email,
        password,
        created_at
    ) VALUES (?, ?, ?, ?, NOW())
");

$username = $user["student_id"];

$insert->bind_param(
    "ssss",
    $user["student_id"],
    $username,
    $user["email"],
    $user["password"]
);

if (!$insert->execute()) {
    die("Failed to create account.");
}
$insert->close();

/* =========================
   REMOVE REQUEST (CLEAN)
========================= */
$delete = $mysqli->prepare("
    DELETE FROM account_requests WHERE id = ?
");
$delete->bind_param("i", $user["id"]);
$delete->execute();
$delete->close();

/* =========================
   SUCCESS MESSAGE
========================= */
echo "
<h2>✅ Email Verified Successfully</h2>
<p>Your alumni account is now active.</p>
<a href='index.php'>Click here to Login</a>
";
?>
