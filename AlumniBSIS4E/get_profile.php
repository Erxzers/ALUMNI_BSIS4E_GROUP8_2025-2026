<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

$host   = "localhost";
$user   = "u759721780_alumnicaps";
$pass   = "@Group8e";
$dbname = "u759721780_alumni_system";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    echo json_encode(["error" => "Connection failed"]);
    exit;
}

if (!isset($_SESSION['username'])) {
    echo json_encode([]);
    exit;
}

$username = $conn->real_escape_string($_SESSION['username']);

$sql = "
    SELECT 
      name, email, phone, address,
      birth_date, age, civil_status,
      program, year, campus,
      company, company_address,
      date_started, employment_status, role,
      job, other_job_title, experience, salary,
      time_before_first_job,
      unemployment_reason,
      looking_for_work,
      pursuing_further_studies,
      facebook, linkedin,
      profile_pic,
      is_published
    FROM user_profiles
    WHERE username='$username'
    LIMIT 1
";

$result = $conn->query($sql);
if (!$result) {
    echo json_encode(["error" => $conn->error]);
    $conn->close();
    exit;
}

$data = $result->fetch_assoc();
echo json_encode($data ? $data : []);

$conn->close();
?>