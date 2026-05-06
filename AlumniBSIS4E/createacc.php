<?php
session_start();
require_once "db_connect.php";

/* safe input */
$id        = trim($_POST['student_id'] ?? '');
$last      = trim($_POST['last_name'] ?? '');
$first     = trim($_POST['first_name'] ?? '');
$mi        = trim($_POST['middle_initial'] ?? '');
$course    = trim($_POST['course'] ?? '');
$campus    = trim($_POST['campus'] ?? '');
$grad_year = (int) ($_POST['grad_year'] ?? 0);


$userEmail = trim($_POST['email'] ?? '');

if ($id === '' || $last === '' || $first === '' || $course === '' || $campus === '' || $grad_year === 0 || $userEmail === '') {
    echo "missing_fields";
    exit;
}

/* ===== STEP 1: VERIFY IN OFFICIAL alumni TABLE (NO EMAIL HERE) ===== */
$verify = $mysqli->prepare("
    SELECT student_id FROM alumni
    WHERE student_id = ?
    AND LOWER(TRIM(last_name)) = LOWER(TRIM(?))
    AND LOWER(TRIM(first_name)) = LOWER(TRIM(?))
    AND (TRIM(middle_initial) = TRIM(?) OR middle_initial IS NULL OR middle_initial = '')
    AND LOWER(TRIM(course)) = LOWER(TRIM(?))
    AND LOWER(TRIM(campus)) = LOWER(TRIM(?))
    AND date_graduated BETWEEN CONCAT(?, '-01-01') AND CONCAT(?, '-12-31')
");

if (!$verify) {
    echo "server_error";
    exit;
}

$verify->bind_param("ssssssii", $id, $last, $first, $mi, $course, $campus, $grad_year, $grad_year);

if (!$verify->execute()) {
    echo "server_error";
    exit;
}

$verify->store_result();

if ($verify->num_rows === 0) {
    echo "not_found";
    exit;
}

/* ===== STEP 2: CHECK IF ACCOUNT ALREADY EXISTS ===== */
$checkAcc = $mysqli->prepare("SELECT id FROM alumni_accounts WHERE username=?");
if (!$checkAcc) {
    echo "server_error";
    exit;
}

$checkAcc->bind_param("s", $id);

if (!$checkAcc->execute()) {
    echo "server_error";
    exit;
}

$checkAcc->store_result();

if ($checkAcc->num_rows > 0) {
    // ✅ IMPORTANT: DO NOT SEND EMAIL HERE
    // The email must only happen in recovery_request.php after "SUBMIT REQUEST"
    echo "exists";
    exit;
}

/* ===== STEP 3 (OTP FIRST): SEND CODE THEN STOP ===== */
$otp        = random_int(100000, 999999); // 6-digit
$otp_hash   = password_hash((string)$otp, PASSWORD_DEFAULT);
$expires_at = time() + (10 * 60); // 10 minutes

$_SESSION['pending_reg'] = [
    "student_id"     => $id,
    "last_name"      => $last,
    "first_name"     => $first,
    "middle_initial" => $mi,
    "course"         => $course,
    "campus"         => $campus,
    "grad_year"      => $grad_year,
    "email"          => $userEmail,
    "otp_hash"       => $otp_hash,
    "expires_at"     => $expires_at
];

session_write_close();

/* ===== SEND OTP EMAIL ===== */
$subject = "Alumni Email Verification Code";
$message = "Hello Alumni,\n\nYour verification code is: $otp\n\nThis code will expire in 10 minutes.\n\nIf you did not request this, please ignore this email.\n";

$headers  = "From: no-reply@alumnicapstone.com\r\n";
$headers .= "Reply-To: no-reply@alumnicapstone.com\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

@mail($userEmail, $subject, $message, $headers);

echo "otp_sent";
exit;
?>
