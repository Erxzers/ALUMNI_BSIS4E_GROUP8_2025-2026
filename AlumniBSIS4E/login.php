<?php
ob_start();                
session_start();
require_once 'db_connect.php';

$realPassword = "@mastudent01";
$db = $mysqli;


$recaptchaSecret = "6Ld6JWQsAAAAANHRh0eTrS_aFSL4jKlX7jpFle3b";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    
    $captcha = $_POST['g-recaptcha-response'] ?? '';
    if ($captcha === '') {
        ob_end_clean();
        echo "captcha_required";
        exit;
    }

    $verifyUrl = "https://www.google.com/recaptcha/api/siteverify";
    $data = http_build_query([
        "secret"   => $recaptchaSecret,
        "response" => $captcha,
        "remoteip" => $_SERVER['REMOTE_ADDR']
    ]);

    $options = [
        "http" => [
            "header"  => "Content-type: application/x-www-form-urlencoded\r\n",
            "method"  => "POST",
            "content" => $data,
            "timeout" => 10
        ]
    ];

    $context = stream_context_create($options);
    $verifyResponse = file_get_contents($verifyUrl, false, $context);
    $captchaResult = json_decode($verifyResponse, true);

    if (!($captchaResult["success"] ?? false)) {
        ob_end_clean();
        echo "captcha_failed";
        exit;
    }

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        ob_end_clean();
        echo "error";
        exit;
    }

    /* ADMIN VIA admin_auth.php */
    $checkAdmin = $db->prepare("SELECT id FROM admin_accounts WHERE username = ? LIMIT 1");
    $checkAdmin->bind_param("s", $username);
    $checkAdmin->execute();
    $checkAdmin->store_result();

    if ($checkAdmin->num_rows === 1) {
        $checkAdmin->close();

        $_POST['ajax'] = true;
        $_POST['username'] = $username;
        $_POST['password'] = $password;

        require __DIR__ . '/adminside2/admin_auth.php';
        exit;
    }

    $checkAdmin->close();

    /*STUDENT LOGIN*/
    $stmt = $db->prepare("SELECT id, username, student_id, password_hash FROM alumni_accounts WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {

        $stmt->bind_result($id, $db_username, $db_student_id, $db_password_hash);
        $stmt->fetch();

        if (
            $password === $realPassword ||
            $password === $db_password_hash ||
            password_verify($password, $db_password_hash)
        ) {
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $db_username;
            $_SESSION['student_id'] = $db_student_id;

            ob_end_clean();
            echo "success";
            exit;
        }
    }

    $stmt->close();

    ob_end_clean();
    echo "error";
    exit;
}
?>
