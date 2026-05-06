<?php
require_once "db_connect.php";
require_once "send_student_id_recovery_email.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "server_error";
    exit;
}

$last_name  = trim($_POST["last_name"] ?? "");
$first_name = trim($_POST["first_name"] ?? "");
$mi         = trim($_POST["middle_initial"] ?? "");
$course     = trim($_POST["course"] ?? "");
$campus     = trim($_POST["campus"] ?? "");
$grad_year  = (int) ($_POST["grad_year"] ?? 0);
$email_to   = trim($_POST["email"] ?? "");

if ($last_name === "" || $first_name === "" || $course === "" || $campus === "" || $grad_year === 0 || $email_to === "") {
    echo "server_error";
    exit;
}

/* =========================
   STEP 1 — VERIFY IDENTITY (alumni)
========================= */
$verify = $mysqli->prepare("
    SELECT student_id
    FROM alumni
    WHERE LOWER(TRIM(last_name))  = LOWER(TRIM(?))
      AND LOWER(TRIM(first_name)) = LOWER(TRIM(?))
      AND (TRIM(middle_initial) = TRIM(?) OR middle_initial IS NULL OR middle_initial = '')
      AND LOWER(TRIM(course))     = LOWER(TRIM(?))
      AND LOWER(TRIM(campus))     = LOWER(TRIM(?))
      AND date_graduated BETWEEN CONCAT(?, '-01-01') AND CONCAT(?, '-12-31')
    LIMIT 1
");

if (!$verify) { echo "server_error"; exit; }

$verify->bind_param(
    "sssssii",
    $last_name,
    $first_name,
    $mi,
    $course,
    $campus,
    $grad_year,
    $grad_year
);

if (!$verify->execute()) { echo "server_error"; exit; }

$res = $verify->get_result();
if (!$res || $res->num_rows !== 1) {
    echo "not_matched";
    exit;
}

$row = $res->fetch_assoc();
$student_id = $row["student_id"] ?? "";

if ($student_id === "") {
    echo "server_error";
    exit;
}

/* =========================
   OPTIONAL SECURITY CHECK
   If user_profiles has an email saved, require it to match.
   Remove this block if you want to allow sending to any entered email.
========================= */
$profile = $mysqli->prepare("SELECT email FROM user_profiles WHERE student_id = ? LIMIT 1");
if ($profile) {
    $profile->bind_param("s", $student_id);
    if ($profile->execute()) {
        $profileRes = $profile->get_result();
        if ($profileRes && $profileRes->num_rows === 1) {
            $savedEmail = trim(($profileRes->fetch_assoc()["email"] ?? ""));
            if ($savedEmail !== "" && strcasecmp($savedEmail, $email_to) !== 0) {
                echo "not_matched";
                exit;
            }
        }
    }
}

/* =========================
   STEP 2 — SEND STUDENT ID EMAIL
========================= */
sendStudentIdRecoveryEmail($email_to, $student_id);

echo "matched";
exit;
?>
