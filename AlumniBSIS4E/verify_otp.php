<?php
session_start();
require_once "db_connect.php";
require_once "send_account_created_email.php";

header("Content-Type: text/plain; charset=UTF-8");

function normalizeCampus($campus) {
    $campus = trim($campus);
    $campus = preg_replace('/\s+/', ' ', $campus);
    $lower = strtolower($campus);

    $map = [
        'malolos' => 'Malolos',
        'pandi' => 'Pandi',
        'obando' => 'Obando',
        'bocaue' => 'Bocaue',
        'san rafael' => 'San Rafael',
        'sanrafael' => 'San Rafael',
        'san miguel' => 'San Miguel',
        'sanmiguel' => 'San Miguel',
        'sjdm' => 'SJDM',
        'san jose del monte' => 'SJDM'
    ];

    return $map[$lower] ?? $campus;
}

$otp_input = trim($_POST['otp'] ?? '');

if (!isset($_SESSION['pending_reg'])) {
    echo "no_pending";
    exit;
}

$pending = $_SESSION['pending_reg'];

if (time() > $pending['expires_at']) {
    unset($_SESSION['pending_reg']);
    echo "otp_expired";
    exit;
}

if ($otp_input === '' || !password_verify($otp_input, $pending['otp_hash'])) {
    echo "otp_invalid";
    exit;
}

$id = $pending['student_id'];
$userEmail = $pending['email'];

$plainPass = "@mastudent01";
$passHash  = $plainPass; 

$last  = $pending['last_name'] ?? '';
$first = $pending['first_name'] ?? '';
$mi    = $pending['middle_initial'] ?? '';
$course = $pending['course'] ?? '';
$campus = normalizeCampus($pending['campus'] ?? '');
$grad_year = $pending['grad_year'] ?? '';

$fullName = trim($first . " " . ($mi !== '' ? $mi . " " : "") . $last);

try {
    
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    
    $checkAcc = $mysqli->prepare("SELECT id FROM alumni_accounts WHERE username=?");
    $checkAcc->bind_param("s", $id);
    $checkAcc->execute();
    $checkAcc->store_result();

    if ($checkAcc->num_rows > 0) {
       
        unset($_SESSION['pending_reg']);
        echo "created";
        exit;
    }

    
    $create = $mysqli->prepare("
        INSERT IGNORE INTO alumni_accounts (student_id, username, password_hash, created_at)
        VALUES (?, ?, ?, NOW())
    ");
    $create->bind_param("sss", $id, $id, $passHash);
    $create->execute();

    
    $insertProfile = $mysqli->prepare("
        INSERT INTO user_profiles (student_id, username, name, email, program, year, campus, is_published)
        VALUES (?, ?, ?, ?, ?, ?, ?, 0)
        ON DUPLICATE KEY UPDATE
            campus = VALUES(campus)
    ");
    $insertProfile->bind_param("sssssss", $id, $id, $fullName, $userEmail, $course, $grad_year, $campus);
    $insertProfile->execute();

} catch (Throwable $e) {
   
    error_log("verify_otp error: " . $e->getMessage());
    echo "server_error";
    exit;
}


sendAccountCreatedEmail($userEmail, $id, $plainPass);


unset($_SESSION['pending_reg']);

echo "created";
exit;
?>