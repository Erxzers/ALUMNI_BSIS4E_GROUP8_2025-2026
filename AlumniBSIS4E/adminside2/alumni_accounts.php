<?php
session_start();
require_once "db_connect.php";
require_once "ai_job_alignment.php";

/* -----------------------------------
   ACTIVITY LOG — STORE IN SESSION
----------------------------------- */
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

/* -----------------------------------
   ACCESS RULES
----------------------------------- */
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("location: ../login.php");
    exit();
}

$adminCampus = $_SESSION['admin_campus'] ?? 'Malolos';
$canSeeAll   = (strtolower(trim($adminCampus)) === 'malolos');

/* -----------------------------------
   JOB ALIGNMENT LOGIC
----------------------------------- */
function infer_job_alignment($program, $job, $role, $employmentStatus = '') {
    $employmentStatus = strtolower(trim((string)$employmentStatus));
    $program = strtolower(trim((string)$program));
    $job = strtolower(trim((string)$job));
    $role = strtolower(trim((string)$role));
    $fullText = trim($job . ' ' . $role);

    if (strpos($employmentStatus, 'unemploy') !== false) {
        return 'Unemployed';
    }

    if ($fullText === '') {
        return 'Not Aligned';
    }

    $courseGroups = [
        'information_systems' => [
            'course_patterns' => ['bsis', 'information system', 'information systems'],
            'aligned_keywords' => [
                'it', 'information technology', 'information system', 'system', 'developer',
                'programmer', 'software', 'web', 'database', 'technical support', 'tech support',
                'hardware', 'network', 'qa', 'tester', 'analyst', 'computer', 'helpdesk',
                'service desk', 'technician', 'application support', 'systems administrator',
                'systems analyst', 'junior programmer', 'web developer', 'software developer',
                'it support', 'it project', 'data analyst', 'business analyst'
            ]
        ],
        'accountancy_information_systems' => [
            'course_patterns' => ['bsais', 'accountancy information system', 'accountancy information systems', 'ais'],
            'aligned_keywords' => [
                'accounting', 'bookkeeper', 'bookkeeping', 'finance', 'auditor', 'audit',
                'payroll', 'billing', 'accounts', 'tax', 'treasury', 'erp',
                'financial analyst', 'accounting clerk', 'accounting staff',
                'accounting information systems analyst'
            ]
        ],
        'office_management' => [
            'course_patterns' => ['bsom', 'office management'],
            'aligned_keywords' => [
                'office', 'administrative', 'admin', 'secretary', 'clerk', 'records',
                'document', 'customer service', 'front desk', 'receptionist', 'coordinator',
                'executive assistant', 'office manager', 'operations assistant', 'records officer'
            ]
        ],
        'tvet_education' => [
            'course_patterns' => [
                'btvted', 'technical-vocational teacher education',
                'technical vocational teacher education', 'technical-vocational', 'tvet'
            ],
            'aligned_keywords' => [
                'teacher', 'instructor', 'trainer', 'educator', 'faculty', 'lecturer',
                'tvet', 'assessor', 'school', 'teaching', 'skills trainer',
                'technical-vocational teacher', 'senior high school teacher', 'curriculum developer'
            ]
        ],
        'computer_technology' => [
            'course_patterns' => ['act', 'associate in computer technology', 'computer technology'],
            'aligned_keywords' => [
                'it', 'computer', 'technical support', 'tech support', 'hardware', 'network',
                'developer', 'programmer', 'encoder', 'helpdesk', 'service desk', 'technician',
                'computer technician', 'hardware technician', 'network technician'
            ]
        ]
    ];

    $partialKeywords = [
        'office', 'staff', 'assistant', 'admin', 'clerk', 'encoder',
        'secretary', 'cashier', 'coordinator', 'support'
    ];

    $genericAlignedKeywords = [
        'developer', 'programmer', 'analyst', 'technician', 'teacher',
        'instructor', 'trainer', 'accounting', 'finance', 'office',
        'administrator', 'support', 'network', 'database', 'software', 'web'
    ];

    $matchedAlignedKeywords = [];

    foreach ($courseGroups as $group) {
        foreach ($group['course_patterns'] as $pattern) {
            if ($pattern !== '' && strpos($program, $pattern) !== false) {
                $matchedAlignedKeywords = array_merge($matchedAlignedKeywords, $group['aligned_keywords']);
                break 2;
            }
        }
    }

    if (empty($matchedAlignedKeywords)) {
        $matchedAlignedKeywords = $genericAlignedKeywords;
    }

    $alignmentScore = 0;
    $partialScore = 0;

    foreach ($matchedAlignedKeywords as $kw) {
        if ($kw !== '' && strpos($fullText, $kw) !== false) {
            $alignmentScore += 2;
        }
    }

    foreach ($partialKeywords as $kw) {
        if ($kw !== '' && strpos($fullText, $kw) !== false) {
            $partialScore += 1;
        }
    }

    $totalScore = $alignmentScore + $partialScore;

    if ($alignmentScore >= 2) {
        return 'Aligned';
    }

    if ($totalScore >= 1) {
        return 'Partially Aligned';
    }

    return 'Not Aligned';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Alumni Accounts</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    :root{
        --bg:#f4f6fb;
        --card:#ffffff;
        --text:#182018;
        --muted:#687468;
        --brand:#175515;
        --brand2:#2e7d32;
        --line:#e5e7eb;
        --shadow:0 10px 24px rgba(0,0,0,.08);
        --radius:16px;
    }

    *{ box-sizing:border-box; }

    body {
        font-family: "Segoe UI", Arial, sans-serif;
        background: var(--bg);
        margin: 0;
        overflow-x: hidden;
        color: var(--text);
    }

    .content{
        width: calc(100% - 250px);
        margin-left: 250px;
        padding: 20px 20px 34px;
        box-sizing: border-box;
    }

    .page-head{
        background: linear-gradient(135deg, #ffffff, #fbfcfb);
        border:1px solid var(--line);
        border-radius: 20px;
        padding: 20px 20px 16px;
        box-shadow: var(--shadow);
        margin-bottom: 18px;
    }

    .page-head-top{
        display:flex;
        align-items:flex-start;
        justify-content:space-between;
        gap:16px;
        flex-wrap:wrap;
    }

    .page-title{
        margin:0;
        font-size: 30px;
        font-weight: 800;
        color:#101828;
    }

    .page-subtitle{
        margin:8px 0 0;
        color:var(--muted);
        font-size:14px;
        line-height:1.55;
    }

    .viewing-badge{
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:10px 14px;
        border-radius:999px;
        background:rgba(23,85,21,.08);
        color:var(--brand);
        border:1px solid rgba(23,85,21,.12);
        font-weight:800;
        font-size:13px;
        white-space:nowrap;
    }

    .toolbar-card{
        background:#fff;
        border:1px solid var(--line);
        border-radius:16px;
        padding:14px;
        box-shadow: var(--shadow);
        margin-bottom:14px;
    }

    .filters{
        display:flex;
        gap:10px;
        align-items:end;
        flex-wrap:wrap;
    }

    .filter-group{
        display:flex;
        flex-direction:column;
        gap:6px;
    }

    .filter-group label{
        font-weight:800;
        font-size:12px;
        color:#243124;
    }

    .filters select,
    .filters input{
        height:42px;
        padding:0 12px;
        border:1px solid #cfd5cf;
        border-radius:10px;
        font-size:13px;
        background:#fff;
        min-width: 180px;
        outline:none;
    }

    .filters select:focus,
    .filters input:focus{
        border-color:var(--brand2);
        box-shadow:0 0 0 4px rgba(46,125,50,.10);
    }

    .toolbar-actions{
        display:flex;
        gap:10px;
        flex-wrap:wrap;
        margin-top:14px;
        align-items:center;
        justify-content:space-between;
    }

    .quick-filters{
        display:flex;
        gap:8px;
        flex-wrap:wrap;
    }

    .qf-btn,
    .action-btn{
        border:none;
        cursor:pointer;
        border-radius:10px;
        padding:10px 13px;
        font-weight:800;
        font-size:12px;
        transition:transform .18s ease, opacity .18s ease, box-shadow .18s ease;
    }

    .qf-btn{
        background:#eef4ee;
        color:#234123;
        border:1px solid #d8e4d8;
    }

    .qf-btn.active{
        background:var(--brand);
        color:#fff;
        border-color:var(--brand);
        box-shadow:0 8px 18px rgba(23,85,21,.18);
    }

    .action-btn{
        background:#fff;
        color:#182018;
        border:1px solid #d9dfd9;
    }

    .action-btn.primary{
        background:linear-gradient(135deg, var(--brand), var(--brand2));
        color:#fff;
        border:none;
    }

    .action-btn:hover,
    .qf-btn:hover{
        transform:translateY(-1px);
    }

    .toolbar-foot{
        margin-top:12px;
        color:var(--muted);
        font-size:13px;
    }

    .table-card{
        background:#fff;
        border:1px solid var(--line);
        border-radius:18px;
        box-shadow: var(--shadow);
        overflow:hidden;
    }

    .table-wrap{
        overflow-x:auto;
        overflow-y:hidden;
        width:100%;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        table-layout: auto;
        min-width: 1480px;
    }

    th, td {
        padding: 12px 12px;
        border-bottom: 1px solid #ececec;
        text-align: left;
        vertical-align: middle;
        word-break: break-word;
        overflow-wrap: anywhere;
        font-size:13px;
        line-height:1.45;
    }

    th {
        background: #006400;
        color: white;
        white-space: nowrap;
        font-size:13px;
        font-weight:800;
    }

    th.sortable{
        cursor:pointer;
        user-select:none;
        position:relative;
    }

    th.sortable .sort-indicator{
        margin-left:6px;
        opacity:.85;
        font-size:11px;
    }

    tbody tr:hover{
        background:#f9fbf9;
    }

    .photo{
        width:46px;
        height:46px;
        border-radius:10px;
        object-fit:cover;
        border:1px solid #e6e6e6;
        background:#fafafa;
        display:block;
    }

    .name-cell{
        display:flex;
        flex-direction:column;
        gap:4px;
    }

    .name-main{
        font-weight:800;
        color:#101828;
        line-height:1.35;
    }

    .name-sub{
        font-size:12px;
        color:var(--muted);
    }

    .mini-badge{
        display:inline-flex;
        align-items:center;
        gap:6px;
        padding:6px 10px;
        border-radius:999px;
        font-size:11px;
        font-weight:800;
        border:1px solid transparent;
        white-space:nowrap;
        max-width:100%;
    }

    .badge-success{
        background:#e9f6ec;
        color:#1f7a34;
        border-color:#cce9d2;
    }

    .badge-danger{
        background:#fdeceb;
        color:#bf2c24;
        border-color:#f5d0cd;
    }

    .badge-complete{
        background:#e9f6ec;
        color:#1f7a34;
        border-color:#cce9d2;
    }

    .badge-incomplete{
        background:#fff4e5;
        color:#c76d00;
        border-color:#f5dfb8;
    }

    .badge-poor{
        background:#fdeceb;
        color:#bf2c24;
        border-color:#f5d0cd;
    }

    .badge-aligned{
        background:#e9f6ec;
        color:#1f7a34;
        border-color:#cce9d2;
    }

    .badge-partial{
        background:#fff8e6;
        color:#a16207;
        border-color:#f3dfaa;
    }

    .badge-not-aligned{
        background:#fdeceb;
        color:#bf2c24;
        border-color:#f5d0cd;
    }

    .badge-unemployed{
        background:#f3f4f6;
        color:#4b5563;
        border-color:#d1d5db;
    }

    .ai-source-tag{
        display:inline-flex;
        align-items:center;
        gap:5px;
        width:fit-content;
        margin-top:6px;
        padding:4px 8px;
        border-radius:999px;
        font-size:10px;
        font-weight:800;
        white-space:nowrap;
        border:1px solid transparent;
    }

    .ai-source-tag.ai-live{
        background:#e8f5ff;
        color:#075985;
        border-color:#bae6fd;
    }

    .ai-source-tag.ai-fallback{
        background:#fff7ed;
        color:#9a3412;
        border-color:#fed7aa;
    }

    .ai-source-tag.keyword{
        background:#f3f4f6;
        color:#4b5563;
        border-color:#d1d5db;
    }

    .action-cell{
        display:flex;
        gap:8px;
        flex-wrap:wrap;
        align-items:center;
    }

    .view-btn{
        border:none;
        padding:8px 14px;
        border-radius:8px;
        cursor:pointer;
        font-weight:700;
        white-space:nowrap;
        font-size:12px;
        background:#206a35;
        color:white;
    }

    .view-btn.notify{
        background:#b26a00;
    }

    .view-btn:hover{
        opacity:.93;
    }

    .no-results{
        display:none;
        padding:26px 16px;
        text-align:center;
        color:#5d6a5d;
        font-size:14px;
        background:#fff;
        border-top:1px solid var(--line);
    }

    .modal{
        display:none;
        position:fixed;
        inset:0;
        background:rgba(0,0,0,0.6);
        justify-content:center;
        align-items:center;
        z-index:9999;
        padding:14px;
        backdrop-filter: blur(4px);
    }

    .modal-content{
        background:white;
        width:860px;
        max-width:96%;
        max-height:92vh;
        border-radius:18px;
        overflow:hidden;
        box-shadow:0 16px 55px rgba(0,0,0,0.28);
        border:1px solid rgba(255,255,255,.6);
        display:flex;
        flex-direction:column;
    }

    .modal-content.quick-view-modal{
        width:min(1280px, 98vw);
        max-width:min(1280px, 98vw);
    }

    .modal-header{
        background:linear-gradient(135deg, var(--brand), var(--brand2));
        color:#fff;
        padding:16px 18px;
        display:flex;
        justify-content:space-between;
        align-items:center;
        position:relative;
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

    .modal-header h3{
        margin:0;
        font-size:19px;
        font-weight:800;
        position:relative;
        z-index:1;
    }

    .close-btn{
        background:rgba(255,255,255,.14);
        border:none;
        color:#fff;
        width:38px;
        height:38px;
        border-radius:12px;
        font-size:18px;
        cursor:pointer;
        line-height:1;
        position:relative;
        z-index:1;
    }

    .modal-body{
        padding:18px;
        background:#fff;
        overflow-y:auto;
        overflow-x:hidden;
        flex:1;
    }

    .modal-body.quick-view-body{
        max-height:78vh;
        overflow:auto;
        padding:16px;
    }

    .info-wrap{
        display:flex;
        gap:18px;
        flex-wrap:nowrap;
        align-items:flex-start;
    }

    .photo-box{
        width:180px;
        flex:0 0 180px;
        text-align:center;
        position:sticky;
        top:0;
        align-self:flex-start;
    }

    .photo-box img{
        width:140px;
        height:140px;
        border-radius:16px;
        object-fit:cover;
        border:2px solid #e5e5e5;
        background:#fafafa;
        max-width:100%;
    }

    .profile-status{
        margin-top:12px;
        display:flex;
        flex-wrap:wrap;
        gap:8px;
        justify-content:center;
    }

    .info-box{
        flex:1;
        min-width:280px;
    }

    .name{
        font-size:24px;
        font-weight:900;
        margin:0 0 6px;
        color:#101828;
    }

    .sub{
        margin:0 0 16px;
        color:#556155;
        font-size:14px;
        line-height:1.5;
    }

    .section-title{
        margin:18px 0 10px;
        font-size:13px;
        font-weight:900;
        color:#243124;
        text-transform:uppercase;
        letter-spacing:.06em;
    }

    .grid{
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:10px 12px;
    }

    .field{
        border:1px solid #eef0ee;
        background:#f8faf8;
        border-radius:12px;
        padding:11px 12px;
        min-width:0;
    }

    .field b{
        display:block;
        font-size:11px;
        letter-spacing:.4px;
        text-transform:uppercase;
        color:#314231;
        margin-bottom:5px;
    }

    .field span{
        font-size:14px;
        color:#253125;
        word-break:break-word;
        overflow-wrap:anywhere;
        line-height:1.5;
    }

    .modal-footer{
        padding:12px 18px 18px;
        display:flex;
        justify-content:flex-end;
        gap:10px;
        background:#fff;
    }

    .btn-close{
        padding:11px 15px;
        border-radius:10px;
        border:none;
        background:#e3e7e3;
        cursor:pointer;
        font-weight:700;
    }

    .btn-close:hover{ background:#d7ddd7; }

    .quick-view-top{
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:12px;
        margin-bottom:14px;
        flex-wrap:wrap;
    }

    .quick-view-count{
        font-size:13px;
        color:var(--muted);
        font-weight:700;
    }

    .quick-view-table-wrap{
        width:100%;
        overflow:auto;
        border:1px solid #e6ebe6;
        border-radius:14px;
        background:#fff;
    }

    .quick-view-table{
        width:100%;
        min-width:1600px;
        border-collapse:collapse;
        table-layout:auto;
    }

    .quick-view-table th,
    .quick-view-table td{
        padding:12px 10px;
        border-bottom:1px solid #ececec;
        text-align:left;
        vertical-align:top;
        font-size:13px;
        line-height:1.45;
        word-break:break-word;
        overflow-wrap:anywhere;
        white-space:normal;
    }

    .quick-view-table th{
        background:#0c6c1b;
        color:#fff;
        font-weight:800;
        position:sticky;
        top:0;
        z-index:1;
    }

    .quick-view-empty{
        text-align:center;
        padding:28px 12px;
        color:#5d6a5d;
        font-size:14px;
        background:#fafdf9;
        border:1px dashed #d9e4d9;
        border-radius:14px;
    }

    @media (max-width: 1100px){
        .content{ width:100%; margin-left:0; }
    }

    @media (max-width: 720px){
        .grid{ grid-template-columns:1fr; }
        .filters select, .filters input{ min-width: 100%; width:100%; }
        .toolbar-actions{ align-items:flex-start; }
        .page-title{ font-size:24px; }
        .photo-box,
        .info-box{
            width:100%;
            flex:1 1 100%;
        }

        .info-wrap{
            flex-wrap:wrap;
        }

        .photo-box{
            position:static;
        }

        .photo-box img{
            width:120px;
            height:120px;
        }
    }
</style>
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="content">

<?php
if ($canSeeAll) {
    $sql = "
        SELECT 
            aa.username,
            aa.created_at,
            a.first_name,
            a.middle_initial,
            a.last_name,
            up.profile_pic,
            up.email,
            up.phone,
            up.address,
            up.birth_date,
            up.age,
            up.civil_status,
            up.company,
            up.company_address,
            up.role,
            up.job,
            up.other_job_title,
            up.employment_status,
            up.date_started,
            up.experience,
            up.salary,
            up.time_before_first_job,
            up.unemployment_reason,
            up.looking_for_work,
            up.pursuing_further_studies,
            up.facebook,
            up.linkedin,
            COALESCE(NULLIF(TRIM(up.campus), ''), 'Unknown Campus') AS campus,
            COALESCE(NULLIF(TRIM(up.program), ''), '') AS program,
            COALESCE(NULLIF(TRIM(up.year), ''), '') AS year
        FROM alumni_accounts aa
        LEFT JOIN alumni a ON aa.student_id = a.student_id
        LEFT JOIN user_profiles up ON up.username = aa.username
        ORDER BY aa.id DESC
    ";
    $result = $mysqli->query($sql);
} else {
    $sql = "
        SELECT 
            aa.username,
            aa.created_at,
            a.first_name,
            a.middle_initial,
            a.last_name,
            up.profile_pic,
            up.email,
            up.phone,
            up.address,
            up.birth_date,
            up.age,
            up.civil_status,
            up.company,
            up.company_address,
            up.role,
            up.job,
            up.other_job_title,
            up.employment_status,
            up.date_started,
            up.experience,
            up.salary,
            up.time_before_first_job,
            up.unemployment_reason,
            up.looking_for_work,
            up.pursuing_further_studies,
            up.facebook,
            up.linkedin,
            COALESCE(NULLIF(TRIM(up.campus), ''), 'Unknown Campus') AS campus,
            COALESCE(NULLIF(TRIM(up.program), ''), '') AS program,
            COALESCE(NULLIF(TRIM(up.year), ''), '') AS year
        FROM alumni_accounts aa
        LEFT JOIN alumni a ON aa.student_id = a.student_id
        LEFT JOIN user_profiles up ON up.username = aa.username
        WHERE TRIM(LOWER(COALESCE(up.campus, ''))) = TRIM(LOWER(?))
        ORDER BY aa.id DESC
    ";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("s", $adminCampus);
    $stmt->execute();
    $result = $stmt->get_result();
}

$rows = [];
$campuses = [];
$years = [];

if ($result && $result->num_rows > 0) {
    while ($r = $result->fetch_assoc()) {
        $rows[] = $r;

        $camp = $r['campus'] ?? 'Unknown Campus';
        if (!in_array($camp, $campuses)) $campuses[] = $camp;

        $yr = trim((string)($r['year'] ?? ''));
        if ($yr !== "" && !in_array($yr, $years)) $years[] = $yr;
    }
}

sort($campuses);
rsort($years);

if (isset($stmt)) {
    $stmt->close();
}
?>

<div class="page-head">
    <div class="page-head-top">
        <div>
            <h1 class="page-title">Alumni Accounts</h1>
            <p class="page-subtitle"></p>
        </div>

        <div class="viewing-badge">
            <i class="fas fa-building-columns"></i>
            Viewing: <?= htmlspecialchars($canSeeAll ? 'All Campuses' : $adminCampus); ?>
        </div>
    </div>
</div>

<div class="toolbar-card">
    <div class="filters">
        <div class="filter-group">
            <label for="filterCampus">Campus</label>
            <select id="filterCampus">
                <?php if ($canSeeAll): ?>
                    <option value="all">All</option>
                    <?php foreach($campuses as $c): ?>
                        <option value="<?= htmlspecialchars($c); ?>"><?= htmlspecialchars($c); ?></option>
                    <?php endforeach; ?>
                <?php else: ?>
                    <option value="<?= htmlspecialchars($adminCampus); ?>"><?= htmlspecialchars($adminCampus); ?></option>
                <?php endif; ?>
            </select>
        </div>

        <div class="filter-group">
            <label for="filterYear">Batch</label>
            <select id="filterYear">
                <option value="all">All</option>
                <?php foreach($years as $y): ?>
                    <option value="<?= htmlspecialchars($y); ?>"><?= htmlspecialchars($y); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-group">
            <label for="filterSearch">Search</label>
            <input type="text" id="filterSearch" placeholder="Type name, user ID, company, role...">
        </div>
    </div>

    <div class="toolbar-actions">
        <div class="quick-filters">
            <button class="qf-btn active" data-quick="all">All</button>
            <button class="qf-btn" data-quick="employed">Employed</button>
            <button class="qf-btn" data-quick="unemployed">Unemployed</button>
        </div>

        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <button class="action-btn" type="button" onclick="resetFilters()">
                <i class="fas fa-rotate-left"></i> Reset Filters
            </button>

            <button class="action-btn" type="button" onclick="openQuickView()">
                <i class="fas fa-table"></i> Quick View
            </button>

            <button class="action-btn" type="button" onclick="notifyVisibleAlumni()">
                <i class="fas fa-envelope"></i> Notify Visible
            </button>

            <button class="action-btn primary" type="button" onclick="exportVisibleCSV()">
                <i class="fas fa-file-arrow-down"></i> Export Visible CSV
            </button>
        </div>
    </div>

    <div class="toolbar-foot" id="resultCounter">
        Showing 0 result(s).
    </div>
</div>

<div class="table-card">
    <div class="table-wrap">
        <table id="accountsTable">
            <thead>
                <tr>
                    <th style="width:78px;">Photo</th>
                    <th class="sortable" data-sort="name" style="min-width:220px;">Name <span class="sort-indicator">↕</span></th>
                    <th class="sortable" data-sort="username" style="width:140px;">UserID <span class="sort-indicator">↕</span></th>
                    <th class="sortable" data-sort="campus" style="width:170px;">Campus <span class="sort-indicator">↕</span></th>
                    <th class="sortable" data-sort="year" style="width:110px;">Batch <span class="sort-indicator">↕</span></th>
                    <th class="sortable" data-sort="employment" style="width:180px;">Employment <span class="sort-indicator">↕</span></th>
                    <th style="width:170px;">Job Alignment</th>
                    <th class="sortable" data-sort="role" style="width:180px;">Position / Role <span class="sort-indicator">↕</span></th>
                    <th class="sortable" data-sort="job" style="width:190px;">Job Title <span class="sort-indicator">↕</span></th>
                    <th class="sortable" data-sort="company" style="min-width:180px;">Company <span class="sort-indicator">↕</span></th>
                    <th style="width:150px;">Profile Status</th>
                    <th style="width:180px;">Action</th>
                </tr>
            </thead>

            <tbody id="accountsTbody">
            <?php if (!empty($rows)): ?>
                <?php foreach($rows as $row): ?>
                    <?php
                        $name = trim(
                            ($row['first_name'] ?? '') . ' ' .
                            (!empty($row['middle_initial']) ? ($row['middle_initial'] . '. ') : '') .
                            ($row['last_name'] ?? '')
                        );

                        if ($name === '') {
                            $name = 'Unnamed Alumni';
                        }

                        $pic = trim((string)($row['profile_pic'] ?? ''));
                        if ($pic === "") $pic = "images/default.png";

                        if ($pic !== "images/default.png" && strpos($pic, "/") === false && strpos($pic, "\\") === false) {
                            $pic = "../uploads/" . $pic;
                        }

                        if (strpos($pic, "uploads/") === 0) {
                            $pic = "../" . $pic;
                        }

                        $email = trim((string)($row['email'] ?? ''));
                        $phone = trim((string)($row['phone'] ?? ''));
                        $address = trim((string)($row['address'] ?? ''));
                        $birthDate = trim((string)($row['birth_date'] ?? ''));
                        $age = trim((string)($row['age'] ?? ''));
                        $civilStatus = trim((string)($row['civil_status'] ?? ''));
                        $company = trim((string)($row['company'] ?? ''));
                        $companyAddress = trim((string)($row['company_address'] ?? ''));
                        $role = trim((string)($row['role'] ?? ''));
                        $campus  = $row['campus'] ?? 'Unknown Campus';
                        $year    = trim((string)($row['year'] ?? ''));
                        $jobRaw  = trim((string)($row['job'] ?? ''));
                        $otherJob = trim((string)($row['other_job_title'] ?? ''));

                        $job = ($jobRaw === 'Others' && $otherJob !== '') ? $otherJob : $jobRaw;
                        $program = trim((string)($row['program'] ?? ''));
                        $dateStarted = trim((string)($row['date_started'] ?? ''));
                        $experience = trim((string)($row['experience'] ?? ''));
                        $salary = trim((string)($row['salary'] ?? ''));
                        $timeBeforeFirstJob = trim((string)($row['time_before_first_job'] ?? ''));
                        $unemploymentReason = trim((string)($row['unemployment_reason'] ?? ''));
                        $lookingForWork = trim((string)($row['looking_for_work'] ?? ''));
                        $pursuingFurtherStudies = trim((string)($row['pursuing_further_studies'] ?? ''));
                        $facebook = trim((string)($row['facebook'] ?? ''));
                        $linkedin = trim((string)($row['linkedin'] ?? ''));
                        $employmentRaw = trim((string)($row['employment_status'] ?? ''));
                        $employmentNormalized = strtolower($employmentRaw);

                        if (strpos($employmentNormalized, 'unemploy') !== false) {
                            $employmentDisplay = $employmentRaw !== '' ? $employmentRaw : 'Unemployed';
                            $employmentClass = 'badge-danger';
                            $employmentQuick = 'unemployed';
                            $isUnemployed = true;
                        } elseif (
                            strpos($employmentNormalized, 'employ') !== false ||
                            $company !== ''
                        ) {
                            $employmentDisplay = $employmentRaw !== '' ? $employmentRaw : 'Employed';
                            $employmentClass = 'badge-success';
                            $employmentQuick = 'employed';
                            $isUnemployed = false;
                        } else {
                            $employmentDisplay = $employmentRaw !== '' ? $employmentRaw : 'Unemployed';
                            $employmentClass = 'badge-danger';
                            $employmentQuick = 'unemployed';
                            $isUnemployed = true;
                        }

                        /* =========================================================
                           AI ONLY FOR OTHERS JOB TITLE
                           Fixed dropdown job titles use keyword logic.
                           Others + typed job title uses AI.
                           If AI fails, it falls back to keyword logic.
                           ========================================================= */
                        $alignmentSourceText = '';
                        $alignmentSourceClass = '';

                        if ($isUnemployed) {
                            $alignmentStatus = 'Unemployed';
                        } else {
                            $isOtherJob = (strtolower(trim($jobRaw)) === 'others' && $otherJob !== '');

                            if ($isOtherJob) {
                                $aiResult = analyze_job_alignment_ai($program, $otherJob);

                                if (
                                    isset($aiResult['alignment']) &&
                                    in_array($aiResult['alignment'], ['Aligned', 'Partially Aligned', 'Not Aligned'])
                                ) {
                                    $alignmentStatus = $aiResult['alignment'];
                                    $alignmentSourceText = 'AI-Assisted Review';
                                    $alignmentSourceClass = 'ai-live';
                                } else {
                                    $alignmentStatus = infer_job_alignment($program, $otherJob, $role, $employmentDisplay);
                                    $alignmentSourceText = 'AI Fallback: ' . ($aiResult['reason'] ?? 'Unknown error');
                                    $alignmentSourceClass = 'ai-fallback';
                                }
                            } else {
                                $alignmentStatus = infer_job_alignment($program, $jobRaw, $role, $employmentDisplay);
                                $alignmentSourceText = 'System-Based Review';
                                $alignmentSourceClass = 'keyword';
                            }
                        }

                        if ($alignmentStatus === 'Aligned') {
                            $alignmentClass = 'badge-aligned';
                        } elseif ($alignmentStatus === 'Partially Aligned') {
                            $alignmentClass = 'badge-partial';
                        } elseif ($alignmentStatus === 'Not Aligned') {
                            $alignmentClass = 'badge-not-aligned';
                        } else {
                            $alignmentClass = 'badge-unemployed';
                        }

                        $missingFields = 0;
                        if (strtolower(trim((string)$campus)) === 'unknown campus') $missingFields++;
                        if ($year === '') $missingFields++;
                        if ($employmentRaw === '') $missingFields++;

                        if ($isUnemployed) {
                            $profileStatus = 'Incomplete';
                            $profileClass = 'badge-incomplete';
                            $profileQuick = 'incomplete';
                        } else {
                            if ($company === '') $missingFields++;
                            if ($role === '') $missingFields++;
                            if ($job === '') $missingFields++;
                            if ($dateStarted === '') $missingFields++;

                            if ($missingFields === 0) {
                                $profileStatus = 'Complete';
                                $profileClass = 'badge-complete';
                                $profileQuick = 'complete';
                            } elseif ($missingFields <= 2) {
                                $profileStatus = 'Incomplete';
                                $profileClass = 'badge-incomplete';
                                $profileQuick = 'incomplete';
                            } else {
                                $profileStatus = 'Needs Update';
                                $profileClass = 'badge-poor';
                                $profileQuick = 'incomplete';
                            }
                        }

                        $quickCompany = $isUnemployed ? 'Not applicable' : ($company !== '' ? $company : 'Not provided');
                        $quickRole = $isUnemployed ? 'Not applicable' : ($role !== '' ? $role : 'Not provided');
                        $quickJob = $isUnemployed ? 'Not applicable' : ($job !== '' ? $job : 'Not provided');
                        $quickDateStarted = $isUnemployed ? 'Not applicable' : ($dateStarted !== '' ? $dateStarted : 'Not provided');
                    ?>
                    <tr class="acc-row"
                        data-campus="<?= htmlspecialchars($campus); ?>"
                        data-year="<?= htmlspecialchars($year); ?>"
                        data-email="<?= htmlspecialchars($email); ?>"
                        data-fullname="<?= htmlspecialchars($name); ?>"
                        data-search="<?= htmlspecialchars(strtolower($name . ' ' . $row['username'] . ' ' . $company . ' ' . $role . ' ' . $job . ' ' . $employmentDisplay . ' ' . $program . ' ' . $dateStarted . ' ' . $birthDate . ' ' . $age . ' ' . $civilStatus . ' ' . $phone . ' ' . $address . ' ' . $experience . ' ' . $salary . ' ' . $timeBeforeFirstJob . ' ' . $unemploymentReason . ' ' . $lookingForWork . ' ' . $pursuingFurtherStudies . ' ' . $alignmentStatus)); ?>"
                        data-employment="<?= htmlspecialchars($employmentQuick); ?>"
                        data-profile="<?= htmlspecialchars($profileQuick); ?>"
                        data-sort-name="<?= htmlspecialchars(strtolower($name)); ?>"
                        data-sort-username="<?= htmlspecialchars(strtolower((string)$row['username'])); ?>"
                        data-sort-campus="<?= htmlspecialchars(strtolower((string)$campus)); ?>"
                        data-sort-year="<?= htmlspecialchars(strtolower((string)$year)); ?>"
                        data-sort-employment="<?= htmlspecialchars(strtolower((string)$employmentDisplay)); ?>"
                        data-sort-role="<?= htmlspecialchars(strtolower((string)$role)); ?>"
                        data-sort-job="<?= htmlspecialchars(strtolower((string)$job)); ?>"
                        data-sort-company="<?= htmlspecialchars(strtolower((string)$company)); ?>"
                        data-qv-name="<?= htmlspecialchars($name); ?>"
                        data-qv-campus="<?= htmlspecialchars($campus); ?>"
                        data-qv-program="<?= htmlspecialchars($program !== '' ? $program : 'Not provided'); ?>"
                        data-qv-batch="<?= htmlspecialchars($year !== '' ? $year : 'Not provided'); ?>"
                        data-qv-birth-date="<?= htmlspecialchars($birthDate !== '' ? $birthDate : 'Not provided'); ?>"
                        data-qv-age="<?= htmlspecialchars($age !== '' ? $age : 'Not provided'); ?>"
                        data-qv-civil-status="<?= htmlspecialchars($civilStatus !== '' ? $civilStatus : 'Not provided'); ?>"
                        data-qv-phone="<?= htmlspecialchars($phone !== '' ? $phone : 'Not provided'); ?>"
                        data-qv-address="<?= htmlspecialchars($address !== '' ? $address : 'Not provided'); ?>"
                        data-qv-company="<?= htmlspecialchars($quickCompany); ?>"
                        data-qv-role="<?= htmlspecialchars($quickRole); ?>"
                        data-qv-job="<?= htmlspecialchars($quickJob); ?>"
                        data-qv-date-started="<?= htmlspecialchars($quickDateStarted); ?>"
                    >
                        <td><img class="photo" src="<?= htmlspecialchars($pic); ?>" alt="Photo"></td>

                        <td>
                            <div class="name-cell">
                                <div class="name-main"><?= htmlspecialchars($name); ?></div>
                                <div class="name-sub"><?= htmlspecialchars($row['program'] ?: 'No program provided'); ?></div>
                            </div>
                        </td>

                        <td><?= htmlspecialchars($row['username']); ?></td>
                        <td><?= htmlspecialchars($campus); ?></td>
                        <td><?= htmlspecialchars($year !== '' ? $year : '—'); ?></td>

                        <td>
                            <span class="mini-badge <?= $employmentClass; ?>">
                                <i class="fas fa-circle"></i> <?= htmlspecialchars($employmentDisplay); ?>
                            </span>
                        </td>

                        <td>
                            <span class="mini-badge <?= $alignmentClass; ?>">
                                <i class="fas fa-check-circle"></i> <?= htmlspecialchars($alignmentStatus); ?>
                            </span>

                            <?php if (!$isUnemployed && $alignmentSourceText !== ''): ?>
                                <div class="ai-source-tag <?= htmlspecialchars($alignmentSourceClass); ?>">
                                    <i class="fas <?= $alignmentSourceClass === 'ai-live' ? 'fa-robot' : ($alignmentSourceClass === 'ai-fallback' ? 'fa-triangle-exclamation' : 'fa-key'); ?>"></i>
                                    <?= htmlspecialchars($alignmentSourceText); ?>
                                </div>
                            <?php endif; ?>
                        </td>

                        <td><?= htmlspecialchars($isUnemployed ? 'Not applicable' : ($role !== '' ? $role : 'Not provided')); ?></td>
                        <td><?= htmlspecialchars($isUnemployed ? 'Not applicable' : ($job !== '' ? $job : 'Not provided')); ?></td>
                        <td><?= htmlspecialchars($isUnemployed ? 'Not applicable' : ($company !== '' ? $company : 'Not provided')); ?></td>

                        <td>
                            <span class="mini-badge <?= $profileClass; ?>">
                                <i class="fas fa-clipboard-check"></i> <?= htmlspecialchars($profileStatus); ?>
                            </span>
                        </td>

                        <td>
                            <div class="action-cell">
                                <button class="view-btn" onclick='viewAccount(<?= json_encode($row["username"] ?? ""); ?>)'>View</button>
                                <button class="view-btn notify" onclick='notifyAlumni(<?= json_encode($name); ?>, <?= json_encode($email); ?>)'>Notify</button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr id="emptyFallbackRow"><td colspan="12" style="text-align:center;padding:20px;">No accounts found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="no-results" id="noResultsBox">
        <i class="fas fa-filter-circle-xmark" style="font-size:18px;margin-bottom:8px;display:block;"></i>
        No alumni match the selected filters.
    </div>
</div>

</div>

<div class="modal" id="accountModal">
  <div class="modal-content">
    <div class="modal-header">
      <h3>Alumni Profile Information</h3>
      <button class="close-btn" onclick="closeModal()">&times;</button>
    </div>

    <div class="modal-body">
      <div id="accountDetails">Loading...</div>
    </div>

    <div class="modal-footer">
      <button class="btn-close" onclick="closeModal()">Close</button>
    </div>
  </div>
</div>

<div class="modal" id="quickViewModal">
  <div class="modal-content quick-view-modal">
    <div class="modal-header">
      <h3>Quick View of Filtered Alumni Records</h3>
      <button class="close-btn" onclick="closeQuickView()">&times;</button>
    </div>

    <div class="modal-body quick-view-body">
      <div id="quickViewContent"></div>
    </div>

    <div class="modal-footer">
      <button class="btn-close" onclick="closeQuickView()">Close</button>
    </div>
  </div>
</div>

<script>
function escapeHtml(s){
  if (s === null || s === undefined) return "";
  return String(s).replace(/[&<>"']/g, (m) => ({
    "&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;","'":"&#039;"
  }[m]));
}

function resolvePhotoPath(raw){
  let photo = (raw && String(raw).trim() !== "") ? String(raw).trim() : "images/default.png";
  if (photo !== "images/default.png" && !photo.includes("/") && !photo.includes("\\")) {
    photo = "../uploads/" + photo;
  }
  if (photo.startsWith("uploads/")) {
    photo = "../" + photo;
  }
  return photo;
}

function getEmploymentMeta(status, company){
  const s = (status || "").trim().toLowerCase();
  const c = (company || "").trim();

  if (s.includes("unemploy")) {
    return { text: status || "Unemployed", cls: "badge-danger", isUnemployed: true };
  }

  if (s.includes("employ") || c !== "") {
    return { text: status || "Employed", cls: "badge-success", isUnemployed: false };
  }

  return { text: status || "Unemployed", cls: "badge-danger", isUnemployed: true };
}

function getAlignmentMeta(program, job, role, status){
  const s = (status || "").trim().toLowerCase();
  const p = (program || "").trim().toLowerCase();
  let j = (job || "").trim().toLowerCase();
  let r = (role || "").trim().toLowerCase();
  let fullText = (j + " " + r).trim();

  if (s.includes("unemploy")) {
    return { text:"Unemployed", cls:"badge-unemployed" };
  }

  if (fullText === "") {
    return { text:"Not Aligned", cls:"badge-not-aligned" };
  }

  const courseGroups = {
    information_systems: {
      course_patterns: ['bsis','information system','information systems'],
      aligned_keywords: [
        'it','information technology','information system','system','developer',
        'programmer','software','web','database','technical support','tech support',
        'hardware','network','qa','tester','analyst','computer','helpdesk',
        'service desk','technician','application support','systems administrator',
        'systems analyst','junior programmer','web developer','software developer',
        'it support','it project','data analyst','business analyst'
      ]
    },
    accountancy_information_systems: {
      course_patterns: ['bsais','accountancy information system','accountancy information systems','ais'],
      aligned_keywords: [
        'accounting','bookkeeper','bookkeeping','finance','auditor','audit',
        'payroll','billing','accounts','tax','treasury','erp',
        'financial analyst','accounting clerk','accounting staff',
        'accounting information systems analyst'
      ]
    },
    office_management: {
      course_patterns: ['bsom','office management'],
      aligned_keywords: [
        'office','administrative','admin','secretary','clerk','records',
        'document','customer service','front desk','receptionist','coordinator',
        'executive assistant','office manager','operations assistant','records officer'
      ]
    },
    tvet_education: {
      course_patterns: ['btvted','technical-vocational teacher education','technical vocational teacher education','technical-vocational','tvet'],
      aligned_keywords: [
        'teacher','instructor','trainer','educator','faculty','lecturer',
        'tvet','assessor','school','teaching','skills trainer',
        'technical-vocational teacher','senior high school teacher','curriculum developer'
      ]
    },
    computer_technology: {
      course_patterns: ['act','associate in computer technology','computer technology'],
      aligned_keywords: [
        'it','computer','technical support','tech support','hardware','network',
        'developer','programmer','encoder','helpdesk','service desk','technician',
        'computer technician','hardware technician','network technician'
      ]
    }
  };

  const partialKeywords = ['office','staff','assistant','admin','clerk','encoder','secretary','cashier','coordinator','support'];
  const genericAlignedKeywords = ['developer','programmer','analyst','technician','teacher','instructor','trainer','accounting','finance','office','administrator','support','network','database','software','web'];

  let matchedAlignedKeywords = [];

  outerLoop:
  for (const key in courseGroups) {
    const group = courseGroups[key];
    for (const pattern of group.course_patterns) {
      if (pattern !== '' && p.includes(pattern)) {
        matchedAlignedKeywords = group.aligned_keywords.slice();
        break outerLoop;
      }
    }
  }

  if (matchedAlignedKeywords.length === 0) {
    matchedAlignedKeywords = genericAlignedKeywords.slice();
  }

  let alignmentScore = 0;
  let partialScore = 0;

  matchedAlignedKeywords.forEach(kw => {
    if (kw !== '' && fullText.includes(kw)) alignmentScore += 2;
  });

  partialKeywords.forEach(kw => {
    if (kw !== '' && fullText.includes(kw)) partialScore += 1;
  });

  const totalScore = alignmentScore + partialScore;

  if (alignmentScore >= 2) return { text:"Aligned", cls:"badge-aligned" };
  if (totalScore >= 1) return { text:"Partially Aligned", cls:"badge-partial" };
  return { text:"Not Aligned", cls:"badge-not-aligned" };
}

function getProfileMeta(data){
  const employment = getEmploymentMeta(data.employment_status, data.company);
  let missing = 0;

  if (!data.campus || String(data.campus).trim().toLowerCase() === "unknown campus") missing++;
  if (!data.year || String(data.year).trim() === "") missing++;
  if (!data.employment_status || String(data.employment_status).trim() === "") missing++;

  if (employment.isUnemployed) {
    return { text:"Incomplete", cls:"badge-incomplete" };
  }

  if (!data.company || String(data.company).trim() === "") missing++;
  if (!data.role || String(data.role).trim() === "") missing++;
  if (!data.job || String(data.job).trim() === "") missing++;
  if (!data.date_started || String(data.date_started).trim() === "") missing++;

  if (missing === 0) return { text:"Complete", cls:"badge-complete" };
  if (missing <= 2) return { text:"Incomplete", cls:"badge-incomplete" };
  return { text:"Needs Update", cls:"badge-poor" };
}

function viewAccount(username){
  document.getElementById("accountDetails").innerHTML = "Loading...";
  document.getElementById("accountModal").style.display = "flex";

  fetch("get_alumni_account_details.php?username=" + encodeURIComponent(username))
    .then(res => res.json())
    .then(data => {
      if (!data || data.error) {
        document.getElementById("accountDetails").innerHTML = "No details found.";
        return;
      }

      const photo = resolvePhotoPath(data.profile_pic);
      const employment = getEmploymentMeta(data.employment_status, data.company);
      const displayJob = (data.job === "Others" && data.other_job_title)
        ? data.other_job_title
        : data.job;

      const alignment = getAlignmentMeta(data.program, displayJob, data.role, data.employment_status);
      const profile = getProfileMeta(data);

      let employmentSection = `
        <div class="section-title">Employment Information</div>
        <div class="grid">
          <div class="field"><b>Employment Status</b><span>${escapeHtml(data.employment_status || employment.text || "Not provided")}</span></div>
          <div class="field"><b>Job Alignment</b><span><span class="mini-badge ${alignment.cls}"><i class="fas fa-check-circle"></i> ${escapeHtml(alignment.text)}</span></span></div>
      `;

      if (!employment.isUnemployed) {
        employmentSection += `
          <div class="field"><b>Position / Role</b><span>${escapeHtml(data.role || "Not provided")}</span></div>
          <div class="field"><b>Job Title</b><span>${escapeHtml(displayJob || "Not provided")}</span></div>
          <div class="field"><b>Company</b><span>${escapeHtml(data.company || "Not provided")}</span></div>
          <div class="field"><b>Company Address</b><span>${escapeHtml(data.company_address || "Not provided")}</span></div>
          <div class="field"><b>Date Started</b><span>${escapeHtml(data.date_started || "Not provided")}</span></div>
          <div class="field"><b>Years of Experience</b><span>${escapeHtml(data.experience || "Not provided")}</span></div>
          <div class="field"><b>Average Salary</b><span>${escapeHtml(data.salary || "Not provided")}</span></div>
          <div class="field"><b>First job Waiting Time</b><span>${escapeHtml(data.time_before_first_job || "Not provided")}</span></div>
        `;
      } else {
        employmentSection += `
          <div class="field"><b>Reason for Unemployment</b><span>${escapeHtml(data.unemployment_reason || "Not provided")}</span></div>
          <div class="field"><b>Currently Looking for Work</b><span>${escapeHtml(data.looking_for_work || "Not provided")}</span></div>
          <div class="field"><b>Currently Pursuing Further Studies</b><span>${escapeHtml(data.pursuing_further_studies || "Not provided")}</span></div>
          <div class="field"><b>First job Waiting Time</b><span>${escapeHtml(data.time_before_first_job || "Not provided")}</span></div>
        `;
      }

      employmentSection += `</div>`;

      let socialSection = `
        <div class="section-title">Social Links</div>
        <div class="grid">
          <div class="field"><b>Facebook</b><span>${escapeHtml(data.facebook || "Not provided")}</span></div>
          <div class="field"><b>LinkedIn</b><span>${escapeHtml(data.linkedin || "Not provided")}</span></div>
        </div>
      `;

      document.getElementById("accountDetails").innerHTML = `
        <div class="info-wrap">
          <div class="photo-box">
            <img src="${escapeHtml(photo)}" alt="Profile Photo">
            <div class="profile-status">
              <span class="mini-badge ${employment.cls}">
                <i class="fas fa-circle"></i> ${escapeHtml(employment.text)}
              </span>
              <span class="mini-badge ${alignment.cls}">
                <i class="fas fa-check-circle"></i> ${escapeHtml(alignment.text)}
              </span>
              <span class="mini-badge ${profile.cls}">
                <i class="fas fa-clipboard-check"></i> ${escapeHtml(profile.text)}
              </span>
            </div>
          </div>

          <div class="info-box">
            <p class="name">${escapeHtml(data.name || "Alumni")}</p>
            <p class="sub">
              ${escapeHtml(data.program || "No program provided")}
              ${data.year ? " • Batch " + escapeHtml(data.year) : ""}
              ${data.campus ? " • " + escapeHtml(data.campus) : ""}
            </p>

            <div class="section-title">Basic Information</div>
            <div class="grid">
              <div class="field"><b>User ID</b><span>${escapeHtml(data.username || username)}</span></div>
              <div class="field"><b>Email</b><span>${escapeHtml(data.email || "Not provided")}</span></div>
              <div class="field"><b>Phone</b><span>${escapeHtml(data.phone || "Not provided")}</span></div>
              <div class="field"><b>Address</b><span>${escapeHtml(data.address || "Not provided")}</span></div>
              <div class="field"><b>Birth Date</b><span>${escapeHtml(data.birth_date || "Not provided")}</span></div>
              <div class="field"><b>Age</b><span>${escapeHtml(data.age || "Not provided")}</span></div>
              <div class="field"><b>Civil Status</b><span>${escapeHtml(data.civil_status || "Not provided")}</span></div>
              <div class="field"><b>Campus</b><span>${escapeHtml(data.campus || "Not provided")}</span></div>
              <div class="field"><b>Program</b><span>${escapeHtml(data.program || "Not provided")}</span></div>
              <div class="field"><b>Batch</b><span>${escapeHtml(data.year || "Not provided")}</span></div>
            </div>

            ${employmentSection}
            ${socialSection}
          </div>
        </div>
      `;
    })
    .catch(() => {
      document.getElementById("accountDetails").innerHTML = "Error loading details.";
    });
}

function closeModal(){
  document.getElementById("accountModal").style.display = "none";
}

function getVisibleRows(){
  return rows.filter(r => r.style.display !== "none");
}

function openQuickView(){
  const visibleRows = getVisibleRows();
  const box = document.getElementById("quickViewContent");
  const modal = document.getElementById("quickViewModal");

  if (visibleRows.length === 0) {
    box.innerHTML = `
      <div class="quick-view-empty">
        <i class="fas fa-table" style="font-size:20px;margin-bottom:8px;display:block;"></i>
        No alumni records available for the current filters.
      </div>
    `;
    modal.style.display = "flex";
    return;
  }

  let tableRows = "";

  visibleRows.forEach((row, index) => {
    const name = row.getAttribute("data-qv-name") || "";
    const campus = row.getAttribute("data-qv-campus") || "";
    const program = row.getAttribute("data-qv-program") || "";
    const batch = row.getAttribute("data-qv-batch") || "";
    const birthDate = row.getAttribute("data-qv-birth-date") || "";
    const age = row.getAttribute("data-qv-age") || "";
    const civilStatus = row.getAttribute("data-qv-civil-status") || "";
    const phone = row.getAttribute("data-qv-phone") || "";
    const address = row.getAttribute("data-qv-address") || "";
    const company = row.getAttribute("data-qv-company") || "";
    const role = row.getAttribute("data-qv-role") || "";
    const job = row.getAttribute("data-qv-job") || "";
    const dateStarted = row.getAttribute("data-qv-date-started") || "";

    tableRows += `
      <tr>
        <td>${index + 1}</td>
        <td>${escapeHtml(name)}</td>
        <td>${escapeHtml(campus)}</td>
        <td>${escapeHtml(program)}</td>
        <td>${escapeHtml(batch)}</td>
        <td>${escapeHtml(birthDate)}</td>
        <td>${escapeHtml(age)}</td>
        <td>${escapeHtml(civilStatus)}</td>
        <td>${escapeHtml(phone)}</td>
        <td>${escapeHtml(address)}</td>
        <td>${escapeHtml(company)}</td>
        <td>${escapeHtml(role)}</td>
        <td>${escapeHtml(job)}</td>
        <td>${escapeHtml(dateStarted)}</td>
      </tr>
    `;
  });

  box.innerHTML = `
    <div class="quick-view-top">
      <div class="quick-view-count">
        Showing ${visibleRows.length} filtered alumni record(s).
      </div>
    </div>

    <div class="quick-view-table-wrap">
      <table class="quick-view-table">
        <thead>
          <tr>
            <th style="width:70px;">#</th>
            <th>Name</th>
            <th>Campus</th>
            <th>Program</th>
            <th>Batch</th>
            <th>Birth Date</th>
            <th>Age</th>
            <th>Civil Status</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Company</th>
            <th>Position / Role</th>
            <th>Job Title</th>
            <th>Date Started</th>
          </tr>
        </thead>
        <tbody>
          ${tableRows}
        </tbody>
      </table>
    </div>
  `;

  modal.style.display = "flex";
}

function closeQuickView(){
  document.getElementById("quickViewModal").style.display = "none";
}

window.addEventListener("click", function(e){
  const modal = document.getElementById("accountModal");
  const quickModal = document.getElementById("quickViewModal");

  if(e.target === modal){
    closeModal();
  }

  if(e.target === quickModal){
    closeQuickView();
  }
});

window.addEventListener("keydown", function(e){
  if(e.key === "Escape"){
    closeModal();
    closeQuickView();
  }
});

const campusSel = document.getElementById("filterCampus");
const yearSel   = document.getElementById("filterYear");
const searchInp = document.getElementById("filterSearch");
const rows      = Array.from(document.querySelectorAll(".acc-row"));
const resultCounter = document.getElementById("resultCounter");
const noResultsBox = document.getElementById("noResultsBox");
const quickButtons = Array.from(document.querySelectorAll(".qf-btn"));

let activeQuickFilter = "all";
let currentSort = { key: "", dir: "asc" };

function applyFilters(){
  const c = campusSel.value;
  const y = yearSel.value;
  const t = searchInp.value.trim().toLowerCase();

  let visibleCount = 0;

  rows.forEach(r=>{
    const rc = r.getAttribute("data-campus");
    const ry = r.getAttribute("data-year");
    const rs = r.getAttribute("data-search") || "";
    const re = r.getAttribute("data-employment");

    const okCampus = (c === "all" || rc === c);
    const okYear   = (y === "all" || ry === y);
    const okSearch = (t === "" || rs.includes(t));

    let okQuick = true;
    if(activeQuickFilter === "employed") okQuick = (re === "employed");
    else if(activeQuickFilter === "unemployed") okQuick = (re === "unemployed");

    const show = okCampus && okYear && okSearch && okQuick;
    r.style.display = show ? "" : "none";

    if(show) visibleCount++;
  });

  resultCounter.textContent = "Showing " + visibleCount + " result(s).";
  noResultsBox.style.display = visibleCount === 0 && rows.length > 0 ? "block" : "none";
}

function setQuickFilter(filterKey){
  activeQuickFilter = filterKey;
  quickButtons.forEach(btn => {
    btn.classList.toggle("active", btn.getAttribute("data-quick") === filterKey);
  });
  applyFilters();
}

quickButtons.forEach(btn=>{
  btn.addEventListener("click", function(){
    setQuickFilter(btn.getAttribute("data-quick"));
  });
});

function resetFilters(){
  campusSel.value = "all";
  yearSel.value = "all";
  searchInp.value = "";
  setQuickFilter("all");
}

campusSel.addEventListener("change", applyFilters);
yearSel.addEventListener("change", applyFilters);
searchInp.addEventListener("keyup", applyFilters);

const tableBody = document.getElementById("accountsTbody");
const sortableHeaders = document.querySelectorAll("th.sortable");

function sortTable(key){
  const dir = (currentSort.key === key && currentSort.dir === "asc") ? "desc" : "asc";
  currentSort = { key, dir };

  const sorted = rows.slice().sort((a, b) => {
    let av = (a.getAttribute("data-sort-" + key) || "").trim().toLowerCase();
    let bv = (b.getAttribute("data-sort-" + key) || "").trim().toLowerCase();

    const an = parseFloat(av);
    const bn = parseFloat(bv);
    const bothNumeric = av !== "" && bv !== "" && !isNaN(an) && !isNaN(bn);

    let result = 0;
    if (bothNumeric) {
      result = an - bn;
    } else {
      result = av.localeCompare(bv, undefined, { numeric:true, sensitivity:"base" });
    }

    return dir === "asc" ? result : -result;
  });

  sorted.forEach(row => tableBody.appendChild(row));

  sortableHeaders.forEach(h => {
    const span = h.querySelector(".sort-indicator");
    if (!span) return;
    if (h.getAttribute("data-sort") === key) {
      span.textContent = dir === "asc" ? "↑" : "↓";
    } else {
      span.textContent = "↕";
    }
  });

  applyFilters();
}

sortableHeaders.forEach(h => {
  h.addEventListener("click", function(){
    sortTable(h.getAttribute("data-sort"));
  });
});

function exportVisibleCSV(){
  const headers = ["Name", "UserID", "Campus", "Batch", "Employment", "Position / Role", "Job Title", "Company", "Profile Status"];
  const visibleRows = rows.filter(r => r.style.display !== "none");

  let csv = [headers.map(v => `"${String(v).replace(/"/g, '""')}"`).join(",")];

  visibleRows.forEach(r => {
    const cells = r.querySelectorAll("td");

    const name = cells[1]?.querySelector(".name-main")?.textContent?.trim() || "";
    const userId = cells[2]?.textContent?.trim() || "";
    const campus = cells[3]?.textContent?.trim() || "";
    const batch = cells[4]?.textContent?.trim() || "";
    const employment = cells[5]?.textContent?.trim() || "";
    const role = cells[7]?.textContent?.trim() || "";
    const job = cells[8]?.textContent?.trim() || "";
    const company = cells[9]?.textContent?.trim() || "";
    const profile = cells[10]?.textContent?.trim() || "";

    const rowData = [name, userId, campus, batch, employment, role, job, company, profile]
      .map(v => `"${String(v).replace(/"/g, '""')}"`)
      .join(",");

    csv.push(rowData);
  });

  const blob = new Blob([csv.join("\n")], {type:"text/csv;charset=utf-8;"});
  const link = document.createElement("a");
  link.href = URL.createObjectURL(blob);
  link.download = "alumni_accounts_filtered.csv";
  link.click();
  URL.revokeObjectURL(link.href);
}

/* =========================================================
   CHANGED PART: notify functions only
   Removed old addHeaderNotification() call
   ========================================================= */
function notifyAlumni(fullname, email){
  if (!email || email.trim() === "") {
    alert("This alumni has no profile email yet.");
    return;
  }

  if (!confirm("Send update reminder email to " + email + "?")) {
    return;
  }

  const fd = new FormData();
  fd.append("username", fullname);
  fd.append("email", email);

  fetch("send_update_reminder.php", {
    method: "POST",
    body: fd
  })
  .then(res => res.text())
  .then(resp => {
    resp = resp.trim();

    if (resp === "success") {
      alert("Reminder email sent successfully.");
    } else {
      alert("Failed to send email: " + resp);
    }
  })
  .catch(err => {
    alert("Network error: " + err);
  });
}

function notifyVisibleAlumni(){
  const visibleRows = rows.filter(r => r.style.display !== "none");
  const emails = [];
  const usernames = [];

  visibleRows.forEach(r => {
    const email = (r.getAttribute("data-email") || "").trim();
    const fullname = (r.getAttribute("data-fullname") || "").trim();

    if (email !== "") {
      emails.push(email);
      usernames.push(fullname);
    }
  });

  if (emails.length === 0) {
    alert("No visible alumni with profile email found.");
    return;
  }

  if (!confirm("Send update reminder to " + emails.length + " visible alumni?")) {
    return;
  }

  const fd = new FormData();
  fd.append("bulk", "1");
  fd.append("emails", JSON.stringify(emails));
  fd.append("usernames", JSON.stringify(usernames));

  fetch("send_update_reminder.php", {
    method: "POST",
    body: fd
  })
  .then(res => res.text())
  .then(resp => {
    resp = resp.trim();

    if (resp === "success") {
      alert("Reminder emails sent successfully.");
    } else {
      alert("Failed to send emails: " + resp);
    }
  })
  .catch(err => {
    alert("Network error: " + err);
  });
}

applyFilters();
</script>

</body>
</html>
