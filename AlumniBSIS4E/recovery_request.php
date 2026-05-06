<?php
require_once "db_connect.php";
require_once "send_recovery_email.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "server_error";
    exit;
}

$student_id = trim($_POST["student_id"] ?? "");
$last_name  = trim($_POST["last_name"] ?? "");
$first_name = trim($_POST["first_name"] ?? "");
$mi         = trim($_POST["middle_initial"] ?? "");
$course     = trim($_POST["course"] ?? "");
$campus     = trim($_POST["campus"] ?? "");
$grad_year  = (int) ($_POST["grad_year"] ?? 0);
$email_to   = trim($_POST["email"] ?? "");

if ($student_id === "" || $last_name === "" || $first_name === "" || $course === "" || $campus === "" || $grad_year === 0 || $email_to === "") {
    echo "server_error";
    exit;
}

/* =========================
   STEP 1 — VERIFY IDENTITY (alumni)
========================= */
$verify = $mysqli->prepare("
    SELECT student_id
    FROM alumni
    WHERE student_id = ?
      AND LOWER(TRIM(last_name)) = LOWER(TRIM(?))
      AND LOWER(TRIM(first_name)) = LOWER(TRIM(?))
      AND (TRIM(middle_initial) = TRIM(?) OR middle_initial IS NULL OR middle_initial = '')
      AND LOWER(TRIM(course)) = LOWER(TRIM(?))
      AND LOWER(TRIM(campus)) = LOWER(TRIM(?))
      AND date_graduated BETWEEN CONCAT(?, '-01-01') AND CONCAT(?, '-12-31')
");

if (!$verify) { echo "server_error"; exit; }

$verify->bind_param(
    "ssssssii",
    $student_id,
    $last_name,
    $first_name,
    $mi,
    $course,
    $campus,
    $grad_year,
    $grad_year
);

if (!$verify->execute()) { echo "server_error"; exit; }

$verify->store_result();
if ($verify->num_rows !== 1) {
    echo "not_matched";
    exit;
}

/* =========================
   OPTIONAL SECURITY CHECK
   Only send to the email saved in user_profiles (if exists).
   If you DON'T want this restriction, you can remove this block.
========================= */
$profile = $mysqli->prepare("SELECT email FROM user_profiles WHERE student_id = ? LIMIT 1");
if ($profile) {
    $profile->bind_param("s", $student_id);
    if ($profile->execute()) {
        $profileRes = $profile->get_result();
        if ($profileRes && $profileRes->num_rows === 1) {
            $row = $profileRes->fetch_assoc();
            $savedEmail = trim($row["email"] ?? "");

            // if there is a saved email, require it to match
            if ($savedEmail !== "" && strcasecmp($savedEmail, $email_to) !== 0) {
                // Don’t reveal the saved email; just say not matched.
                echo "not_matched";
                exit;
            }
        }
    }
}

/* =========================
   STEP 2 — GET ACCOUNT (alumni_accounts)
========================= */
$acc = $mysqli->prepare("
    SELECT username, password_hash
    FROM alumni_accounts
    WHERE student_id = ?
    LIMIT 1
");

if (!$acc) { echo "server_error"; exit; }

$acc->bind_param("s", $student_id);

if (!$acc->execute()) { echo "server_error"; exit; }

$accRes = $acc->get_result();
if (!$accRes || $accRes->num_rows !== 1) {
    echo "no_account";
    exit;
}

$account  = $accRes->fetch_assoc();
$username = $account["username"];
$password = $account["password_hash"]; // (plain in your setup)


sendRecoveryEmail($email, $username, $password);

echo "matched";
exit;
?>
