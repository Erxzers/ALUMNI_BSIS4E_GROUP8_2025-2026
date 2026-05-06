<?php

session_start();
require_once "db_connect.php";

if (!isset($_SESSION['activity_logs'])) {
    $_SESSION['activity_logs'] = [];
}

function add_activity($text) {
    $admin = isset($_SESSION['admin_username']) ? $_SESSION['admin_username'] : "Unknown Admin";

    $logText = "Admin '$admin' - " . $text;

    $_SESSION['activity_logs'][] = [
        'text' => $logText,
        'time' => date("Y-m-d H:i:s")
    ];
}

function get_last_activities() {
    return array_slice(array_reverse($_SESSION['activity_logs']), 0, 10);
}

if (isset($_POST['upload_csv'])) {
    add_activity("Uploaded a CSV file");
}

if (isset($_POST['delete_selected'])) {
    add_activity("Deleted selected student records");
}

if (isset($_POST['download_all'])) {
    add_activity("Downloaded all student records as CSV");
}

if (isset($_POST['download_filtered'])) {
    add_activity("Downloaded filtered student records");
}

if (isset($_POST['save_edit'])) {
    $sid = $_POST['edit_student_id'];
    add_activity("Edited alumni record with ID: $sid");
}

if (isset($_POST['notify_alumni'])) {
    add_activity("Sent notification emails to alumni");
}

$messages = [];

$columnMap = [
    'student_id'     => ['student id', 'student_id', 'studentno', 'student no', 'id', 'stuid'],
    'last_name'      => ['last name', 'last_name', 'lastname', 'surname', 'familyname'],
    'first_name'     => ['first name', 'first_name', 'firstname', 'given name', 'givenname'],
    'middle_initial' => ['middle initial', 'middle_initial', 'middle', 'mi', 'm.i'],
    'course'         => ['course', 'program', 'course name'],
    'campus'         => ['campus', 'campus name', 'campus_location', 'location'],
    'date_graduated' => ['date graduated', 'date_graduated', 'graduation date'],
    'email'          => ['email', 'e-mail', 'mail', 'email address']
];

function normalize_header($str) {
    $str = preg_replace('/^\x{FEFF}/u', '', $str);
    $str = trim($str);
    $str = preg_replace('/\s+/', ' ', $str);
    $str = mb_strtolower($str, 'UTF-8');
    return preg_replace('/[^a-z0-9]/u', '', $str);
}

function similarity_score($a, $b) {
    if ($a === '' || $b === '') return 0;
    similar_text($a, $b, $percent);
    $lev = levenshtein($a, $b);
    $maxLen = max(mb_strlen($a), mb_strlen($b));
    $levPercent = ($maxLen === 0) ? 100 : max(0, (1 - ($lev / $maxLen)) * 100);
    return ($percent * 0.6) + ($levPercent * 0.4);
}

function map_headers_robust($csvHeaders, $columnMap, &$messages) {
    $normalized = [];
    foreach ($csvHeaders as $i => $h) {
        $hClean = preg_replace('/^\x{FEFF}/u', '', $h);
        $hClean = trim($hClean);
        $normalized[$i] = normalize_header($hClean);
    }

    $normalizedMap = [];
    foreach ($columnMap as $dbCol => $possible) {
        $normalizedMap[$dbCol] = array_map(fn($p) => normalize_header($p), $possible);
    }

    $mapped = [];

    foreach ($normalizedMap as $dbCol => $possibleNames) {
        foreach ($possibleNames as $p) {
            $idx = array_search($p, $normalized, true);
            if ($idx !== false) {
                $mapped[$dbCol] = $idx;
                break;
            }
        }
    }

    foreach ($normalizedMap as $dbCol => $possibleNames) {
        if (isset($mapped[$dbCol])) continue;
        $bestScore = -1;
        $bestIdx = null;

        foreach ($normalized as $idx => $hNorm) {
            if ($hNorm === '') continue;
            foreach ($possibleNames as $p) {
                $score = similarity_score($hNorm, $p);
                if ($score > $bestScore) {
                    $bestScore = $score;
                    $bestIdx = $idx;
                }
            }
        }

        if ($bestIdx !== null && $bestScore >= 55) {
            $already = array_search($bestIdx, $mapped, true);
            if ($already === false) {
                $mapped[$dbCol] = $bestIdx;
                $messages[] = "Record uploaded.";
            }
        }
    }

    return [$mapped, $normalized];
}

function normalize_date_for_db($raw) {
    $raw = trim($raw);
    if ($raw === '') return '';
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw)) return $raw;
    if (preg_match('/^\d{4}$/', $raw)) return $raw . '-01-01';
    $ts = strtotime($raw);
    if ($ts !== false) return date('Y-m-d', $ts);
    $formats = ['m/d/Y','d/m/Y','d-m-Y','m-d-Y','Y/m/d','d M Y','M d, Y'];
    foreach ($formats as $fmt) {
        $d = DateTime::createFromFormat($fmt, $raw);
        if ($d && $d->format($fmt) === $raw) {
            return $d->format('Y-m-d');
        }
    }
    try {
        $d = new DateTime($raw);
        return $d->format('Y-m-d');
    } catch (Exception $e) {
        return false;
    }
}

function validate_notify_email($email) {
    $email = trim($email ?? '');
    $email = preg_replace('/\s+/', '', $email);

    if ($email === '') return false;

    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    if (substr_count($email, '@') !== 1) {
        return false;
    }

    [$local, $domain] = explode('@', $email, 2);

    $local = trim($local);
    $domain = strtolower(trim($domain));

    if ($local === '' || $domain === '') {
        return false;
    }

    $blockedTypoDomains = [
        'gmial.com','gmal.com','gmai.com','gmail.co','gmail.con','gnail.com','gmaill.com',
        'yaho.com','yahooo.com','yahoo.co','yahoo.con',
        'hotmial.com','hotmal.com','hotmai.com',
        'outlok.com','outllok.com','outlook.con','outlook.co',
        'icloud.con'
    ];

    if (in_array($domain, $blockedTypoDomains, true)) {
        return false;
    }

    if (!checkdnsrr($domain, 'MX') && !checkdnsrr($domain, 'A')) {
        return false;
    }

    return $local . '@' . $domain;
}

if (isset($_POST['upload_csv']) && !empty($_FILES['csv_file']['name'])) {
    $tmp = $_FILES['csv_file']['tmp_name'];
    if (!is_uploaded_file($tmp)) {
        $messages[] = "Upload failed or no file uploaded.";
    } else {
        if (($handle = fopen($tmp, "r")) !== false) {
            $header = [];
            while (($row = fgetcsv($handle, 0, ",")) !== false) {
                $allEmpty = true;
                foreach ($row as $cell) if (trim($cell) !== '') { $allEmpty = false; break; }
                if (!$allEmpty) { $header = $row; break; }
            }

            if (empty($header)) {
                fclose($handle);
                $messages[] = "CSV header not found or file empty.";
            } else {
                list($mappedHeader) = map_headers_robust($header, $columnMap, $messages);

                if (!isset($mappedHeader['student_id'])) {
                    fclose($handle);
                    $messages[] = "Missing required column: student_id.";
                } else {
                    $rowNumber = 2;
                    while (($data = fgetcsv($handle, 0, ",")) !== false) {
                        $allEmpty = true;
                        foreach ($data as $d) if (trim($d) !== '') { $allEmpty = false; break; }
                        if ($allEmpty) { $rowNumber++; continue; }

                        $row = [];
                        foreach ($mappedHeader as $dbCol => $index) {
                            $row[$dbCol] = isset($data[$index]) ? trim($data[$index]) : '';
                        }

                        $student_id = $row['student_id'];
                        if ($student_id === '') {
                            $messages[] = "Row {$rowNumber} skipped: empty student_id.";
                            $rowNumber++;
                            continue;
                        }

                        $dateNorm = normalize_date_for_db($row['date_graduated'] ?? '');

                        $chk = $mysqli->prepare("SELECT id FROM alumni WHERE student_id = ?");
                        $chk->bind_param("s", $student_id);
                        $chk->execute();
                        $chk->store_result();
                        $exists = $chk->num_rows > 0;
                        $chk->close();

                        if ($exists) {
                            $updateFields = [];
                            $updateVals = [];
                            if (($row['last_name'] ?? '') !== '') { $updateFields[] = 'last_name=?'; $updateVals[] = $row['last_name']; }
                            if (($row['first_name'] ?? '') !== '') { $updateFields[] = 'first_name=?'; $updateVals[] = $row['first_name']; }
                            if (($row['middle_initial'] ?? '') !== '') { $updateFields[] = 'middle_initial=?'; $updateVals[] = $row['middle_initial']; }
                            if (($row['course'] ?? '') !== '') { $updateFields[] = 'course=?'; $updateVals[] = $row['course']; }
                            if (($row['campus'] ?? '') !== '') { $updateFields[] = 'campus=?'; $updateVals[] = $row['campus']; }
                            if (($row['email'] ?? '') !== '') { $updateFields[] = 'email=?'; $updateVals[] = $row['email']; }
                            if ($dateNorm !== '') { $updateFields[] = 'date_graduated=?'; $updateVals[] = $dateNorm; }

                            if (!empty($updateFields)) {
                                $sql = "UPDATE alumni SET " . implode(', ', $updateFields) . " WHERE student_id=?";
                                $stmt = $mysqli->prepare($sql);
                                $types = str_repeat('s', count($updateVals)) . 's';
                                $bindParams = array_merge($updateVals, [$student_id]);
                                $stmt->bind_param($types, ...$bindParams);
                                $stmt->execute();
                                $stmt->close();
                            }
                        } else {
                            $stmt = $mysqli->prepare("
                                INSERT INTO alumni (student_id, last_name, first_name, middle_initial, course, campus, date_graduated, email)
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                            ");

                            $ln = $row['last_name'] ?? '';
                            $fn = $row['first_name'] ?? '';
                            $mi = $row['middle_initial'] ?? '';
                            $course = $row['course'] ?? '';
                            $campus = $row['campus'] ?? '';
                            $email = $row['email'] ?? '';
                            $dateToInsert = $dateNorm ?: null;
                            $stmt->bind_param("ssssssss", $student_id, $ln, $fn, $mi, $course, $campus, $dateToInsert, $email);
                            $stmt->execute();
                            $stmt->close();
                        }
                        $rowNumber++;
                    }
                }
            }
            fclose($handle);
        } else {
            $messages[] = "Unable to open uploaded CSV file.";
        }
    }
}

if (isset($_POST['archive_single'])) {
    $stuID = $_POST['archive_single'];

    $stmt = $mysqli->prepare("SELECT * FROM alumni WHERE student_id = ?");
    $stmt->bind_param("s", $stuID);
    $stmt->execute();
    $result = $stmt->get_result();
    $record = $result->fetch_assoc();
    $stmt->close();

    if ($record) {
        $insert = $mysqli->prepare("
            INSERT INTO alumni_archive
            (student_id, last_name, first_name, middle_initial, course, campus, date_graduated, email)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $insert->bind_param(
            "ssssssss",
            $record['student_id'],
            $record['last_name'],
            $record['first_name'],
            $record['middle_initial'],
            $record['course'],
            $record['campus'],
            $record['date_graduated'],
            $record['email']
        );
        $insert->execute();
        $insert->close();

        $del = $mysqli->prepare("DELETE FROM alumni WHERE student_id = ?");
        $del->bind_param("s", $stuID);
        $del->execute();
        $del->close();

        $messages[] = "Record archived successfully.";
    }
}

if (isset($_POST['restore_single'])) {
    $sid = $_POST['restore_single'];

    $stmt = $mysqli->prepare("SELECT * FROM alumni_archive WHERE student_id = ?");
    $stmt->bind_param("s", $sid);
    $stmt->execute();
    $result = $stmt->get_result();
    $record = $result->fetch_assoc();
    $stmt->close();

    if ($record) {
        $insert = $mysqli->prepare("
            INSERT INTO alumni
            (student_id, last_name, first_name, middle_initial, course, campus, date_graduated, email)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $insert->bind_param(
            "ssssssss",
            $record['student_id'],
            $record['last_name'],
            $record['first_name'],
            $record['middle_initial'],
            $record['course'],
            $record['campus'],
            $record['date_graduated'],
            $record['email']
        );
        $insert->execute();
        $insert->close();

        $del = $mysqli->prepare("DELETE FROM alumni_archive WHERE student_id = ?");
        $del->bind_param("s", $sid);
        $del->execute();
        $del->close();

        $messages[] = "Record restored.";
    }
}

if (isset($_POST['notify_alumni'])) {
    $res = $mysqli->query("SELECT student_id, first_name, last_name, email FROM alumni");
    if (!$res) {
        $messages[] = "Failed to fetch alumni records for notification.";
    } else {
        $sent = 0;
        $skipped = 0;
        $failed = 0;

        $subject = "Bulacan Polytechnic College - Alumni Notification";

        while ($r = $res->fetch_assoc()) {
            $email = validate_notify_email($r['email'] ?? '');
            if ($email === false) {
                $skipped++;
                continue;
            }

            $name = trim(($r['first_name'] ?? '') . " " . ($r['last_name'] ?? ''));

            $message = "Good day {$name}!\n\n"
                     . "You are registered as an ALUMNI of Bulacan Polytechnic College.\n"
                     . "We encourage you to participate with us and stay connected with the BPC community.\n\n"
                     . "https://alumnicapstone.com\n\n"
                     . "Thank you and have a great day!\n\n"
                     . "Bulacan Polytechnic College";

            $headers  = "From: Bulacan Polytechnic College <no-reply@bpc.edu>\r\n";
            $headers .= "Reply-To: no-reply@bpc.edu\r\n";
            $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

            $ok = mail($email, $subject, $message, $headers);

            if ($ok) $sent++;
            else $failed++;
        }

        $messages[] = "Notification complete: {$sent} sent, {$skipped} skipped (no/invalid email), {$failed} failed.";
    }
}

if (isset($_POST['save_edit'])) {
    $sid  = $_POST['edit_student_id'];
    $last = $_POST['edit_last_name'];
    $first= $_POST['edit_first_name'];
    $mi   = $_POST['edit_middle_initial'];
    $course = $_POST['edit_course'];
    $campus = $_POST['edit_campus'];
    $grad = $_POST['edit_date_graduated'];
    $email = $_POST['edit_email'];

    $gradNorm = $grad ? normalize_date_for_db($grad) : '';

    if ($grad && $gradNorm === false) {
        $messages[] = "Save failed: invalid date format.";
    } else {
        $update = $mysqli->prepare("
            UPDATE alumni
            SET last_name=?, first_name=?, middle_initial=?, course=?, campus=?, date_graduated=?, email=?
            WHERE student_id=?
        ");

        $update->bind_param("ssssssss", $last, $first, $mi, $course, $campus, $gradNorm, $email, $sid);
        $update->execute();
        $update->close();

        $messages[] = "Record updated successfully.";
    }
}

if (isset($_POST['download_filtered'])) {
    if (!isset($_POST['filtered_ids'])) {
        exit("No filtered data received.");
    }

    $ids = json_decode($_POST['filtered_ids'], true);
    if (!is_array($ids) || empty($ids)) {
        exit("No available records to download.");
    }

    $placeholders = implode(",", array_fill(0, count($ids), "?"));
    $types = str_repeat("s", count($ids));

    $sql = "SELECT student_id, last_name, first_name, middle_initial, course, campus, date_graduated, email
            FROM alumni
            WHERE student_id IN ($placeholders)
            ORDER BY last_name ASC";

    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param($types, ...$ids);
    $stmt->execute();
    $res = $stmt->get_result();

    header('Content-Type: text/csv; charset=utf-8');
    $now = date('Y-m-d_His');
    header('Content-Disposition: attachment; filename="filtered_alumni_' . $now . '.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['student_id','last_name','first_name','middle_initial','course','campus','date_graduated','email']);

    while ($r = $res->fetch_assoc()) {
        fputcsv($output, [
            $r['student_id'],
            $r['last_name'],
            $r['first_name'],
            $r['middle_initial'],
            $r['course'],
            $r['campus'],
            $r['date_graduated'],
            $r['email']
        ]);
    }

    fclose($output);
    exit();
}

if (isset($_POST['download_all'])) {
    $outSql = "SELECT student_id, last_name, first_name, middle_initial, course, campus, date_graduated, email FROM alumni ORDER BY last_name ASC";
    $res = $mysqli->query($outSql);

    header('Content-Type: text/csv; charset=utf-8');
    $now = date('Y-m-d_His');
    header('Content-Disposition: attachment; filename="alumni_records_' . $now . '.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['student_id','last_name','first_name','middle_initial','course','campus','date_graduated','email']);

    if ($res && $res->num_rows > 0) {
        while ($r = $res->fetch_assoc()) {
            fputcsv($output, [
                $r['student_id'],
                $r['last_name'],
                $r['first_name'],
                $r['middle_initial'],
                $r['course'],
                $r['campus'],
                $r['date_graduated'],
                $r['email']
            ]);
        }
    }

    fclose($output);
    exit();
}

$sql = "SELECT * FROM alumni ORDER BY last_name ASC";
$result = $mysqli->query($sql);
$alumni = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) $alumni[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Upload Student Records</title>

<style>
    :root{
        --bg:#f4f6fb;
        --card:#ffffff;
        --card-soft:#fafcf9;
        --text:#152015;
        --muted:#677467;
        --brand:#175515;
        --brand-2:#2e7d32;
        --line:#dfe6df;
        --line-soft:#ebefeb;
        --danger:#d04545;
        --warn:#e38a24;
        --neutral:#5f6b5f;
        --shadow:0 10px 28px rgba(0,0,0,0.08);
        --radius:18px;
    }

    *{
        box-sizing:border-box;
    }

    body{
        font-family:"Segoe UI", Arial, Helvetica, sans-serif;
        margin:0;
        background:var(--bg);
        color:var(--text);
    }

    .content{
        padding:22px;
        margin-left:260px;
    }

    .page-head{
        background:linear-gradient(135deg,#ffffff,#fbfcfb);
        border:1px solid var(--line);
        border-radius:22px;
        padding:22px;
        box-shadow:var(--shadow);
        margin-bottom:18px;
    }

    .page-head-top{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:16px;
        flex-wrap:wrap;
    }

    .page-title{
        margin:0;
        font-size:29px;
        font-weight:900;
        color:#0f1a0f;
        letter-spacing:.2px;
    }

    .page-subtitle{
        margin:9px 0 0;
        color:var(--muted);
        font-size:14px;
        line-height:1.6;
        max-width:760px;
    }

    .page-badge{
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:10px 14px;
        border-radius:999px;
        background:rgba(23,85,21,.08);
        color:var(--brand);
        font-size:13px;
        font-weight:800;
        border:1px solid rgba(23,85,21,.14);
        white-space:nowrap;
    }

    .panel{
        background:var(--card);
        border:1px solid var(--line);
        border-radius:var(--radius);
        box-shadow:var(--shadow);
        overflow:hidden;
    }

    .upload-panel{
        padding:16px;
        margin-bottom:16px;
    }

    .upload-row{
        display:flex;
        flex-wrap:wrap;
        gap:12px;
        align-items:center;
    }

    .file-box{
        display:flex;
        align-items:center;
        gap:12px;
        flex-wrap:wrap;
        width:100%;
    }

    .custom-file{
        position:relative;
        overflow:hidden;
        display:inline-flex;
        align-items:center;
        gap:10px;
        min-height:46px;
        padding:0 14px;
        border-radius:12px;
        background:#f3f7f2;
        color:#233323;
        border:1px solid #dce6db;
        font-weight:700;
    }

    .custom-file input[type="file"]{
        position:absolute;
        inset:0;
        opacity:0;
        cursor:pointer;
    }

    .file-name{
        min-height:20px;
        color:var(--muted);
        font-size:13px;
        font-weight:600;
    }

    .btn{
        border:none;
        border-radius:12px;
        padding:11px 16px;
        font-weight:800;
        font-size:13px;
        cursor:pointer;
        transition:transform .18s ease, opacity .18s ease, box-shadow .18s ease;
        white-space:nowrap;
    }

    .btn:hover{
        transform:translateY(-1px);
    }

    .btn-primary{
        background:linear-gradient(135deg,var(--brand),var(--brand-2));
        color:#fff;
        box-shadow:0 10px 22px rgba(23,85,21,.18);
    }

    .btn-secondary{
        background:#eff4ef;
        color:#213321;
        border:1px solid #dbe5db;
    }

    .btn-dark{
        background:#4d5a4d;
        color:#fff;
    }

    .btn-warning{
        background:linear-gradient(135deg,#e58b25,#d86a12);
        color:#fff;
    }

    .btn-danger{
        background:linear-gradient(135deg,#e85d5d,#c83d3d);
        color:#fff;
    }

    .btn-success{
        background:linear-gradient(135deg,#2ca858,#238847);
        color:#fff;
    }

    .toolbar{
        padding:16px;
        margin-bottom:16px;
    }

    .toolbar-top{
        display:flex;
        justify-content:space-between;
        gap:14px;
        flex-wrap:wrap;
        align-items:center;
    }

    .toolbar-left,
    .toolbar-right{
        display:flex;
        gap:10px;
        flex-wrap:wrap;
        align-items:center;
    }

    .toolbar-right{
        justify-content:flex-end;
        flex:1;
    }

    .search-box{
        position:relative;
    }

    .search-box input{
        width:220px;
        max-width:100%;
        min-height:44px;
        padding:0 14px 0 40px;
        border:1px solid #cfd8cf;
        border-radius:12px;
        outline:none;
        background:#fff;
        font-size:13px;
    }

    .search-box input:focus,
    select.filter:focus{
        border-color:var(--brand-2);
        box-shadow:0 0 0 4px rgba(46,125,50,.10);
    }

    .search-box::before{
        content:"\1F50D";
        position:absolute;
        left:13px;
        top:50%;
        transform:translateY(-50%);
        font-size:14px;
        opacity:.65;
    }

    select.filter{
        min-height:44px;
        padding:0 14px;
        border:1px solid #cfd8cf;
        border-radius:12px;
        background:#fff;
        font-weight:700;
        color:#1f331f;
        outline:none;
        min-width:160px;
    }

    .messages{
        margin:0 0 16px;
        background:linear-gradient(135deg,#edf9e9,#f8fff7);
        border:1px solid #b7dfae;
        border-radius:16px;
        padding:14px 16px;
        box-shadow:var(--shadow);
    }

    .messages strong{
        display:block;
        margin-bottom:8px;
        color:var(--brand);
    }

    .messages ul{
        margin:0;
        padding-left:20px;
    }

    .messages li{
        margin:5px 0;
        color:#234123;
    }

    .table-panel{
        overflow:hidden;
    }

    .table-head{
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:12px;
        padding:16px 18px;
        border-bottom:1px solid var(--line-soft);
        background:linear-gradient(180deg,#ffffff,#fbfcfb);
        flex-wrap:wrap;
    }

    .table-head h3{
        margin:0;
        font-size:16px;
        font-weight:900;
        color:#122012;
    }

    .table-head span{
        color:var(--muted);
        font-size:13px;
        font-weight:600;
    }

    .table-wrap{
        overflow:auto;
    }

    table{
        border-collapse:collapse;
        width:100%;
        background:white;
        min-width:1180px;
    }

    th{
        background:#0f6b0f;
        color:white;
        font-weight:800;
        padding:12px 10px;
        border-bottom:1px solid #0c4f0c;
        text-align:left;
        font-size:12px;
        letter-spacing:.03em;
        white-space:nowrap;
    }

    td{
        border-bottom:1px solid #edf1ed;
        padding:11px 10px;
        text-align:left;
        font-size:13px;
        vertical-align:middle;
    }

    tbody tr:nth-child(even){
        background:#fbfcfb;
    }

    tbody tr:hover{
        background:#eef7e9;
    }

    .cell-id{
        font-weight:800;
        color:#0f1a0f;
    }

    .cell-name{
        font-weight:700;
        color:#132213;
    }

    .cell-muted{
        color:var(--muted);
    }

    .chip{
        display:inline-flex;
        align-items:center;
        gap:6px;
        padding:6px 10px;
        border-radius:999px;
        font-size:11px;
        font-weight:800;
        border:1px solid transparent;
        white-space:nowrap;
    }

    .chip-course{
        background:#edf5ed;
        color:#234123;
        border-color:#dce7dc;
    }

    .chip-campus{
        background:#eef3ff;
        color:#2858b6;
        border-color:#dbe6ff;
    }

    .cell-actions{
        display:flex;
        gap:8px;
        flex-wrap:wrap;
    }

    .btn-mini{
        border:none;
        border-radius:10px;
        padding:8px 12px;
        font-size:12px;
        font-weight:800;
        cursor:pointer;
    }

    .btn-mini.edit{
        background:#2ecc71;
        color:white;
    }

    .btn-mini.archive{
        background:#e67e22;
        color:white;
    }

    .btn-mini:hover{
        opacity:.93;
    }

    .empty-state{
        text-align:center;
        padding:24px;
        color:var(--muted);
    }

    .modal-overlay{
        display:none;
        position:fixed;
        inset:0;
        background:rgba(0,0,0,0.48);
        z-index:9999;
        padding:22px;
        overflow:auto;
        backdrop-filter:blur(4px);
    }

    .modal-card{
        background:white;
        width:100%;
        max-width:980px;
        margin:40px auto;
        border-radius:20px;
        overflow:hidden;
        box-shadow:0 20px 50px rgba(0,0,0,.24);
        border:1px solid rgba(255,255,255,.6);
    }

    .modal-card.small{
        max-width:760px;
    }

    .modal-header{
        position:relative;
        background:linear-gradient(135deg,var(--brand),var(--brand-2));
        color:#fff;
        padding:18px 20px;
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:12px;
    }

    .modal-header::before{
        content:"";
        position:absolute;
        inset:0;
        opacity:.12;
        background:
            radial-gradient(circle at 18% 20%, #fff 0 2px, transparent 3px),
            radial-gradient(circle at 78% 28%, #fff 0 2px, transparent 3px),
            radial-gradient(circle at 62% 72%, #fff 0 2px, transparent 3px),
            radial-gradient(circle at 24% 82%, #fff 0 2px, transparent 3px);
    }

    .modal-title-wrap{
        position:relative;
        z-index:1;
    }

    .modal-title{
        margin:0;
        font-size:19px;
        font-weight:900;
    }

    .modal-subtitle{
        margin:6px 0 0;
        font-size:13px;
        color:rgba(255,255,255,.88);
        line-height:1.45;
    }

    .modal-close{
        position:relative;
        z-index:1;
        width:38px;
        height:38px;
        border:none;
        border-radius:12px;
        background:rgba(255,255,255,.16);
        color:#fff;
        cursor:pointer;
        font-size:18px;
    }

    .modal-body{
        padding:18px 20px 20px;
        background:#fff;
    }

    .form-grid{
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:14px;
    }

    .form-group{
        display:flex;
        flex-direction:column;
        gap:7px;
    }

    .form-group.full{
        grid-column:1 / -1;
    }

    .form-group label{
        font-size:12px;
        font-weight:800;
        color:#243124;
        text-transform:uppercase;
        letter-spacing:.04em;
    }

    .form-group input,
    .form-group select{
        min-height:44px;
        border:1px solid #cfd8cf;
        border-radius:12px;
        padding:0 13px;
        font-size:14px;
        outline:none;
        background:#fff;
        width:100%;
    }

    .form-group input:focus,
    .form-group select:focus{
        border-color:var(--brand-2);
        box-shadow:0 0 0 4px rgba(46,125,50,.10);
    }

    .modal-footer{
        display:flex;
        justify-content:flex-end;
        gap:10px;
        padding:0 20px 20px;
        flex-wrap:wrap;
    }

    .archive-list{
        width:100%;
        overflow-x:auto;
        overflow-y:auto;
        max-height:430px;
        border:1px solid #edf1ed;
        border-radius:14px;
    }

    .confirm-box{
        margin-top:14px;
        background:#f7faf7;
        border:1px solid #e5ece5;
        border-radius:14px;
        padding:14px;
    }

    .confirm-box p{
        margin:0 0 12px;
        color:#244224;
        font-weight:700;
    }

    .confirm-actions{
        display:flex;
        gap:8px;
        flex-wrap:wrap;
    }

    @media (max-width:1100px){
        .content{
            margin-left:0;
        }
    }

    @media (max-width:860px){
        .toolbar-top{
            flex-direction:column;
            align-items:stretch;
        }

        .toolbar-left,
        .toolbar-right{
            width:100%;
        }

        .form-grid{
            grid-template-columns:1fr;
        }

        .content{
            padding:16px;
        }

        .modal-card.small{
            max-width:100%;
        }
    }

    @media (max-width:640px){
        .page-title{
            font-size:24px;
        }

        .search-box input,
        select.filter{
            width:100%;
            min-width:100%;
        }

        .toolbar-left,
        .toolbar-right{
            flex-direction:column;
            align-items:stretch;
        }

        .btn,
        .btn-mini{
            width:100%;
        }

        .modal-overlay{
            padding:12px;
        }

        .modal-card{
            margin:18px auto;
        }
    }
</style>
</head>

<body>

<div class="page-wrapper">
    <?php include 'sidebar.php'; ?>

    <div class="content">

        <div class="page-head">
            <div class="page-head-top">
                <div>
                    <h1 class="page-title">Upload Student Records</h1>
                    <p class="page-subtitle"></p>
                </div>
                <div class="page-badge">
                    <span>Records Panel</span>
                </div>
            </div>
        </div>

        <div class="panel upload-panel">
            <form method="POST" enctype="multipart/form-data" id="uploadForm">
                <div class="upload-row">
                    <div class="file-box">
                        <label class="custom-file">
                            <span>Choose CSV File</span>
                            <input type="file" name="csv_file" id="csvFileInput" accept=".csv" required>
                        </label>

                        <span class="file-name" id="fileNameText">No file selected</span>

                        <button type="submit" name="upload_csv" class="btn btn-primary">
                            Upload File
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <?php if (!empty($messages)): ?>
            <div class="messages">
                <strong>System Messages</strong>
                <ul>
                    <?php foreach ($messages as $msg): ?>
                        <li><?= htmlspecialchars($msg) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" id="actionForm">
            <div class="panel toolbar">
                <div class="toolbar-top">
                    <div class="toolbar-left">
                        <button type="submit" name="download_all" class="btn btn-primary">Download All</button>

                        <button type="submit" name="notify_alumni" class="btn btn-secondary"
                            onclick="return confirm('Notify ALL alumni to create their accounts?');">
                            Notify Alumni
                        </button>

                        <button type="button" onclick="openArchiveModal()" class="btn btn-dark">
                            View Archived Records
                        </button>
                    </div>

                    <div class="toolbar-right">
                        <div class="search-box">
                            <input type="text" id="searchInput" placeholder="Search records...">
                        </div>

                        <select id="courseFilter" class="filter">
                            <option value="">All Courses</option>
                            <option value="bsis">BSIS</option>
                            <option value="bsais">BSAIS</option>
                            <option value="bsom">BSOM</option>
                            <option value="btvted">BTVTED</option>
                            <option value="act">ACT</option>
                            <option value="hrs">HRS</option>
                        </select>

                        <select id="campusFilter" class="filter">
                            <option value="">All Campuses</option>
                            <option value="malolos">MALOLOS</option>
                            <option value="pandi">PANDI</option>
                            <option value="obando">OBANDO</option>
                            <option value="bocaue">BOCAUE</option>
                            <option value="san rafael">SAN RAFAEL</option>
                            <option value="san miguel">SAN MIGUEL</option>
                            <option value="sjdm">SJDM</option>
                        </select>

                        <select id="yearFilter" class="filter">
                            <option value="">All Years</option>
                            <?php for ($y = 1980; $y <= date('Y'); $y++): ?>
                                <option value="<?= $y ?>"><?= $y ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="panel table-panel">
                <div class="table-head">
                    <h3>Alumni Records</h3>
                    <span id="recordsCountText"><?= count($alumni) ?> total record(s)</span>
                </div>

                <div class="table-wrap">
                    <table id="recordsTable">
                        <thead>
                            <tr>
                                <th>STUDENT ID</th>
                                <th>LAST NAME</th>
                                <th>FIRST NAME</th>
                                <th>MIDDLE NAME</th>
                                <th>COURSE</th>
                                <th>CAMPUS</th>
                                <th>DATE GRADUATED</th>
                                <th>EMAIL</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (empty($alumni)): ?>
                                <tr>
                                    <td colspan="9" class="empty-state">No records found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($alumni as $a): ?>
                                    <tr>
                                        <td class="cell-id"><?= htmlspecialchars($a['student_id']) ?></td>
                                        <td class="cell-name"><?= htmlspecialchars($a['last_name']) ?></td>
                                        <td class="cell-name"><?= htmlspecialchars($a['first_name']) ?></td>
                                        <td class="cell-muted"><?= htmlspecialchars($a['middle_initial']) ?></td>
                                        <td><span class="chip chip-course"><?= htmlspecialchars($a['course']) ?></span></td>
                                        <td><span class="chip chip-campus"><?= htmlspecialchars($a['campus']) ?></span></td>
                                        <td class="cell-muted"><?= htmlspecialchars($a['date_graduated']) ?></td>
                                        <td class="cell-muted"><?= htmlspecialchars($a['email']) ?></td>
                                        <td>
                                            <div class="cell-actions">
                                                <button type="button" class="btn-mini edit" onclick="editRow(this)">Edit</button>

                                                <form method="POST" style="display:inline;">
                                                    <button type="submit"
                                                        class="btn-mini archive"
                                                        name="archive_single"
                                                        onclick="return confirm('Archive this student?');"
                                                        value="<?= htmlspecialchars($a['student_id']) ?>">
                                                        Archive
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </form>
    </div>
</div>

<div id="editModal" class="modal-overlay">
    <div class="modal-card small">
        <div class="modal-header">
            <div class="modal-title-wrap">
                <h3 class="modal-title">Edit Student Record</h3>
                <p class="modal-subtitle">Update the selected alumni information below.</p>
            </div>
            <button type="button" class="modal-close" onclick="closeModal()">&times;</button>
        </div>

        <div class="modal-body">
            <form method="POST">
                <input type="hidden" id="edit_student_id" name="edit_student_id">

                <div class="form-grid">
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" id="edit_last_name" name="edit_last_name">
                    </div>

                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" id="edit_first_name" name="edit_first_name">
                    </div>

                    <div class="form-group">
                        <label>Middle Name</label>
                        <input type="text" id="edit_middle_initial" name="edit_middle_initial">
                    </div>

                    <div class="form-group">
                        <label>Course</label>
                        <input type="text" id="edit_course" name="edit_course">
                    </div>

                    <div class="form-group">
                        <label>Campus</label>
                        <select id="edit_campus" name="edit_campus">
                            <option value="">-- Select Campus --</option>
                            <option value="Malolos">MALOLOS</option>
                            <option value="Pandi">PANDI</option>
                            <option value="Obando">OBANDO</option>
                            <option value="Bocaue">BOCAUE</option>
                            <option value="San Rafael">SAN RAFAEL</option>
                            <option value="San Miguel">SAN MIGUEL</option>
                            <option value="SJDM">SJDM</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="text" id="edit_email" name="edit_email">
                    </div>

                    <div class="form-group">
                        <label>Date Graduated</label>
                        <input type="date" id="edit_date_graduated" name="edit_date_graduated">
                    </div>
                </div>

                <div class="modal-footer" style="padding:18px 0 0;">
                    <button type="submit" name="save_edit" class="btn btn-primary"
                        onclick="return confirm('Save changes to this student?');">
                        Save Changes
                    </button>

                    <button type="button" class="btn btn-secondary" onclick="closeModal()">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="downloadChoiceModal" class="modal-overlay">
    <div class="modal-card small">
        <div class="modal-header">
            <div class="modal-title-wrap">
                <h3 class="modal-title">Download Options</h3>
                <p class="modal-subtitle">Choose which set of records you want to export.</p>
            </div>
            <button type="button" class="modal-close"
                onclick="document.getElementById('downloadChoiceModal').style.display='none'; document.getElementById('confirmSection').style.display='none';">
                &times;
            </button>
        </div>

        <div class="modal-body">
            <button type="button" onclick="showConfirm('all')" class="btn btn-primary" style="width:100%; margin-bottom:10px;">
                Download All Records
            </button>

            <button type="button" onclick="showConfirm('filtered')" class="btn btn-success" style="width:100%; margin-bottom:10px;">
                Download Filtered Records
            </button>

            <button type="button"
                onclick="document.getElementById('downloadChoiceModal').style.display='none'; document.getElementById('confirmSection').style.display='none';"
                class="btn btn-secondary" style="width:100%;">
                Cancel
            </button>

            <div id="confirmSection" class="confirm-box" style="display:none;">
                <p id="confirmText"></p>

                <div class="confirm-actions">
                    <button type="button" onclick="confirmDownload('yes')" class="btn btn-primary">Yes</button>
                    <button type="button" onclick="confirmDownload('no')" class="btn btn-secondary">No</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="archiveModal" class="modal-overlay">
    <div class="modal-card">
        <div class="modal-header">
            <div class="modal-title-wrap">
                <h3 class="modal-title">Archived Alumni</h3>
                <p class="modal-subtitle">Review archived records and restore them when needed.</p>
            </div>
            <button type="button" class="modal-close" onclick="closeArchiveModal()">&times;</button>
        </div>

        <div class="modal-body">
            <div id="archivedList" class="archive-list">Loading...</div>

            <div class="modal-footer" style="padding:18px 0 0;">
                <button onclick="closeArchiveModal()" type="button" class="btn btn-secondary">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function normalizeCampusValue(value) {
    let v = (value || "").toLowerCase().trim();

    const map = {
        "malolos": "Malolos",
        "pandi": "Pandi",
        "obando": "Obando",
        "bocaue": "Bocaue",
        "san rafael": "San Rafael",
        "san miguel": "San Miguel",
        "sjdm": "SJDM"
    };

    return map[v] || "";
}

function normalizeDateForInput(value) {
    value = (value || "").trim();

    if (value === "") return "";

    if (/^\d{4}-\d{2}-\d{2}$/.test(value)) return value;

    let mdY = value.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
    if (mdY) return mdY[3] + "-" + mdY[1] + "-" + mdY[2];

    let isoWithTime = value.match(/^(\d{4}-\d{2}-\d{2})/);
    if (isoWithTime) return isoWithTime[1];

    let parsed = new Date(value);
    if (!isNaN(parsed.getTime())) {
        let y = parsed.getFullYear();
        let m = String(parsed.getMonth() + 1).padStart(2, "0");
        let d = String(parsed.getDate()).padStart(2, "0");
        return y + "-" + m + "-" + d;
    }

    return "";
}

function editRow(btn) {
    let row = btn.closest("tr");
    let c = row.querySelectorAll("td");

    document.getElementById("edit_student_id").value = c[0].innerText.trim();
    document.getElementById("edit_last_name").value = c[1].innerText.trim();
    document.getElementById("edit_first_name").value = c[2].innerText.trim();
    document.getElementById("edit_middle_initial").value = c[3].innerText.trim();
    document.getElementById("edit_course").value = c[4].innerText.trim();
    document.getElementById("edit_campus").value = normalizeCampusValue(c[5].innerText);
    document.getElementById("edit_email").value = c[7].innerText.trim();
    document.getElementById("edit_date_graduated").value = normalizeDateForInput(c[6].innerText.trim());

    document.getElementById("editModal").style.display = "block";
}

function closeModal() {
    document.getElementById("editModal").style.display = "none";
}

function applyFilters() {
    let search = document.getElementById("searchInput").value.toLowerCase().trim();
    let course = document.getElementById("courseFilter").value.toLowerCase().trim();
    let campus = document.getElementById("campusFilter").value.toLowerCase().trim();
    let year = document.getElementById("yearFilter").value;

    let rows = document.querySelectorAll("#recordsTable tbody tr");
    let visibleCount = 0;

    rows.forEach(row => {
        let tds = row.querySelectorAll("td");
        if (tds.length < 8) return;

        let full = row.innerText.toLowerCase();
        let c1 = tds[4].innerText.toLowerCase().trim();
        let c2 = tds[5].innerText.toLowerCase().trim();
        let d = tds[6].innerText.trim();
        let yr = "";

        if (/^\d{4}-\d{2}-\d{2}$/.test(d)) {
            yr = d.substring(0, 4);
        } else {
            let match1 = d.match(/^(\d{4})/);
            let match2 = d.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
            if (match1) yr = match1[1];
            if (match2) yr = match2[3];
        }

        let campusOk = (campus === "") ? true : (c2 === campus);

        let ok =
            full.includes(search) &&
            (course === "" || c1 === course) &&
            campusOk &&
            (year === "" || yr === year);

        row.style.display = ok ? "" : "none";
        if (ok) visibleCount++;
    });

    let counter = document.getElementById("recordsCountText");
    if (counter) {
        counter.textContent = visibleCount + " visible record(s)";
    }
}

document.getElementById("searchInput").onkeyup = applyFilters;
document.getElementById("courseFilter").onchange = applyFilters;
document.getElementById("campusFilter").onchange = applyFilters;
document.getElementById("yearFilter").onchange = applyFilters;

document.addEventListener("DOMContentLoaded", function () {
    const uploadBtn = document.querySelector("button[name='upload_csv']");
    if (uploadBtn) {
        uploadBtn.addEventListener("click", function (e) {
            if (!confirm("Do you want to upload this file?")) e.preventDefault();
        });
    }

    const csvInput = document.getElementById("csvFileInput");
    const fileNameText = document.getElementById("fileNameText");
    if (csvInput && fileNameText) {
        csvInput.addEventListener("change", function () {
            fileNameText.textContent = this.files && this.files[0] ? this.files[0].name : "No file selected";
        });
    }

    const downloadBtn = document.querySelector("button[name='download_all']");
    if (downloadBtn) {
        downloadBtn.addEventListener("click", function (e) {
            e.preventDefault();
            document.getElementById("downloadChoiceModal").style.display = "block";
            document.getElementById("confirmSection").style.display = "none";
        });
    }

    applyFilters();
});

let selectedDownloadType = null;
let filteredIDs = [];

function showConfirm(type) {
    selectedDownloadType = type;

    if (type === "filtered") {
        filteredIDs = [];
        document.querySelectorAll("#recordsTable tbody tr").forEach(row => {
            if (row.style.display !== "none") {
                filteredIDs.push(row.children[0].innerText.trim());
            }
        });

        if (filteredIDs.length === 0) {
            alert("No filtered results to download.");
            return;
        }

        document.getElementById("confirmText").innerText =
            "Download " + filteredIDs.length + " filtered records?";
    } else {
        document.getElementById("confirmText").innerText = "Download ALL records?";
    }

    document.getElementById("confirmSection").style.display = "block";
}

function setOrCreateHiddenInput(form, name, value) {
    let input = form.querySelector('input[name="' + name + '"]');
    if (!input) {
        input = document.createElement("input");
        input.type = "hidden";
        input.name = name;
        form.appendChild(input);
    }
    input.value = value;
}

function confirmDownload(answer) {
    if (answer === "no") {
        document.getElementById("confirmSection").style.display = "none";
        return;
    }

    let form = document.getElementById("actionForm");

    document.getElementById("downloadChoiceModal").style.display = "none";
    document.getElementById("confirmSection").style.display = "none";

    if (selectedDownloadType === "all") {
        setOrCreateHiddenInput(form, "download_all", "1");
        form.submit();
    }

    if (selectedDownloadType === "filtered") {
        setOrCreateHiddenInput(form, "filtered_ids", JSON.stringify(filteredIDs));
        setOrCreateHiddenInput(form, "download_filtered", "1");
        form.submit();
    }
}

function openArchiveModal() {
    document.getElementById("archiveModal").style.display = "block";

    fetch("load_archived.php")
        .then(r => r.text())
        .then(html => {
            document.getElementById("archivedList").innerHTML = html;
        })
        .catch(() => {
            document.getElementById("archivedList").innerHTML = '<div style="padding:16px;">Unable to load archived records.</div>';
        });
}

function closeArchiveModal() {
    document.getElementById("archiveModal").style.display = "none";
}

window.onclick = function (e) {
    if (e.target === document.getElementById("editModal")) closeModal();
    if (e.target === document.getElementById("archiveModal")) closeArchiveModal();
    if (e.target === document.getElementById("downloadChoiceModal")) {
        document.getElementById("downloadChoiceModal").style.display = "none";
        document.getElementById("confirmSection").style.display = "none";
    }
};

window.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
        closeModal();
        closeArchiveModal();
        document.getElementById("downloadChoiceModal").style.display = "none";
        document.getElementById("confirmSection").style.display = "none";
    }
});
</script>

<script>
window.onpopstate = function () {
    <?php if (!isset($_SESSION['admin_id'])) : ?>
        history.go(1);
    <?php endif; ?>
};

history.pushState(null, null, location.href);
window.addEventListener("popstate", function () {
    history.pushState(null, null, location.href);
});
</script>

</body>
</html>