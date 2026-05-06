<?php
session_start();

$host = "localhost";
$user = "u759721780_alumnicaps";
$pass = "@Group8e";
$dbname = "u759721780_alumni_system";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['username'])) {
    echo "User not logged in";
    exit;
}

$username = $conn->real_escape_string($_SESSION['username']);

function calcAgeFromBirthDate($birthDate) {
    if (!$birthDate) return null;

    try {
        $dob = new DateTime($birthDate);
        $today = new DateTime();
        return $today->diff($dob)->y;
    } catch (Exception $e) {
        return null;
    }
}

$fields = [
    'name','email','phone','address',
    'birth_date','age','civil_status',
    'program','year','campus',
    'facebook','linkedin',
    'company','company_address',
    'date_started','employment_status','role',
    'job','other_job_title','experience','salary',
    'time_before_first_job',
    'unemployment_reason',
    'looking_for_work',
    'pursuing_further_studies'
];

$posted = [];
foreach ($fields as $f) {
    if (isset($_POST[$f])) {
        $value = trim($_POST[$f]);

        if ($f === 'date_started' && $value !== "" && preg_match('/^\d{4}-\d{2}$/', $value)) {
            $value .= "-01";
        }

        $posted[$f] = $value;
    }
}

/* AUTO-CALCULATE AGE FROM BIRTH DATE */
if (isset($posted['birth_date']) && $posted['birth_date'] !== '') {
    $calculatedAge = calcAgeFromBirthDate($posted['birth_date']);
    $posted['age'] = ($calculatedAge !== null) ? (string)$calculatedAge : '';
}

/* EMPLOYMENT STATUS LOGIC */
$employmentStatus = isset($posted['employment_status']) ? trim($posted['employment_status']) : null;

if ($employmentStatus === 'Employed') {
    $posted['unemployment_reason'] = '';
    $posted['looking_for_work'] = '';
    $posted['pursuing_further_studies'] = '';
}

if ($employmentStatus === 'Unemployed') {
    $posted['company'] = '';
    $posted['company_address'] = '';
    $posted['date_started'] = '';
    $posted['role'] = '';
    $posted['job'] = '';
    $posted['other_job_title'] = '';
    $posted['experience'] = '';
    $posted['salary'] = '';
}

/* ESCAPE ALL */
foreach ($posted as $key => $value) {
    $posted[$key] = $conn->real_escape_string($value);
}

$check = $conn->query("SELECT * FROM user_profiles WHERE username='$username' LIMIT 1");

if ($check && $check->num_rows > 0) {
    $updates = [];

    foreach ($fields as $f) {
        if (array_key_exists($f, $posted)) {
            if ($f === 'salary') {
                $salaryValue = $posted[$f];
                if ($salaryValue === "" || strtolower($salaryValue) === "prefer not to say") {
                    $updates[] = "salary=NULL";
                } else {
                    $updates[] = "salary='{$salaryValue}'";
                }
            } elseif ($f === 'age') {
                if ($posted[$f] === '') {
                    $updates[] = "age=NULL";
                } else {
                    $updates[] = "age=" . (int)$posted[$f];
                }
            } elseif ($f === 'birth_date') {
                if ($posted[$f] === '') {
                    $updates[] = "birth_date=NULL";
                } else {
                    $updates[] = "birth_date='{$posted[$f]}'";
                }
            } else {
                $updates[] = "$f='{$posted[$f]}'";
            }
        }
    }

    if (empty($updates)) {
        echo "success";
        $conn->close();
        exit;
    }

    $sql = "UPDATE user_profiles SET " . implode(", ", $updates) . " WHERE username='$username'";

} else {
    $insertData = [];

    foreach ($fields as $f) {
        if (array_key_exists($f, $posted)) {
            $insertData[$f] = $posted[$f];
        } else {
            $insertData[$f] = "";
        }
    }

    $salarySQL = ($insertData['salary'] === "" || strtolower($insertData['salary']) === "prefer not to say")
        ? "NULL"
        : "'" . $insertData['salary'] . "'";

    $ageSQL = ($insertData['age'] === "")
        ? "NULL"
        : (int)$insertData['age'];

    $birthDateSQL = ($insertData['birth_date'] === "")
        ? "NULL"
        : "'" . $insertData['birth_date'] . "'";

    $sql = "
        INSERT INTO user_profiles (
            username, name, email, phone, address,
            birth_date, age, civil_status,
            program, year, campus,
            facebook, linkedin,
            company, company_address,
            date_started, employment_status, role,
            job, other_job_title, experience, salary,
            time_before_first_job,
            unemployment_reason,
            looking_for_work,
            pursuing_further_studies
        ) VALUES (
            '$username',
            '{$insertData['name']}',
            '{$insertData['email']}',
            '{$insertData['phone']}',
            '{$insertData['address']}',
            $birthDateSQL,
            $ageSQL,
            '{$insertData['civil_status']}',
            '{$insertData['program']}',
            '{$insertData['year']}',
            '{$insertData['campus']}',
            '{$insertData['facebook']}',
            '{$insertData['linkedin']}',
            '{$insertData['company']}',
            '{$insertData['company_address']}',
            '{$insertData['date_started']}',
            '{$insertData['employment_status']}',
            '{$insertData['role']}',
            '{$insertData['job']}',
            '{$insertData['other_job_title']}',
            '{$insertData['experience']}',
            $salarySQL,
            '{$insertData['time_before_first_job']}',
            '{$insertData['unemployment_reason']}',
            '{$insertData['looking_for_work']}',
            '{$insertData['pursuing_further_studies']}'
        )
    ";
}

if ($conn->query($sql)) {
    echo "success";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>