<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'db_connect.php';
include 'header.php';
include 'activity_logger.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("location: ../login.php");
    exit();
}

$username = $_SESSION['admin_username'];

$adminCampus = $_SESSION['admin_campus'] ?? 'Malolos';
$canSeeAll   = (strtolower(trim($adminCampus)) === 'malolos');

/* =========================================================
   HELPERS
   ========================================================= */
function table_has_column($mysqli, $table, $column) {
    $table  = $mysqli->real_escape_string($table);
    $column = $mysqli->real_escape_string($column);
    $res = $mysqli->query("SHOW COLUMNS FROM `$table` LIKE '$column'");
    return ($res && $res->num_rows > 0);
}

function first_existing_column($mysqli, $table, $candidates) {
    foreach ($candidates as $col) {
        if (table_has_column($mysqli, $table, $col)) {
            return $col;
        }
    }
    return null;
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function clean_text($value) {
    return trim((string)$value);
}

/* =========================================================
   CONNECTED LOGIC FROM ALUMNI ACCOUNTS PAGE
   ========================================================= */
function normalize_employment_status_value($rawStatus, $company, $job, $role) {
    $rawStatus = strtolower(trim((string)$rawStatus));
    $company   = trim((string)$company);
    $job       = trim((string)$job);
    $role      = trim((string)$role);

    if (strpos($rawStatus, 'unemploy') !== false) {
        return 'Unemployed';
    }

    if (strpos($rawStatus, 'employ') !== false || $company !== '' || $job !== '' || $role !== '') {
        return 'Employed';
    }

    return 'Unemployed';
}

function normalize_employment_type_value($rawType, $rawStatus, $company, $job, $role, $status) {
    if ($status !== 'Employed') {
        return 'Unemployed';
    }

    $txt = strtolower(trim((string)$rawType . ' ' . (string)$rawStatus . ' ' . (string)$job . ' ' . (string)$role . ' ' . (string)$company));

    if (
        strpos($txt, 'self-employed') !== false ||
        strpos($txt, 'self employed') !== false ||
        strpos($txt, 'business owner') !== false ||
        strpos($txt, 'entrepreneur') !== false
    ) {
        return 'Self-Employed';
    }

    if (strpos($txt, 'permanent') !== false || strpos($txt, 'regular') !== false) {
        return 'Permanent';
    }

    if (
        strpos($txt, 'contractual') !== false ||
        strpos($txt, 'contract') !== false ||
        strpos($txt, 'project-based') !== false ||
        strpos($txt, 'project based') !== false
    ) {
        return 'Contractual';
    }

    if (strpos($txt, 'part-time') !== false || strpos($txt, 'part time') !== false) {
        return 'Part-Time';
    }

    if (strpos($txt, 'freelance') !== false || strpos($txt, 'freelancer') !== false) {
        return 'Freelance';
    }

    if (strpos($txt, 'temporary') !== false || strpos($txt, 'temp') !== false) {
        return 'Temporary';
    }

    return 'Not Specified';
}

function infer_alignment_from_course_job($course, $job, $role, $rawAlignment, $status) {
    if ($status !== 'Employed') {
        return 'Unemployed';
    }

    $rawAlignment = strtolower(trim((string)$rawAlignment));
    $courseRaw    = strtolower(trim((string)$course));

    $jobRaw  = trim((string)$job);
    $roleRaw = trim((string)$role);

    $jobText  = strtolower(trim($jobRaw));
    $roleText = strtolower(trim($roleRaw));
    $fullText = strtolower(trim($jobRaw . ' ' . $roleRaw));

    if ($rawAlignment !== '') {
        if (strpos($rawAlignment, 'part') !== false) {
            return 'Partially Aligned';
        }
        if (strpos($rawAlignment, 'not') !== false || strpos($rawAlignment, 'unrelated') !== false) {
            return 'Not Aligned';
        }
        if (strpos($rawAlignment, 'align') !== false || strpos($rawAlignment, 'related') !== false) {
            return 'Aligned';
        }
    }

    if ($fullText === '') {
        return 'Unemployed';
    }

    $ignoreGeneric = [
        'other',
        'others',
        'specify',
        'please specify',
        'other/specify',
        'other / specify',
        'n/a',
        'na'
    ];

    foreach ($ignoreGeneric as $bad) {
        if ($jobText === $bad)  $jobText = '';
        if ($roleText === $bad) $roleText = '';
    }

    $fullText = strtolower(trim($jobText . ' ' . $roleText));

    if ($fullText === '') {
        return 'Not Aligned';
    }

    $courseGroups = [
        'information_systems' => [
            'course_patterns' => [
                'bsis', 'information system', 'information systems'
            ],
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
            'course_patterns' => [
                'bsais', 'accountancy information system', 'accountancy information systems', 'ais'
            ],
            'aligned_keywords' => [
                'accounting', 'bookkeeper', 'bookkeeping', 'finance', 'auditor', 'audit',
                'payroll', 'billing', 'accounts', 'tax', 'treasury', 'erp',
                'financial analyst', 'accounting clerk', 'accounting staff',
                'accounting information systems analyst'
            ]
        ],
        'office_management' => [
            'course_patterns' => [
                'bsom', 'office management'
            ],
            'aligned_keywords' => [
                'office', 'administrative', 'admin', 'secretary', 'clerk', 'records',
                'document', 'customer service', 'front desk', 'receptionist', 'coordinator',
                'executive assistant', 'office manager', 'operations assistant', 'records officer'
            ]
        ],
        'tvet_education' => [
            'course_patterns' => [
                'btvted', 'technical-vocational teacher education', 'technical vocational teacher education',
                'technical-vocational', 'tvet'
            ],
            'aligned_keywords' => [
                'teacher', 'instructor', 'trainer', 'educator', 'faculty', 'lecturer',
                'tvet', 'assessor', 'school', 'teaching', 'skills trainer',
                'technical-vocational teacher', 'senior high school teacher', 'curriculum developer'
            ]
        ],
        'computer_technology' => [
            'course_patterns' => [
                'act', 'associate in computer technology', 'computer technology'
            ],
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
            if ($pattern !== '' && strpos($courseRaw, $pattern) !== false) {
                $matchedAlignedKeywords = array_merge($matchedAlignedKeywords, $group['aligned_keywords']);
                break;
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

/*
   AI-ASSISTED SCORING LOGIC
   High score = strongly related to course
   Medium score = somewhat related
   Low score = not related
*/
if ($alignmentScore >= 2) {
    return 'Aligned';
}

if ($totalScore >= 1) {
    return 'Partially Aligned';
}

return 'Not Aligned';
}

function infer_profile_status($status, $company, $job, $role, $course, $batch, $rawStatus, $rawType, $rawAlignment, $campus = '') {
    $company = trim((string)$company);
    $job     = trim((string)$job);
    $role    = trim((string)$role);
    $course  = trim((string)$course);
    $batch   = trim((string)$batch);
    $campus  = trim((string)$campus);
    $rawStatus = trim((string)$rawStatus);

    $missingFields = 0;

    if (strtolower($campus) === 'unknown campus' || $campus === '') $missingFields++;
    if ($batch === '') $missingFields++;
    if ($rawStatus === '') $missingFields++;

    if ($status === 'Unemployed') {
        return 'Incomplete';
    }

    if ($company === '') $missingFields++;
    if ($role === '') $missingFields++;
    if ($job === '') $missingFields++;

    if ($missingFields === 0) {
        return 'Complete';
    } elseif ($missingFields <= 2) {
        return 'Incomplete';
    }

    return 'Incomplete';
}

function build_count_series($rows, $key, $labelsOrder) {
    $counts = [];
    foreach ($labelsOrder as $label) {
        $counts[$label] = 0;
    }

    foreach ($rows as $row) {
        $value = $row[$key] ?? '';
        if (!isset($counts[$value])) {
            $counts[$value] = 0;
        }
        $counts[$value]++;
    }

    $labels = array_keys($counts);
    $values = array_values($counts);

    return [$labels, $values];
}

/* =========================================================
   TOTALS (filtered)
   ========================================================= */
if ($canSeeAll) {
    $totalAlumni = $mysqli->query("SELECT COUNT(*) c FROM alumni")->fetch_assoc()['c'];
    $totalCampus = $mysqli->query("SELECT COUNT(DISTINCT campus) c FROM alumni")->fetch_assoc()['c'];
    $totalCourse = $mysqli->query("SELECT COUNT(DISTINCT course) c FROM alumni")->fetch_assoc()['c'];
} else {
    $stmt = $mysqli->prepare("SELECT COUNT(*) c FROM alumni WHERE campus = ?");
    $stmt->bind_param("s", $adminCampus);
    $stmt->execute();
    $totalAlumni = $stmt->get_result()->fetch_assoc()['c'];
    $stmt->close();

    $totalCampus = ((int)$totalAlumni > 0) ? 1 : 0;

    $stmt = $mysqli->prepare("SELECT COUNT(DISTINCT course) c FROM alumni WHERE campus = ?");
    $stmt->bind_param("s", $adminCampus);
    $stmt->execute();
    $totalCourse = $stmt->get_result()->fetch_assoc()['c'];
    $stmt->close();
}

/* =========================================================
   CHART DATA: Year Graduated (filtered)
   ========================================================= */
$years = [];
$yearCounts = [];

if ($canSeeAll) {
    $yearQuery = $mysqli->query("
        SELECT YEAR(date_graduated) as year, COUNT(*) as total
        FROM alumni
        WHERE date_graduated IS NOT NULL
        GROUP BY year
        ORDER BY year ASC
    ");
    while ($r = $yearQuery->fetch_assoc()) {
        $years[] = $r['year'];
        $yearCounts[] = $r['total'];
    }
} else {
    $stmt = $mysqli->prepare("
        SELECT YEAR(date_graduated) as year, COUNT(*) as total
        FROM alumni
        WHERE date_graduated IS NOT NULL AND campus = ?
        GROUP BY year
        ORDER BY year ASC
    ");
    $stmt->bind_param("s", $adminCampus);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) {
        $years[] = $r['year'];
        $yearCounts[] = $r['total'];
    }
    $stmt->close();
}

$latestYear = !empty($years) ? max($years) : '-';

/* =========================================================
   CHART DATA: Campus Distribution
   ========================================================= */
$campuses = [];
$campusCounts = [];

if ($canSeeAll) {
    $campusQuery = $mysqli->query("SELECT campus, COUNT(*) as total FROM alumni GROUP BY campus");
    while ($r = $campusQuery->fetch_assoc()) {
        $campuses[] = $r['campus'];
        $campusCounts[] = $r['total'];
    }
} else {
    $stmt = $mysqli->prepare("SELECT campus, COUNT(*) as total FROM alumni WHERE campus = ? GROUP BY campus");
    $stmt->bind_param("s", $adminCampus);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) {
        $campuses[] = $r['campus'];
        $campusCounts[] = $r['total'];
    }
    $stmt->close();
}

/* =========================================================
   CHART DATA: Course Distribution (filtered)
   ========================================================= */
$courses = [];
$courseCounts = [];

if ($canSeeAll) {
    $courseQuery = $mysqli->query("SELECT course, COUNT(*) as total FROM alumni GROUP BY course");
    while ($r = $courseQuery->fetch_assoc()) {
        $courses[] = $r['course'];
        $courseCounts[] = $r['total'];
    }
} else {
    $stmt = $mysqli->prepare("SELECT course, COUNT(*) as total FROM alumni WHERE campus = ? GROUP BY course");
    $stmt->bind_param("s", $adminCampus);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) {
        $courses[] = $r['course'];
        $courseCounts[] = $r['total'];
    }
    $stmt->close();
}

/* =========================================================
   INSIGHTS (based on filtered data)
   ========================================================= */
$yearStart = $years[0] ?? '-';
$yearEnd = !empty($years) ? end($years) : '-';
$firstCount = $yearCounts[0] ?? 0;
$lastCount = !empty($yearCounts) ? end($yearCounts) : 0;

$growthPercent = ($firstCount > 0) ? round((($lastCount - $firstCount) / $firstCount) * 100) : 0;
$trendText = ($lastCount > $firstCount) ? "an increasing" : (($lastCount < $firstCount) ? "a decreasing" : "a stable");

$topCampusIndex = !empty($campusCounts) ? (array_keys($campusCounts, max($campusCounts))[0] ?? 0) : 0;
$topCampus = $campuses[$topCampusIndex] ?? '-';
$topCampusPercent = ((int)$totalAlumni > 0 && isset($campusCounts[$topCampusIndex])) ? round(($campusCounts[$topCampusIndex] / $totalAlumni) * 100) : 0;

$topCourseIndex = !empty($courseCounts) ? (array_keys($courseCounts, max($courseCounts))[0] ?? 0) : 0;
$topCourse = $courses[$topCourseIndex] ?? '-';
$topCoursePercent = ((int)$totalAlumni > 0 && isset($courseCounts[$topCourseIndex])) ? round(($courseCounts[$topCourseIndex] / $totalAlumni) * 100) : 0;

/* =========================================================
   TRACER DATASET
   ========================================================= */
$upStudentCol           = first_existing_column($mysqli, 'user_profiles', ['student_id']);
$upCampusCol            = first_existing_column($mysqli, 'user_profiles', ['campus']);
$upCourseCol            = first_existing_column($mysqli, 'user_profiles', ['course', 'program']);
$upYearCol              = first_existing_column($mysqli, 'user_profiles', ['year']);
$upDateGraduatedCol     = first_existing_column($mysqli, 'user_profiles', ['date_graduated']);
$upEmploymentStatusCol  = first_existing_column($mysqli, 'user_profiles', ['employment_status']);
$upEmploymentTypeCol    = first_existing_column($mysqli, 'user_profiles', ['employment_type']);
$upJobAlignmentCol      = first_existing_column($mysqli, 'user_profiles', ['job_alignment', 'course_alignment']);
$upCompanyCol           = first_existing_column($mysqli, 'user_profiles', ['company']);
$upJobCol               = first_existing_column($mysqli, 'user_profiles', ['job', 'job_title']);
$upOtherJobCol          = first_existing_column($mysqli, 'user_profiles', ['other_job_title']);
$upRoleCol              = first_existing_column($mysqli, 'user_profiles', ['position_role', 'position', 'role', 'level']);
$upFirstJobWaitCol      = first_existing_column($mysqli, 'user_profiles', ['time_before_first_job']);
$upReasonEmploymentCol  = first_existing_column($mysqli, 'user_profiles', ['reason_for_employment', 'employment_reason', 'reason_employment']);

$aStudentCol            = first_existing_column($mysqli, 'alumni', ['student_id']);
$aCampusCol             = first_existing_column($mysqli, 'alumni', ['campus']);
$aCourseCol             = first_existing_column($mysqli, 'alumni', ['course']);
$aDateGraduatedCol      = first_existing_column($mysqli, 'alumni', ['date_graduated']);

$canJoinAlumni = ($upStudentCol && $aStudentCol);

$courseSelect = "'' AS course_value";
if ($upCourseCol) {
    $courseSelect = "TRIM(COALESCE(up.`$upCourseCol`, '')) AS course_value";
} elseif ($canJoinAlumni && $aCourseCol) {
    $courseSelect = "TRIM(COALESCE(a.`$aCourseCol`, '')) AS course_value";
}

$batchSelect = "'' AS batch_value";
if ($upDateGraduatedCol) {
    $batchSelect = "CASE WHEN up.`$upDateGraduatedCol` IS NOT NULL THEN CAST(YEAR(up.`$upDateGraduatedCol`) AS CHAR) ELSE '' END AS batch_value";
} elseif ($upYearCol) {
    $batchSelect = "TRIM(COALESCE(up.`$upYearCol`, '')) AS batch_value";
} elseif ($canJoinAlumni && $aDateGraduatedCol) {
    $batchSelect = "CASE WHEN a.`$aDateGraduatedCol` IS NOT NULL THEN CAST(YEAR(a.`$aDateGraduatedCol`) AS CHAR) ELSE '' END AS batch_value";
}

$campusSelect = "'' AS campus_value";
if ($upCampusCol) {
    $campusSelect = "TRIM(COALESCE(up.`$upCampusCol`, '')) AS campus_value";
} elseif ($canJoinAlumni && $aCampusCol) {
    $campusSelect = "TRIM(COALESCE(a.`$aCampusCol`, '')) AS campus_value";
}

$statusSelect = $upEmploymentStatusCol
    ? "TRIM(COALESCE(up.`$upEmploymentStatusCol`, '')) AS status_raw"
    : "'' AS status_raw";

$typeSelect = $upEmploymentTypeCol
    ? "TRIM(COALESCE(up.`$upEmploymentTypeCol`, '')) AS type_raw"
    : "'' AS type_raw";

$alignmentSelect = $upJobAlignmentCol
    ? "TRIM(COALESCE(up.`$upJobAlignmentCol`, '')) AS alignment_raw"
    : "'' AS alignment_raw";

$companySelect = $upCompanyCol
    ? "TRIM(COALESCE(up.`$upCompanyCol`, '')) AS company_raw"
    : "'' AS company_raw";

$jobSelect = $upJobCol
    ? "TRIM(COALESCE(up.`$upJobCol`, '')) AS job_raw"
    : "'' AS job_raw";
    
$otherJobSelect = $upOtherJobCol
    ? "TRIM(COALESCE(up.`$upOtherJobCol`, '')) AS other_job_raw"
    : "'' AS other_job_raw";

$roleSelect = $upRoleCol
    ? "TRIM(COALESCE(up.`$upRoleCol`, '')) AS role_raw"
    : "'' AS role_raw";

$firstJobWaitSelect = $upFirstJobWaitCol
    ? "TRIM(COALESCE(up.`$upFirstJobWaitCol`, '')) AS first_job_wait_raw"
    : "'' AS first_job_wait_raw";

$reasonEmploymentSelect = $upReasonEmploymentCol
    ? "TRIM(COALESCE(up.`$upReasonEmploymentCol`, '')) AS reason_employment_raw"
    : "'' AS reason_employment_raw";

$fromClause = " FROM user_profiles up ";
if ($canJoinAlumni) {
    $fromClause .= " LEFT JOIN alumni a ON up.`$upStudentCol` = a.`$aStudentCol` ";
}

$whereClauses = [];
$params = [];
$types = '';

if (!$canSeeAll) {
    if ($upCampusCol) {
        $whereClauses[] = "TRIM(COALESCE(up.`$upCampusCol`, '')) = ?";
        $params[] = $adminCampus;
        $types .= 's';
    } elseif ($canJoinAlumni && $aCampusCol) {
        $whereClauses[] = "TRIM(COALESCE(a.`$aCampusCol`, '')) = ?";
        $params[] = $adminCampus;
        $types .= 's';
    }
}

$sqlTracer = "
    SELECT
        $courseSelect,
        $batchSelect,
        $campusSelect,
        $statusSelect,
        $typeSelect,
        $alignmentSelect,
        $companySelect,
        $jobSelect,
        $otherJobSelect,
        $roleSelect,
        $firstJobWaitSelect,
        $reasonEmploymentSelect
    $fromClause
";

if (!empty($whereClauses)) {
    $sqlTracer .= " WHERE " . implode(" AND ", $whereClauses);
}

$tracerRows = [];

$stmtTracer = $mysqli->prepare($sqlTracer);
if ($stmtTracer) {
    if (!empty($params)) {
        $stmtTracer->bind_param($types, ...$params);
    }
    $stmtTracer->execute();
    $resTracer = $stmtTracer->get_result();

    while ($row = $resTracer->fetch_assoc()) {
        $course        = clean_text($row['course_value'] ?? '');
        $batch         = clean_text($row['batch_value'] ?? '');
        $campus        = clean_text($row['campus_value'] ?? '');
        $statusRaw     = clean_text($row['status_raw'] ?? '');
        $typeRaw       = clean_text($row['type_raw'] ?? '');
        $alignmentRaw  = clean_text($row['alignment_raw'] ?? '');
        $companyRaw    = clean_text($row['company_raw'] ?? '');
        $jobRaw        = clean_text($row['job_raw'] ?? '');
        $otherJobRaw   = clean_text($row['other_job_raw'] ?? '');
        $roleRaw       = clean_text($row['role_raw'] ?? '');
        $firstJobWaitRaw      = clean_text($row['first_job_wait_raw'] ?? '');
        $reasonEmploymentRaw  = clean_text($row['reason_employment_raw'] ?? '');
            if (strtolower($jobRaw) === 'others' && $otherJobRaw !== '') {
            $jobRaw = $otherJobRaw;
        }

        $normalizedStatus    = normalize_employment_status_value($statusRaw, $companyRaw, $jobRaw, $roleRaw);
        $normalizedType      = normalize_employment_type_value($typeRaw, $statusRaw, $companyRaw, $jobRaw, $roleRaw, $normalizedStatus);
       $isOtherJob = (strtolower($jobRaw) === 'others' && $otherJobRaw !== '');

if ($isOtherJob) {
    $jobRaw = $otherJobRaw;
}

$normalizedStatus = normalize_employment_status_value($statusRaw, $companyRaw, $jobRaw, $roleRaw);
$normalizedType = normalize_employment_type_value($typeRaw, $statusRaw, $companyRaw, $jobRaw, $roleRaw, $normalizedStatus);

if ($normalizedStatus === 'Employed') {
    $normalizedAlignment = infer_alignment_from_course_job($course, $jobRaw, $roleRaw, $alignmentRaw, $normalizedStatus);
} else {
    $normalizedAlignment = 'Unemployed';
}
        $normalizedProfile   = infer_profile_status($normalizedStatus, $companyRaw, $jobRaw, $roleRaw, $course, $batch, $statusRaw, $typeRaw, $alignmentRaw, $campus);

        $tracerRows[] = [
            'course'            => $course,
            'batch'             => $batch,
            'campus'            => $campus,
            'status'            => $normalizedStatus,
            'type'              => $normalizedType,
            'alignment'         => $normalizedAlignment,
            'profile'           => $normalizedProfile,
            'company'           => $companyRaw,
            'job'               => $jobRaw,
            'role'              => $roleRaw,
            'first_job_wait'    => ($firstJobWaitRaw !== '' ? $firstJobWaitRaw : 'Not Provided'),
            'reason_employment' => ($reasonEmploymentRaw !== '' ? $reasonEmploymentRaw : 'Not Provided')
        ];
    }
    $stmtTracer->close();
}

/* =========================================================
   FILTER OPTIONS
   ========================================================= */
$employmentFilterCourses = [];
$employmentFilterBatches = [];

foreach ($tracerRows as $row) {
    if ($row['course'] !== '') {
        $employmentFilterCourses[$row['course']] = $row['course'];
    }
    if ($row['batch'] !== '') {
        $employmentFilterBatches[$row['batch']] = $row['batch'];
    }
}

ksort($employmentFilterCourses, SORT_NATURAL | SORT_FLAG_CASE);
uksort($employmentFilterBatches, function($a, $b) {
    return ((int)$b <=> (int)$a);
});

$employmentFilterCourses = array_values($employmentFilterCourses);
$employmentFilterBatches = array_values($employmentFilterBatches);

/* =========================================================
   CHART SERIES
   ========================================================= */
list($empLabels, $empCounts) = build_count_series(
    $tracerRows,
    'status',
    ['Employed', 'Unemployed']
);

list($empTypeLabels, $empTypeCounts) = build_count_series(
    $tracerRows,
    'type',
    ['Permanent', 'Contractual', 'Part-Time', 'Freelance', 'Self-Employed', 'Temporary', 'Not Specified', 'Unemployed']
);

list($jobAlignmentLabels, $jobAlignmentCounts) = build_count_series(
    $tracerRows,
    'alignment',
    ['Aligned', 'Partially Aligned', 'Not Aligned', 'Unemployed']
);

list($profileLabels, $profileCounts) = build_count_series(
    $tracerRows,
    'profile',
    ['Complete', 'Incomplete']
);

$firstJobWaitMap = [];
$reasonEmploymentMap = [];

foreach ($tracerRows as $row) {
    $wait = trim((string)($row['first_job_wait'] ?? ''));
    $reason = trim((string)($row['reason_employment'] ?? ''));

    if ($wait === '') $wait = 'Not Provided';
    if ($reason === '') $reason = 'Not Provided';

    if (!isset($firstJobWaitMap[$wait])) $firstJobWaitMap[$wait] = 0;
    if (!isset($reasonEmploymentMap[$reason])) $reasonEmploymentMap[$reason] = 0;

    $firstJobWaitMap[$wait]++;
    $reasonEmploymentMap[$reason]++;
}

$firstJobWaitLabels = array_keys($firstJobWaitMap);
$firstJobWaitCounts = array_values($firstJobWaitMap);

$reasonEmploymentLabels = array_keys($reasonEmploymentMap);
$reasonEmploymentCounts = array_values($reasonEmploymentMap);

/* =========================================================
   ACTIVITY LOGS
   ========================================================= */
$mysqli->query("
    CREATE TABLE IF NOT EXISTS admin_activity_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        admin_username VARCHAR(100) NOT NULL,
        activity_text VARCHAR(255) NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX (admin_username),
        INDEX (created_at)
    )
");

if (empty($_SESSION['login_logged'])) {
    log_admin_activity($mysqli, $username, "Admin '$username' logged in.");
    $_SESSION['login_logged'] = 1;
}

if ($canSeeAll) {
    $stmt = $mysqli->prepare("
        SELECT activity_text, admin_username, created_at
        FROM admin_activity_logs
        ORDER BY created_at DESC
        LIMIT 10
    ");
    $stmt->execute();
} else {
    $stmt = $mysqli->prepare("
        SELECT activity_text, admin_username, created_at
        FROM admin_activity_logs
        WHERE admin_username = ?
        ORDER BY created_at DESC
        LIMIT 10
    ");
    $stmt->bind_param("s", $username);
    $stmt->execute();
}

$result = $stmt->get_result();
$activityLogs = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Administrator Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
:root{
  --bg:#f4f7f4;
  --card:#ffffff;
  --ink:#1f2a37;
  --muted:#6b7280;
  --brand:#175515;
  --brand2:#2e7d32;
  --border:#e5e7eb;
  --shadow:0 10px 25px rgba(0,0,0,0.06);
}
*{box-sizing:border-box}
body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial;background:var(--bg);color:var(--ink);}
.content{margin-left:260px;padding:28px;width:calc(100% - 260px);max-width:none;}
h1{margin:0 0 6px;font-size:28px;letter-spacing:.2px}
.subtitle{color:var(--muted);margin:0 0 22px}
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:18px;}
.stat-card{background:var(--brand);color:#fff;padding:18px;border-radius:14px;box-shadow:var(--shadow);}
.stat-card .stat-title{opacity:.9;font-size:13px;margin:0}
.stat-card .stat-value{font-size:34px;line-height:1.1;margin:8px 0 0;font-weight:750;letter-spacing:.3px}
.stat-card .stat-sub{opacity:.85;font-size:12px;margin:6px 0 0}

.summary-box{
  position:relative;
  background:var(--card);
  border:1px solid var(--border);
  border-radius:20px;
  box-shadow:0 18px 38px rgba(0,0,0,0.08);
  overflow:hidden;
  margin-bottom:18px;
}
.summary-top{
  position:relative;
  padding:20px 22px 18px;
  background:linear-gradient(135deg,var(--brand),var(--brand2));
  color:#fff;
}
.summary-badge{
  position:relative;
  z-index:1;
  display:inline-flex;
  align-items:center;
  gap:8px;
  padding:8px 12px;
  border-radius:999px;
  background:rgba(255,255,255,.14);
  border:1px solid rgba(255,255,255,.20);
  font-size:12px;
  font-weight:800;
  letter-spacing:.04em;
  margin-bottom:12px;
}
.summary-title{
  position:relative;
  z-index:1;
  margin:0;
  font-size:22px;
  font-weight:850;
  line-height:1.2;
}
.summary-subtitle{
  position:relative;
  z-index:1;
  margin:8px 0 0;
  color:rgba(255,255,255,.92);
  font-size:14px;
  line-height:1.55;
}

.summary-body{padding:18px 20px 20px;display:grid;gap:14px;}
.summary-grid{display:grid;grid-template-columns:repeat(3, minmax(0,1fr));gap:14px;}
.summary-item{
  background:linear-gradient(180deg,#ffffff,#fbfdfb);
  border:1px solid var(--border);
  border-radius:16px;
  padding:14px 14px 13px;
  box-shadow:0 8px 18px rgba(0,0,0,0.04);
}
.summary-item-head{display:flex;align-items:center;gap:10px;margin-bottom:10px;}
.summary-icon{
  width:40px;height:40px;border-radius:12px;display:flex;align-items:center;justify-content:center;
  background:rgba(23,85,21,.10);color:var(--brand);font-size:16px;flex:0 0 auto;
}
.summary-label{margin:0;font-size:12px;font-weight:800;color:#374151;letter-spacing:.03em;text-transform:uppercase;}
.summary-item p{margin:0;color:#374151;line-height:1.6;font-size:14px;}
.summary-item strong{color:#111827;}

.main-grid{display:grid;grid-template-columns: 2.2fr 1fr;gap:18px;align-items:start;}
.chart-grid{display:grid;gap:18px;}
.chart-card{background:var(--card);padding:16px;border-radius:14px;box-shadow:var(--shadow);border:1px solid var(--border);min-width:0;}
.chart-header{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:10px;flex-wrap:wrap;}
.chart-title-wrap{min-width:220px;flex:1}
.chart-title{margin:0;font-size:15px;font-weight:750;color:#111827}
.chart-subtitle{margin:4px 0 0;font-size:12px;color:var(--muted)}
.chart-actions{display:flex;gap:8px;flex-wrap:wrap;justify-content:flex-end}
.btn{border:1px solid var(--border);background:#fff;color:#111827;padding:7px 10px;border-radius:10px;font-size:12px;cursor:pointer;white-space:nowrap;}
.btn.primary{background:var(--brand);color:#fff;border-color:var(--brand)}
.btn:hover{filter:brightness(.98)}
.chart-wrap{height:340px;}
.chart-wrap canvas{width:100%!important;height:100%!important}

.activity-box{background:var(--card);padding:16px;border-radius:14px;box-shadow:var(--shadow);border:1px solid var(--border);min-width:0;height:fit-content;}
.activity-box h3{margin:0 0 12px;font-size:16px}
.activity-table{width:100%;border-collapse:collapse;font-size:13px;margin-bottom:14px}
.activity-table th{background:var(--brand);color:#fff;padding:10px;text-align:left;font-weight:650}
.activity-table td{padding:10px;border-bottom:1px solid var(--border);color:#374151}
.activity-table tr:last-child td{border-bottom:none}

/* NEW TRACER STYLE */
.tracer-analytics-card{
  background:var(--card);
  padding:16px;
  border-radius:14px;
  box-shadow:var(--shadow);
  border:1px solid var(--border);
  margin-top:14px;
}
.tracer-top{
  display:flex;
  justify-content:space-between;
  align-items:flex-start;
  gap:12px;
  flex-wrap:wrap;
  margin-bottom:12px;
}
.tracer-tab-row{
  display:flex;
  gap:10px;
  flex-wrap:wrap;
  margin-bottom:12px;
}
.tracer-tab-btn{
  border:none;
  background:#eef2ee;
  color:#4b5563;
  padding:10px 14px;
  border-radius:10px;
  font-size:13px;
  font-weight:700;
  cursor:pointer;
  transition:.18s ease;
}
.tracer-tab-btn.active{
  background:#e8f3e8;
  color:var(--brand);
  box-shadow:inset 0 0 0 1px rgba(23,85,21,.12);
}
.tracer-tab-btn:hover{
  filter:brightness(.98);
}
.tracer-chart-area{
  height:260px;
  margin-bottom:14px;
}
.tracer-mini-stats{
  display:grid;
  grid-template-columns:repeat(2,minmax(0,1fr));
  gap:10px;
}
.tracer-mini-box{
  background:#fbfdfb;
  border:1px solid var(--border);
  border-radius:12px;
  padding:12px;
}
.tracer-mini-label{
  margin:0;
  font-size:11px;
  color:var(--muted);
  font-weight:700;
  text-transform:uppercase;
  letter-spacing:.04em;
}
.tracer-mini-value{
  margin:6px 0 0;
  font-size:24px;
  font-weight:850;
  color:#111827;
}
.tracer-mini-note{
  margin:5px 0 0;
  font-size:12px;
  color:#4b5563;
  line-height:1.45;
}

.chart-modal{
  display:none; position:fixed; inset:0;
  background:rgba(15,23,42,.65);
  justify-content:center; align-items:center;
  z-index:9999; padding:18px;
  backdrop-filter: blur(3px);
}
.chart-modal-content{
  width:min(1280px, 96vw);
  height:min(780px, 92vh);
  background:var(--card);
  border-radius:18px;
  border:1px solid var(--border);
  box-shadow:0 30px 90px rgba(0,0,0,.35);
  display:flex; flex-direction:column;
  overflow:hidden;
}
.modal-top{
  display:flex; justify-content:space-between; align-items:center; gap:12px;
  padding:14px 16px;
  border-bottom:1px solid var(--border);
  background:linear-gradient(180deg,#ffffff, #fbfbfb);
}
.modal-title-wrap{display:flex;flex-direction:column;gap:3px;min-width:260px}
.modal-title{margin:0;font-size:15px;font-weight:800;color:#0f172a}
.modal-subtitle{margin:0;font-size:12px;color:var(--muted)}
.modal-actions{display:flex;gap:8px;flex-wrap:wrap;justify-content:flex-end}
.close-modal{background:var(--brand);color:#fff;border:none;padding:8px 12px;border-radius:10px;cursor:pointer;}

.modal-body{
  flex:1;
  min-height:0;
  display:grid;
  grid-template-columns: 2fr 1fr;
}
.modal-canvas-wrap{
  padding:16px;
  border-right:1px solid var(--border);
  height:100%;
  min-height:560px;
  position:relative;
}
#modalCanvas{
  width:100% !important;
  height:100% !important;
  display:block;
  background:#fff;
  border-radius:14px;
  border:1px solid var(--border);
}
.modal-side{
  padding:16px;
  display:flex;
  flex-direction:column;
  gap:14px;
  min-height:0;
  overflow:auto;
}
.side-card{
  border:1px solid var(--border);
  border-radius:14px;
  padding:12px;
  background:#fff;
}
.side-card h4{margin:0 0 8px;font-size:13px;font-weight:800;color:#111827}
.kpi-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.kpi{
  border:1px solid var(--border);
  border-radius:12px;
  padding:10px;
  background:#fcfcfc;
}
.kpi .k{font-size:11px;color:var(--muted);margin:0}
.kpi .v{font-size:18px;font-weight:850;margin:6px 0 0;color:#0f172a}
.small-note,.report-note{font-size:12px;color:#374151;line-height:1.6;margin:0}
.toplist{margin:0;padding-left:18px;color:#374151;font-size:13px}
.toplist li{margin:6px 0}
.badge{
  display:inline-flex;align-items:center;gap:6px;
  font-size:11px;font-weight:700;
  padding:6px 10px;border-radius:999px;
  border:1px solid var(--border);
  background:#fff;
  color:#111827;
}

.filter-card{display:none}
.filter-grid{display:grid;grid-template-columns:1fr;gap:10px}
.filter-group label{
  display:block;
  margin-bottom:6px;
  font-size:12px;
  font-weight:700;
  color:#374151;
}
.filter-select{
  width:100%;
  padding:10px 12px;
  border:1px solid var(--border);
  border-radius:10px;
  background:#fff;
  font-size:13px;
  color:#111827;
  outline:none;
}
.filter-select:focus{
  border-color:var(--brand);
  box-shadow:0 0 0 3px rgba(23,85,21,.08);
}
.filter-note{
  font-size:12px;
  color:var(--muted);
  margin:0;
}

.top-breakdown-card{
  flex: 1 1 auto;
  min-height: 260px;
  max-height: 420px;
  overflow-y: auto;
}

.top-breakdown-card .toplist{
  margin: 0;
  padding-left: 20px;
}

.top-breakdown-card .toplist li{
  margin: 8px 0;
  line-height: 1.5;
}

@media (max-width: 1250px){.main-grid{grid-template-columns:1fr}}
@media (max-width: 1100px){.content{margin-left:0;width:100%}}
@media (max-width: 900px){
  .modal-body{grid-template-columns:1fr}
  .modal-canvas-wrap{border-right:none;border-bottom:1px solid var(--border)}
  .summary-grid{grid-template-columns:1fr}
}
@media (max-width: 768px){
  .chart-wrap{height:280px}
  .summary-top{padding:18px 16px 16px}
  .summary-body{padding:16px}
  .summary-title{font-size:19px}
  .summary-subtitle{font-size:13px}
  .tracer-mini-stats{grid-template-columns:1fr}
}
</style>
</head>

<body>
<div class="page-wrapper">
<?php include 'sidebar.php'; ?>
<div class="content">

<h1>Administrator Dashboard</h1>
<p class="subtitle">
  Welcome back, <strong><?= h($username); ?></strong>.
  &nbsp;|&nbsp; Campus: <strong><?= h($canSeeAll ? 'All Campuses' : $adminCampus); ?></strong>
</p>

<div class="stats-grid">
  <div class="stat-card">
    <p class="stat-title">Total Alumni</p>
    <div class="stat-value"><?= (int)$totalAlumni ?></div>
    <p class="stat-sub"><?= $canSeeAll ? 'All records in database' : 'Filtered to your campus' ?></p>
  </div>
  <div class="stat-card">
    <p class="stat-title">Campuses</p>
    <div class="stat-value"><?= (int)$totalCampus ?></div>
    <p class="stat-sub"><?= $canSeeAll ? 'Distinct campus count' : 'Your campus only' ?></p>
  </div>
  <div class="stat-card">
    <p class="stat-title">Courses</p>
    <div class="stat-value"><?= (int)$totalCourse ?></div>
    <p class="stat-sub"><?= $canSeeAll ? 'Distinct course count' : 'Courses in your campus' ?></p>
  </div>
</div>

<div class="summary-box">
  <div class="summary-top">
    <div class="summary-badge">Dashboard Insights</div>
    <h3 class="summary-title">Insight Summary</h3>
    <p class="summary-subtitle">
      A quick professional overview of alumni trend, campus contribution, course concentration, and tracer-study indicators based on the current filtered records.
    </p>
  </div>

  <div class="summary-body">
    <div class="summary-grid">
      <div class="summary-item">
        <div class="summary-item-head">
          <div class="summary-icon">↗</div>
          <p class="summary-label">Graduation Record Summary</p>
        </div>
        <p>
          From <strong><?= h($yearStart) ?></strong> to <strong><?= h($yearEnd) ?></strong>,
          the alumni records indicate <strong><?= h($trendText) ?></strong> pattern in graduation data,
          with an overall change of <strong><?= (int)$growthPercent ?>%</strong>.
        </p>
      </div>

      <div class="summary-item">
        <div class="summary-item-head">
          <div class="summary-icon">🏫</div>
          <p class="summary-label">Top Campus</p>
        </div>
        <p>
          <strong><?= h($topCampus) ?></strong> campus contributes the highest share,
          accounting for <strong><?= (int)$topCampusPercent ?>%</strong> of the total alumni records.
        </p>
      </div>

      <div class="summary-item">
        <div class="summary-item-head">
          <div class="summary-icon">🎓</div>
          <p class="summary-label">Top Course</p>
        </div>
        <p>
          <strong><?= h($topCourse) ?></strong> is the most represented course,
          representing <strong><?= (int)$topCoursePercent ?>%</strong> of the alumni population.
        </p>
      </div>
    </div>
  </div>
</div>

<div class="main-grid">
  <div class="chart-grid">
    <div class="chart-card">
      <div class="chart-header">
        <div class="chart-title-wrap">
          <p class="chart-title">Alumni by Year Graduated</p>
          <p class="chart-subtitle">Bar graph of alumni by graduation year.</p>
        </div>
        <div class="chart-actions">
          <button class="btn primary" onclick="openModal('year')">View</button>
          <button class="btn" onclick="downloadPNG('year')">Download PNG</button>
          <button class="btn" onclick="downloadCSV('year')">Download CSV</button>
        </div>
      </div>
      <div class="chart-wrap"><canvas id="yearChart"></canvas></div>
    </div>

    <div class="chart-card">
      <div class="chart-header">
        <div class="chart-title-wrap">
          <p class="chart-title">Alumni Distribution by Campus</p>
          <p class="chart-subtitle"><?= $canSeeAll ? 'Bar graph of alumni across campuses.' : 'Your campus only.' ?></p>
        </div>
        <div class="chart-actions">
          <button class="btn primary" onclick="openModal('campus')">View</button>
          <button class="btn" onclick="downloadPNG('campus')">Download PNG</button>
          <button class="btn" onclick="downloadCSV('campus')">Download CSV</button>
        </div>
      </div>
      <div class="chart-wrap"><canvas id="campusChart"></canvas></div>
    </div>

    <div class="chart-card">
      <div class="chart-header">
        <div class="chart-title-wrap">
          <p class="chart-title">Alumni Distribution by Course</p>
          <p class="chart-subtitle">Bar graph of alumni across academic programs.</p>
        </div>
        <div class="chart-actions">
          <button class="btn primary" onclick="openModal('course')">View</button>
          <button class="btn" onclick="downloadPNG('course')">Download PNG</button>
          <button class="btn" onclick="downloadCSV('course')">Download CSV</button>
        </div>
      </div>
      <div class="chart-wrap"><canvas id="courseChart"></canvas></div>
    </div>
  </div>

  <div class="activity-box">
    <h3>Recent Activity</h3>

    <table class="activity-table">
      <thead><tr><th>Activity</th><th>By</th><th>Time</th></tr></thead>
      <tbody>
      <?php if (empty($activityLogs)): ?>
        <tr><td colspan="3">No activity yet.</td></tr>
      <?php else: ?>
        <?php foreach ($activityLogs as $log): ?>
          <tr>
            <td><?= h($log['activity_text']); ?></td>
            <td><?= h($log['admin_username']); ?></td>
            <td><?= h($log['created_at']); ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>

    <div class="tracer-analytics-card">
      <div class="tracer-top">
        <div class="chart-title-wrap">
          <p class="chart-title">Tracer Study Analytics</p>
          <p class="chart-subtitle" id="tracerCardSubtitle">Tracer-study summary of graduate employment.</p>
        </div>
        <div class="chart-actions">
          <button class="btn primary" onclick="openModal(currentTracerKey)">View</button>
          <button class="btn" onclick="downloadPNG(currentTracerKey)">Download PNG</button>
          <button class="btn" onclick="downloadCSV(currentTracerKey)">Download CSV</button>
        </div>
      </div>

      <div class="tracer-tab-row">
        <button type="button" class="tracer-tab-btn active" data-tracer="employment">Employment Status</button>
        <button type="button" class="tracer-tab-btn" data-tracer="employmentType">Employment Type</button>
        <button type="button" class="tracer-tab-btn" data-tracer="jobAlignment">Job Alignment</button>
        <button type="button" class="tracer-tab-btn" data-tracer="firstJobWait">First Time Job Waiting</button>
        <button type="button" class="tracer-tab-btn" data-tracer="reasonEmployment">Reason for Employment</button>
        <button type="button" class="tracer-tab-btn" data-tracer="profileStatus">Profile Completion</button>
      </div>

      <div class="tracer-chart-area">
        <canvas id="tracerMainChart"></canvas>
      </div>

      <div class="tracer-mini-stats">
        <div class="tracer-mini-box">
          <p class="tracer-mini-label">Top Category</p>
          <p class="tracer-mini-value" id="tracerTopCategory">-</p>
          <p class="tracer-mini-note" id="tracerTopNote">Waiting for chart data.</p>
        </div>
        <div class="tracer-mini-box">
          <p class="tracer-mini-label">Displayed Total</p>
          <p class="tracer-mini-value" id="tracerDisplayedTotal">0</p>
          <p class="tracer-mini-note" id="tracerBottomNote">Tracer records currently shown in this panel.</p>
        </div>
      </div>
    </div>

  </div>
</div>

</div>
</div>

<div class="chart-modal" id="chartModal" onclick="modalBackdropClose(event)">
  <div class="chart-modal-content" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-top">
      <div class="modal-title-wrap">
        <p class="modal-title" id="modalTitle">Chart</p>
        <p class="modal-subtitle" id="modalSubtitle">Summary</p>
      </div>

      <div class="modal-actions">
        <span class="badge" id="modalBadge">Report</span>
        <button class="btn" onclick="downloadPNG('modal')">Download PNG</button>
        <button class="btn" onclick="downloadCSV(currentModalKey)">Download CSV</button>
        <button class="close-modal" onclick="closeModal()">Close</button>
      </div>
    </div>

    <div class="modal-body">
      <div class="modal-canvas-wrap">
        <canvas id="modalCanvas"></canvas>
      </div>

      <div class="modal-side">

        <div class="side-card filter-card" id="employmentFilterCard">
          <h4>Filter Tracer Charts</h4>
          <div class="filter-grid">
            <div class="filter-group">
              <label for="employmentCourseFilter">By: Course</label>
              <select id="employmentCourseFilter" class="filter-select">
                <option value="">All Courses</option>
                <?php foreach ($employmentFilterCourses as $course): ?>
                  <option value="<?= h($course) ?>"><?= h($course) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="filter-group">
              <label for="employmentBatchFilter">Batch Graduated</label>
              <select id="employmentBatchFilter" class="filter-select">
                <option value="">All Batches</option>
                <?php foreach ($employmentFilterBatches as $batch): ?>
                  <option value="<?= h($batch) ?>"><?= h($batch) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <p class="filter-note">This filter appears for tracer-study charts.</p>
        </div>

        <div class="side-card">
          <h4>Key Metrics</h4>
          <div class="kpi-grid">
            <div class="kpi">
              <p class="k">Total Displayed</p>
              <p class="v" id="kpiTotal">0</p>
            </div>
            <div class="kpi">
              <p class="k">Top Category</p>
              <p class="v" id="kpiTop">-</p>
            </div>
            <div class="kpi">
              <p class="k">Top Share</p>
              <p class="v" id="kpiShare">0%</p>
            </div>
            <div class="kpi">
              <p class="k">Categories</p>
              <p class="v" id="kpiCats">0</p>
            </div>
          </div>
        </div>

        <div class="side-card">
          <h4>Quick Insights</h4>
          <p class="small-note" id="modalInsightText">Open a chart to see insights here.</p>
        </div>

        <div class="side-card">
          <h4>Report</h4>
          <p class="report-note" id="modalReportText">Open a chart to view the report.</p>
        </div>

        <div class="side-card top-breakdown-card">
          <h4>Top Breakdown</h4>
          <ol class="toplist" id="modalTopList"></ol>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
const years = <?= json_encode($years); ?>;
const yearCounts = <?= json_encode($yearCounts); ?>;

const campuses = <?= json_encode($campuses); ?>;
const campusCounts = <?= json_encode($campusCounts); ?>;

const courses = <?= json_encode($courses); ?>;
const courseCounts = <?= json_encode($courseCounts); ?>;

const empLabels = <?= json_encode($empLabels); ?>;
const empCounts = <?= json_encode($empCounts); ?>;

const empTypeLabels = <?= json_encode($empTypeLabels); ?>;
const empTypeCounts = <?= json_encode($empTypeCounts); ?>;

const jobAlignmentLabels = <?= json_encode($jobAlignmentLabels); ?>;
const jobAlignmentCounts = <?= json_encode($jobAlignmentCounts); ?>;

const profileLabels = <?= json_encode($profileLabels); ?>;
const profileCounts = <?= json_encode($profileCounts); ?>;

const firstJobWaitLabels = <?= json_encode($firstJobWaitLabels); ?>;
const firstJobWaitCounts = <?= json_encode($firstJobWaitCounts); ?>;

const reasonEmploymentLabels = <?= json_encode($reasonEmploymentLabels); ?>;
const reasonEmploymentCounts = <?= json_encode($reasonEmploymentCounts); ?>;

const tracerRows = <?= json_encode($tracerRows); ?>;

function fmtNumber(n){
  try { return new Intl.NumberFormat().format(n); }
  catch(e){ return n; }
}

function pct(n, total){
  if(!total) return 0;
  return Math.round((n / total) * 100);
}

function makeCSV(labels, values, labelHeader="Category", valueHeader="Count"){
  let rows = [[labelHeader, valueHeader]];
  for(let i = 0; i < labels.length; i++){
    rows.push([String(labels[i]).replaceAll('"','""'), values[i]]);
  }
  return rows.map(r => `"${r[0]}","${r[1]}"`).join("\n");
}

function downloadTextFile(filename, content, mime="text/csv"){
  const blob = new Blob([content], {type: mime});
  const a = document.createElement("a");
  a.href = URL.createObjectURL(blob);
  a.download = filename;
  a.click();
  URL.revokeObjectURL(a.href);
}

const barColors = [
  '#2563eb', '#dc2626', '#16a34a', '#f59e0b', '#7c3aed',
  '#0ea5e9', '#ea580c', '#059669', '#e11d48', '#64748b'
];

function generateColors(total){
  return Array.from({length: total}, (_, i) => barColors[i % barColors.length]);
}

function isCircularChart(type){
  return type === 'pie' || type === 'doughnut';
}

const baseOptions = {
  responsive: true,
  maintainAspectRatio: false,
  interaction: { mode: 'index', intersect: false },
  scales: {
    y: {
      beginAtZero: true,
      ticks: { precision: 0 },
      title: { display: true, text: 'Number of Alumni' }
    },
    x: {
      ticks: { maxRotation: 20, autoSkip: true },
      title: { display: true, text: 'Category' }
    }
  },
  plugins: {
    legend: { display: true, position: 'top' },
    tooltip: {
      callbacks: {
        label: function(context){
          const value = context.parsed.y ?? context.parsed;
          const total = context.chart.data.datasets[0].data.reduce((a,b)=>a + Number(b || 0), 0);
          return `${context.dataset.label}: ${fmtNumber(value)} (${pct(value,total)}%)`;
        }
      }
    }
  }
};

const yearChart = new Chart(document.getElementById('yearChart'), {
  type: 'bar',
  data: {
    labels: years,
    datasets: [{
      label: 'Alumni per Year',
      data: yearCounts,
      borderWidth: 1,
      backgroundColor: generateColors(yearCounts.length)
    }]
  },
  options: (() => {
    const o = JSON.parse(JSON.stringify(baseOptions));
    o.scales.x.title.text = 'Graduation Year';
    return o;
  })()
});

const campusChart = new Chart(document.getElementById('campusChart'), {
  type: 'bar',
  data: {
    labels: campuses,
    datasets: [{
      label: 'Alumni per Campus',
      data: campusCounts,
      borderWidth: 1,
      backgroundColor: generateColors(campusCounts.length)
    }]
  },
  options: (() => {
    const o = JSON.parse(JSON.stringify(baseOptions));
    o.scales.x.title.text = 'Campus';
    return o;
  })()
});

const courseChart = new Chart(document.getElementById('courseChart'), {
  type: 'bar',
  data: {
    labels: courses,
    datasets: [{
      label: 'Alumni by Program',
      data: courseCounts,
      borderWidth: 1,
      backgroundColor: generateColors(courseCounts.length)
    }]
  },
  options: (() => {
    const o = JSON.parse(JSON.stringify(baseOptions));
    o.scales.x.title.text = 'Course';
    return o;
  })()
});

const employmentChart = new Chart(document.getElementById('employmentChartDummy') || document.createElement('canvas').getContext('2d'), {
  type: 'pie',
  data: {
    labels: empLabels,
    datasets: [{
      label: 'Employment Status',
      data: empCounts,
      borderWidth: 1,
      backgroundColor: generateColors(empCounts.length)
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { display: true, position: 'top' },
      tooltip: {
        callbacks: {
          label: function(context){
            const total = context.dataset.data.reduce((a,b)=>a + Number(b || 0), 0);
            const value = context.parsed;
            return `${context.label}: ${fmtNumber(value)} (${pct(value,total)}%)`;
          }
        }
      }
    }
  }
});

const employmentTypeChart = new Chart(document.getElementById('employmentTypeChartDummy') || document.createElement('canvas').getContext('2d'), {
  type: 'bar',
  data: {
    labels: empTypeLabels,
    datasets: [{
      label: 'Employment Type',
      data: empTypeCounts,
      borderWidth: 1,
      backgroundColor: generateColors(empTypeCounts.length)
    }]
  },
  options: (() => {
    const o = JSON.parse(JSON.stringify(baseOptions));
    o.scales.x.title.text = 'Employment Type';
    return o;
  })()
});

const jobAlignmentChart = new Chart(document.getElementById('jobAlignmentChartDummy') || document.createElement('canvas').getContext('2d'), {
  type: 'bar',
  data: {
    labels: jobAlignmentLabels,
    datasets: [{
      label: 'Job Alignment',
      data: jobAlignmentCounts,
      borderWidth: 1,
      backgroundColor: generateColors(jobAlignmentCounts.length)
    }]
  },
  options: (() => {
    const o = JSON.parse(JSON.stringify(baseOptions));
    o.scales.x.title.text = 'Alignment Category';
    return o;
  })()
});

const firstJobWaitChart = new Chart(document.getElementById('firstJobWaitChartDummy') || document.createElement('canvas').getContext('2d'), {
  type: 'bar',
  data: {
    labels: firstJobWaitLabels,
    datasets: [{
      label: 'First Time Job Waiting',
      data: firstJobWaitCounts,
      borderWidth: 1,
      backgroundColor: generateColors(firstJobWaitCounts.length)
    }]
  },
  options: (() => {
    const o = JSON.parse(JSON.stringify(baseOptions));
    o.scales.x.title.text = 'Waiting Time';
    return o;
  })()
});

const reasonEmploymentChart = new Chart(document.getElementById('reasonEmploymentChartDummy') || document.createElement('canvas').getContext('2d'), {
  type: 'bar',
  data: {
    labels: reasonEmploymentLabels,
    datasets: [{
      label: 'Reason for Employment',
      data: reasonEmploymentCounts,
      borderWidth: 1,
      backgroundColor: generateColors(reasonEmploymentCounts.length)
    }]
  },
  options: (() => {
    const o = JSON.parse(JSON.stringify(baseOptions));
    o.scales.x.title.text = 'Reason';
    return o;
  })()
});

const profileStatusChart = new Chart(document.getElementById('profileStatusChartDummy') || document.createElement('canvas').getContext('2d'), {
  type: 'doughnut',
  data: {
    labels: profileLabels,
    datasets: [{
      label: 'Profile Completion',
      data: profileCounts,
      borderWidth: 1,
      backgroundColor: generateColors(profileCounts.length)
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { display: true, position: 'top' },
      tooltip: {
        callbacks: {
          label: function(context){
            const total = context.dataset.data.reduce((a,b)=>a + Number(b || 0), 0);
            const value = context.parsed;
            return `${context.label}: ${fmtNumber(value)} (${pct(value,total)}%)`;
          }
        }
      }
    }
  }
});

const charts = {
  year: {
    chart: yearChart,
    title:'Alumni by Year Graduated',
    subtitle:'Bar graph of alumni respondents per graduation year.',
    badge:'Year Report',
    labels: years,
    values: yearCounts,
    type: 'bar',
    csv:{a:'Year', b:'Total'}
  },
  campus:{
    chart: campusChart,
    title:'Alumni Distribution by Campus',
    subtitle:'Bar graph of alumni respondents across campuses.',
    badge:'Campus Report',
    labels: campuses,
    values: campusCounts,
    type: 'bar',
    csv:{a:'Campus', b:'Total'}
  },
  course:{
    chart: courseChart,
    title:'Alumni Distribution by Course',
    subtitle:'Bar graph of alumni respondents across academic programs.',
    badge:'Course Report',
    labels: courses,
    values: courseCounts,
    type: 'bar',
    csv:{a:'Course', b:'Total'}
  },
  employment:{
    chart: employmentChart,
    title:'Employment Status',
    subtitle:'Chart based on the same logic as the alumni table.',
    badge:'Employment Report',
    labels: empLabels,
    values: empCounts,
    type: 'pie',
    csv:{a:'Status', b:'Total'}
  },
  employmentType:{
    chart: employmentTypeChart,
    title:'Employment Type',
    subtitle:'Employment type summary connected to the same employment logic.',
    badge:'Employment Type Report',
    labels: empTypeLabels,
    values: empTypeCounts,
    type: 'bar',
    csv:{a:'Employment Type', b:'Total'}
  },
  jobAlignment:{
    chart: jobAlignmentChart,
    title:'Job Alignment',
    subtitle:'Job-course relationship using saved course and actual job/role input.',
    badge:'Alignment Report',
    labels: jobAlignmentLabels,
    values: jobAlignmentCounts,
    type: 'bar',
    csv:{a:'Alignment', b:'Total'}
  },
  firstJobWait:{
    chart: firstJobWaitChart,
    title:'First Time Job Waiting',
    subtitle:'Summary of waiting time before first job.',
    badge:'First Job Waiting Report',
    labels: firstJobWaitLabels,
    values: firstJobWaitCounts,
    type: 'bar',
    csv:{a:'Waiting Time', b:'Total'}
  },
  reasonEmployment:{
    chart: reasonEmploymentChart,
    title:'Reason for Employment',
    subtitle:'Summary of alumni reasons for employment.',
    badge:'Reason for Employment Report',
    labels: reasonEmploymentLabels,
    values: reasonEmploymentCounts,
    type: 'bar',
    csv:{a:'Reason', b:'Total'}
  },
  profileStatus:{
    chart: profileStatusChart,
    title:'Profile Completion',
    subtitle:'Complete and incomplete profile summary.',
    badge:'Profile Report',
    labels: profileLabels,
    values: profileCounts,
    type: 'doughnut',
    csv:{a:'Profile Status', b:'Total'}
  }
};

const tracerChartKeys = ['employment', 'employmentType', 'jobAlignment', 'firstJobWait', 'reasonEmployment', 'profileStatus'];

let modalChart = null;
let tracerMainChart = null;
let currentModalKey = 'year';
let currentTracerKey = 'employment';

function getFilteredTracerMeta(key){
  const course = document.getElementById('employmentCourseFilter')
    ? document.getElementById('employmentCourseFilter').value.trim()
    : '';
  const batch = document.getElementById('employmentBatchFilter')
    ? document.getElementById('employmentBatchFilter').value.trim()
    : '';

  let filtered = Array.isArray(tracerRows) ? tracerRows.slice() : [];

  if (course) {
    filtered = filtered.filter(row => String(row.course || '').trim() === course);
  }
  if (batch) {
    filtered = filtered.filter(row => String(row.batch || '').trim() === batch);
  }

  let labels = [];
  let values = [];

  if (key === 'employment') {
    labels = ['Employed', 'Unemployed'];
    const counts = { 'Employed': 0, 'Unemployed': 0 };
    filtered.forEach(row => {
      const status = String(row.status || 'Unemployed').trim();
      counts[status] = (counts[status] || 0) + 1;
    });
    values = labels.map(label => counts[label] || 0);
  }
  else if (key === 'employmentType') {
    labels = ['Permanent', 'Contractual', 'Part-Time', 'Freelance', 'Self-Employed', 'Temporary', 'Not Specified', 'Unemployed'];
    const counts = {
      'Permanent': 0, 'Contractual': 0, 'Part-Time': 0, 'Freelance': 0,
      'Self-Employed': 0, 'Temporary': 0, 'Not Specified': 0, 'Unemployed': 0
    };
    filtered.forEach(row => {
      const type = String(row.type || 'Unemployed').trim();
      counts[type] = (counts[type] || 0) + 1;
    });
    values = labels.map(label => counts[label] || 0);
  }
  else if (key === 'jobAlignment') {
    labels = ['Aligned', 'Partially Aligned', 'Not Aligned', 'Unemployed'];
    const counts = { 'Aligned': 0, 'Partially Aligned': 0, 'Not Aligned': 0, 'Unemployed': 0 };
    filtered.forEach(row => {
      const alignment = String(row.alignment || 'Unemployed').trim();
      counts[alignment] = (counts[alignment] || 0) + 1;
    });
    values = labels.map(label => counts[label] || 0);
  }
  else if (key === 'firstJobWait') {
    const counts = {};
    filtered.forEach(row => {
      const val = String(row.first_job_wait || 'Not Provided').trim() || 'Not Provided';
      counts[val] = (counts[val] || 0) + 1;
    });
    labels = Object.keys(counts);
    values = Object.values(counts);
  }
  else if (key === 'reasonEmployment') {
    const counts = {};
    filtered.forEach(row => {
      const val = String(row.reason_employment || 'Not Provided').trim() || 'Not Provided';
      counts[val] = (counts[val] || 0) + 1;
    });
    labels = Object.keys(counts);
    values = Object.values(counts);
  }
  else if (key === 'profileStatus') {
    labels = ['Complete', 'Incomplete'];
    const counts = { 'Complete': 0, 'Incomplete': 0 };
    filtered.forEach(row => {
      const profile = String(row.profile || 'Incomplete').trim();
      counts[profile] = (counts[profile] || 0) + 1;
    });
    values = labels.map(label => counts[label] || 0);
  }

  return { labels, values };
}

function topItems(labels, values, limit = 5){
  const arr = labels.map((label, i) => ({
    label: label,
    value: Number(values[i] || 0)
  }));
  arr.sort((a, b) => b.value - a.value);
  return arr.slice(0, limit);
}

function lowestItem(labels, values){
  if(!labels.length) return {label:'-', value:0};
  let minIndex = 0;
  for(let i = 1; i < values.length; i++){
    if(Number(values[i] || 0) < Number(values[minIndex] || 0)){
      minIndex = i;
    }
  }
  return {
    label: labels[minIndex],
    value: Number(values[minIndex] || 0)
  };
}

function averageValue(values){
  if(!values.length) return 0;
  const total = values.reduce((a,b)=>a + Number(b || 0), 0);
  return Math.round(total / values.length);
}

function buildInsights(key){
  let meta = charts[key];

  if (tracerChartKeys.includes(key)) {
    const filteredMeta = getFilteredTracerMeta(key);
    meta = {
      labels: filteredMeta.labels,
      values: filteredMeta.values
    };
  }

  const labels = meta.labels;
  const values = meta.values.map(v => Number(v || 0));

  const total = values.reduce((a,b)=>a+b, 0);
  const cats = labels.length;
  const top = topItems(labels, values, 1)[0] || {label:'-', value:0};
  const low = lowestItem(labels, values);
  const avg = averageValue(values);
  const topShare = pct(top.value, total);

  document.getElementById('kpiTotal').textContent = fmtNumber(total);
  document.getElementById('kpiTop').textContent = top.label;
  document.getElementById('kpiShare').textContent = topShare + '%';
  document.getElementById('kpiCats').textContent = fmtNumber(cats);

  let insight = '';
  let report = '';

  if(key === 'year'){
    const firstYear = labels[0] ?? '-';
    const lastYear = labels[labels.length - 1] ?? '-';
    insight = `Highest year: ${top.label} with ${fmtNumber(top.value)} alumni.`;
    report = `This report shows alumni counts from ${firstYear} to ${lastYear}. The highest recorded year is ${top.label} with ${fmtNumber(top.value)} alumni, while the lowest is ${low.label} with ${fmtNumber(low.value)}. The average number of alumni per year is ${fmtNumber(avg)}.`;
  } 
  else if(key === 'campus'){
    insight = `Top campus: ${top.label} with ${fmtNumber(top.value)} alumni.`;
    report = `This report presents alumni distribution by campus. ${top.label} has the highest number with ${fmtNumber(top.value)} alumni or ${topShare}% of the displayed total. ${low.label} has the lowest with ${fmtNumber(low.value)}. The average number of alumni per campus is ${fmtNumber(avg)}.`;
  } 
  else if(key === 'course'){
    insight = `Top course: ${top.label} with ${fmtNumber(top.value)} alumni.`;
    report = `This report presents alumni distribution by course. ${top.label} leads with ${fmtNumber(top.value)} alumni or ${topShare}% of the displayed total, while ${low.label} has ${fmtNumber(low.value)}. The average number of alumni per course is ${fmtNumber(avg)}.`;
  } 
  else if(key === 'employment'){
    const selectedCourse = document.getElementById('employmentCourseFilter') ? document.getElementById('employmentCourseFilter').value : '';
    const selectedBatch = document.getElementById('employmentBatchFilter') ? document.getElementById('employmentBatchFilter').value : '';
    const courseText = selectedCourse || 'All Courses';
    const batchText = selectedBatch || 'All Batches';

    insight = `Top employment category: ${top.label} with ${fmtNumber(top.value)} alumni.`;
    report = `This report shows employment status using the same logic as the alumni accounts page, filtered by Course: ${courseText} and Batch Graduated: ${batchText}. ${top.label} is the highest category with ${fmtNumber(top.value)} alumni, representing ${topShare}% of the displayed total.`;
  }
  else if(key === 'employmentType'){
    insight = `Most common employment type: ${top.label} with ${fmtNumber(top.value)} alumni.`;
    report = `This report shows employment type using the same connected employment logic. Unemployed records stay labeled as Unemployed.`;
  }
  else if(key === 'jobAlignment'){
    insight = `Top alignment category: ${top.label} with ${fmtNumber(top.value)} alumni.`;
    report = `This report shows job alignment using the saved course together with the actual job title and role entered by alumni. Unemployed records stay labeled as Unemployed.`;
  }
  else if(key === 'firstJobWait'){
    insight = `Most recorded waiting time: ${top.label} with ${fmtNumber(top.value)} alumni.`;
    report = `This report shows how long alumni waited before getting their first job.`;
  }
  else if(key === 'reasonEmployment'){
    insight = `Top reason for employment: ${top.label} with ${fmtNumber(top.value)} alumni.`;
    report = `This report shows the recorded reasons for employment of alumni.`;
  }
  else if(key === 'profileStatus'){
    insight = `Top profile status: ${top.label} with ${fmtNumber(top.value)} alumni.`;
    report = `This report shows complete and incomplete profile records based on the same connected profile logic from the alumni accounts page.`;
  }

  document.getElementById('modalInsightText').textContent = insight;
  document.getElementById('modalReportText').textContent = report;

  const list = document.getElementById('modalTopList');
  const ranked = topItems(labels, values, 10);
  list.innerHTML = ranked.map((item, index) => `
    <li>
      <strong>${index + 1}. ${item.label}</strong> —
      ${fmtNumber(item.value)} alumni
      (${pct(item.value, total)}% of total)
    </li>
  `).join('');
}

function getMetaForModal(key){
  if (tracerChartKeys.includes(key)) {
    const filteredMeta = getFilteredTracerMeta(key);
    return {
      chart: charts[key].chart,
      labels: filteredMeta.labels,
      values: filteredMeta.values,
      type: charts[key].type
    };
  }
  return charts[key];
}

function openModal(key){
  currentModalKey = key;

  document.getElementById('modalTitle').textContent = charts[key].title;
  document.getElementById('modalSubtitle').textContent = charts[key].subtitle;
  document.getElementById('modalBadge').textContent = charts[key].badge;

  const filterCard = document.getElementById('employmentFilterCard');
  if (filterCard) {
    filterCard.style.display = tracerChartKeys.includes(key) ? 'block' : 'none';
  }

  document.getElementById('chartModal').style.display = "flex";
  document.body.style.overflow = "hidden";

  buildInsights(key);

  if(modalChart){
    modalChart.destroy();
    modalChart = null;
  }

  const meta = getMetaForModal(key);
  const ctx = document.getElementById('modalCanvas').getContext('2d');

  const modalData = {
    labels: meta.labels,
    datasets: [{
      label: (meta.chart && meta.chart.data && meta.chart.data.datasets[0].label) ? meta.chart.data.datasets[0].label : 'Dataset',
      data: meta.values,
      borderWidth: 1,
      backgroundColor: generateColors(meta.values.length)
    }]
  };

  let modalOptions = {};

  if (isCircularChart(meta.type)) {
    modalOptions = {
      responsive:true,
      maintainAspectRatio:false,
      plugins:{
        legend:{display:true, position:'top'},
        tooltip:{
          callbacks:{
            label:(c)=>{
              const total = meta.values.reduce((a,b)=>a + Number(b || 0), 0);
              const value = c.parsed;
              return `${c.label}: ${fmtNumber(value)} (${pct(value,total)}%)`;
            }
          }
        }
      }
    };
  } else {
    modalOptions = {
      responsive:true,
      maintainAspectRatio:false,
      interaction:{mode:'index', intersect:false},
      scales:{
        y:{
          beginAtZero:true,
          ticks:{precision:0},
          title:{display:true, text:'Number of Alumni'}
        },
        x:{
          ticks:{maxRotation:20, autoSkip:true},
          title:{display:true, text:'Category'}
        }
      },
      plugins:{
        legend:{display:true, position:'top'},
        tooltip:{
          callbacks:{
            label:(c)=>{
              const total = meta.values.reduce((a,b)=>a + Number(b || 0), 0);
              const value = c.parsed.y ?? c.parsed;
              return `${c.dataset.label}: ${fmtNumber(value)} (${pct(value,total)}%)`;
            }
          }
        }
      }
    };

    if(key === 'year') modalOptions.scales.x.title.text = 'Graduation Year';
    if(key === 'campus') modalOptions.scales.x.title.text = 'Campus';
    if(key === 'course') modalOptions.scales.x.title.text = 'Course';
    if(key === 'employmentType') modalOptions.scales.x.title.text = 'Employment Type';
    if(key === 'jobAlignment') modalOptions.scales.x.title.text = 'Alignment Category';
    if(key === 'firstJobWait') modalOptions.scales.x.title.text = 'Waiting Time';
    if(key === 'reasonEmployment') modalOptions.scales.x.title.text = 'Reason';
    if(key === 'profileStatus') modalOptions.scales.x.title.text = 'Profile Status';
  }

  requestAnimationFrame(() => {
    modalChart = new Chart(ctx, {
      type: meta.type,
      data: modalData,
      options: modalOptions
    });
    modalChart.resize();
    modalChart.update();
  });

  window.addEventListener('keydown', escCloseOnce);
}

function escCloseOnce(e){
  if(e.key === 'Escape') closeModal();
}

function closeModal(){
  document.getElementById('chartModal').style.display = "none";
  document.body.style.overflow = "auto";
  if(modalChart){
    modalChart.destroy();
    modalChart = null;
  }
  window.removeEventListener('keydown', escCloseOnce);
}

function modalBackdropClose(e){
  if(e.target && e.target.id === "chartModal") closeModal();
}

function downloadPNG(key){
  let chartObj;

  if(key === 'modal'){
    if(!modalChart) return;
    chartObj = modalChart;
    key = currentModalKey;
  } else if (tracerChartKeys.includes(key)) {
    if(!tracerMainChart) return;
    chartObj = tracerMainChart;
  } else {
    chartObj = charts[key].chart;
  }

  const a = document.createElement('a');
  a.href = chartObj.toBase64Image('image/png', 1);
  a.download = `${key}_chart.png`;
  a.click();
}

function downloadCSV(key){
  let meta = charts[key];

  if (tracerChartKeys.includes(key)) {
    const filteredMeta = getFilteredTracerMeta(key);
    meta = {
      labels: filteredMeta.labels,
      values: filteredMeta.values,
      csv: charts[key].csv
    };
  }

  if(!meta) return;
  const csv = makeCSV(meta.labels, meta.values, meta.csv.a, meta.csv.b);
  downloadTextFile(`${key}_data.csv`, csv, "text/csv");
}

function refreshTracerModalFilter(){
  if(!tracerChartKeys.includes(currentModalKey)) return;
  if(document.getElementById('chartModal').style.display !== 'flex') return;

  buildInsights(currentModalKey);

  if(modalChart){
    modalChart.destroy();
    modalChart = null;
  }

  const filteredMeta = getFilteredTracerMeta(currentModalKey);
  const ctx = document.getElementById('modalCanvas').getContext('2d');

  let modalOptions = {};
  if (isCircularChart(charts[currentModalKey].type)) {
    modalOptions = {
      responsive:true,
      maintainAspectRatio:false,
      plugins:{
        legend:{display:true, position:'top'},
        tooltip:{
          callbacks:{
            label:(c)=>{
              const total = filteredMeta.values.reduce((a,b)=>a + Number(b || 0), 0);
              const value = c.parsed;
              return `${c.label}: ${fmtNumber(value)} (${pct(value,total)}%)`;
            }
          }
        }
      }
    };
  } else {
    modalOptions = {
      responsive:true,
      maintainAspectRatio:false,
      interaction:{mode:'index', intersect:false},
      scales:{
        y:{
          beginAtZero:true,
          ticks:{precision:0},
          title:{display:true, text:'Number of Alumni'}
        },
        x:{
          ticks:{maxRotation:20, autoSkip:true},
          title:{display:true, text:'Category'}
        }
      },
      plugins:{
        legend:{display:true, position:'top'},
        tooltip:{
          callbacks:{
            label:(c)=>{
              const total = filteredMeta.values.reduce((a,b)=>a + Number(b || 0), 0);
              const value = c.parsed.y ?? c.parsed;
              return `${c.dataset.label}: ${fmtNumber(value)} (${pct(value,total)}%)`;
            }
          }
        }
      }
    };

    if(currentModalKey === 'employmentType') modalOptions.scales.x.title.text = 'Employment Type';
    if(currentModalKey === 'jobAlignment') modalOptions.scales.x.title.text = 'Alignment Category';
    if(currentModalKey === 'firstJobWait') modalOptions.scales.x.title.text = 'Waiting Time';
    if(currentModalKey === 'reasonEmployment') modalOptions.scales.x.title.text = 'Reason';
    if(currentModalKey === 'profileStatus') modalOptions.scales.x.title.text = 'Profile Status';
  }

  modalChart = new Chart(ctx, {
    type: charts[currentModalKey].type,
    data: {
      labels: filteredMeta.labels,
      datasets: [{
        label: charts[currentModalKey].chart.data.datasets[0].label,
        data: filteredMeta.values,
        borderWidth: 1,
        backgroundColor: generateColors(filteredMeta.values.length)
      }]
    },
    options: modalOptions
  });
}

function renderTracerCard(key){
  currentTracerKey = key;

  const filteredMeta = getFilteredTracerMeta(key);
  const labels = filteredMeta.labels;
  const values = filteredMeta.values;

  if(tracerMainChart){
    tracerMainChart.destroy();
    tracerMainChart = null;
  }

  const ctx = document.getElementById('tracerMainChart').getContext('2d');

  let options;
  if (isCircularChart(charts[key].type)) {
    options = {
      responsive:true,
      maintainAspectRatio:false,
      plugins:{
        legend:{display:true, position:'top'},
        tooltip:{
          callbacks:{
            label:(c)=>{
              const total = values.reduce((a,b)=>a + Number(b || 0), 0);
              const value = c.parsed;
              return `${c.label}: ${fmtNumber(value)} (${pct(value,total)}%)`;
            }
          }
        }
      }
    };
  } else {
    options = JSON.parse(JSON.stringify(baseOptions));
    if(key === 'employmentType') options.scales.x.title.text = 'Employment Type';
    else if(key === 'jobAlignment') options.scales.x.title.text = 'Alignment Category';
    else if(key === 'firstJobWait') options.scales.x.title.text = 'Waiting Time';
    else if(key === 'reasonEmployment') options.scales.x.title.text = 'Reason';
    else if(key === 'profileStatus') options.scales.x.title.text = 'Profile Status';
    else options.scales.x.title.text = 'Category';
  }

  tracerMainChart = new Chart(ctx, {
    type: charts[key].type,
    data: {
      labels: labels,
      datasets: [{
        label: charts[key].chart.data.datasets[0].label,
        data: values,
        borderWidth: 1,
        backgroundColor: generateColors(values.length)
      }]
    },
    options: options
  });

  const total = values.reduce((a,b)=>a + Number(b || 0), 0);
  const top = topItems(labels, values, 1)[0] || { label: '-', value: 0 };

  document.getElementById('tracerTopCategory').textContent = top.label;
  document.getElementById('tracerTopNote').textContent = `${fmtNumber(top.value)} alumni (${pct(top.value, total)}% of total).`;
  document.getElementById('tracerDisplayedTotal').textContent = fmtNumber(total);
  document.getElementById('tracerBottomNote').textContent = `Tracer records currently shown in this panel.`;

  const subtitles = {
    employment: 'Tracer-study summary of graduate employment.',
    employmentType: 'Breakdown of employment type using the same connected logic.',
    jobAlignment: 'Relationship of course and current work.',
    firstJobWait: 'Waiting time before alumni got their first job.',
    reasonEmployment: 'Recorded reasons for employment of alumni.',
    profileStatus: 'Completion status based on connected alumni account rules.'
  };
  document.getElementById('tracerCardSubtitle').textContent = subtitles[key] || 'Tracer-study summary of graduate employment.';

  document.querySelectorAll('.tracer-tab-btn').forEach(btn => {
    btn.classList.toggle('active', btn.getAttribute('data-tracer') === key);
  });
}

document.querySelectorAll('.tracer-tab-btn').forEach(btn => {
  btn.addEventListener('click', function(){
    renderTracerCard(btn.getAttribute('data-tracer'));
  });
});

const courseFilterEl = document.getElementById('employmentCourseFilter');
const batchFilterEl  = document.getElementById('employmentBatchFilter');

if (courseFilterEl) {
  courseFilterEl.addEventListener('change', function(){
    renderTracerCard(currentTracerKey);
    refreshTracerModalFilter();
  });
}

if (batchFilterEl) {
  batchFilterEl.addEventListener('change', function(){
    renderTracerCard(currentTracerKey);
    refreshTracerModalFilter();
  });
}

renderTracerCard('employment');
</script>

</body>
</html>