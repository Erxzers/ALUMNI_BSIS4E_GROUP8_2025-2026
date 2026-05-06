<?php
session_start();
require_once 'db_connect.php';

// ---------------------------
// AUTH CHECK
// ---------------------------
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit();
}

// ---------------------------
// ROLE NORMALIZER (FIX)
// DB may store role as "Campus Administrator" instead of "Admin"
// ---------------------------
function normalizeRole($role) {
    $r = strtolower(trim((string)$role));
    if ($r === 'campus administrator' || $r === 'campus admin' || $r === 'administrator') return 'Admin';
    if ($r === 'admin') return 'Admin';
    if ($r === 'researcher') return 'Researcher';
    return trim((string)$role);
}

function roleLabel($role) {
    $role = normalizeRole($role);
    if ($role === 'Admin') return 'Campus Administrator';
    if ($role === 'Researcher') return 'Researcher';
    return $role;
}

function campusLabel($role, $campus) {
    $c = trim((string)$campus);
    return $c !== '' ? $c : 'Malolos';
}

// ---------------------------
// CURRENT ADMIN INFO
// ---------------------------
$currentAdmin  = $_SESSION['admin_username'] ?? '';
$currentRole   = '';
$currentStatus = '';
$currentCampus = 'Malolos';

$ro = false;
$isMainCampusAdmin = false;

$chkMe = $mysqli->prepare("SELECT role, status, campus FROM admin_accounts WHERE username = ? LIMIT 1");
$chkMe->bind_param("s", $currentAdmin);
$chkMe->execute();
$meRow = $chkMe->get_result()->fetch_assoc();
$chkMe->close();

if ($meRow) {
    $currentRole   = normalizeRole($meRow['role'] ?? '');
    $currentStatus = trim($meRow['status'] ?? '');
    $currentCampus = trim($meRow['campus'] ?? 'Malolos');

    if (strtolower($currentStatus) === 'active' && $currentRole === 'Researcher') {
        $ro = true;
    }

    $isMainCampusAdmin = (strtolower(trim($currentCampus)) === 'malolos');
}

// ---------------------------
// CAMPUS LIST
// ---------------------------
$campusList = [
    'Malolos',
    'Pandi',
    'Obando',
    'Bocaue',
    'San Rafael',
    'San Miguel',
    'SJDM',
];

// Allowed roles
$allowedRoles = ['Admin', 'Researcher'];

// ---------------------------
// ACTIVITY LOGS (session)
// ---------------------------
if (!isset($_SESSION['activity_logs'])) {
    $_SESSION['activity_logs'] = [];
}
function add_activity($text) {
    $admin = $_SESSION['admin_username'] ?? "Unknown Admin";
    $_SESSION['activity_logs'][] = [
        'text' => "Admin '{$admin}' - " . $text,
        'time' => date("Y-m-d H:i:s")
    ];
}

// ---------------------------
// MESSAGES
// ---------------------------
$errors = [];
$success = "";

// ---------------------------
// CREATE ACCOUNT
// ---------------------------
if (isset($_POST['create_admin'])) {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role     = normalizeRole($_POST['role'] ?? 'Admin');

    if ($username === '' || $password === '') $errors[] = "Username and password are required.";
    if (!in_array($role, $allowedRoles, true)) $errors[] = "Invalid account type selected.";

    $campus = $isMainCampusAdmin ? trim($_POST['campus'] ?? $currentCampus) : $currentCampus;
    if ($campus === '' || !in_array($campus, $campusList, true)) $errors[] = "Invalid campus selected.";

    if (empty($errors)) {
        $stmt = $mysqli->prepare("SELECT id FROM admin_accounts WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = "Username already exists.";
            $stmt->close();
        } else {
            $stmt->close();

            $created_at = date('Y-m-d H:i:s');
            $status = "inactive";

            // store exact input password
            $storedPassword = $password;

            $ins = $mysqli->prepare("
                INSERT INTO admin_accounts (username, password, role, status, campus, created_at)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $ins->bind_param("ssssss", $username, $storedPassword, $role, $status, $campus, $created_at);

            if ($ins->execute()) {
                $success = "Account created successfully.";
                add_activity("Created account: {$username} (" . roleLabel($role) . ") - Campus: " . campusLabel($role, $campus));
            } else {
                $errors[] = "Database insert failed: " . $ins->error;
            }
            $ins->close();
        }
    }
}

// ---------------------------
// EDIT ACCOUNT
// ---------------------------
if (isset($_POST['edit_admin'])) {

    $id       = intval($_POST['admin_id'] ?? 0);
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role     = normalizeRole($_POST['role'] ?? 'Admin');

    if ($id <= 0 || $username === '') $errors[] = "Invalid input for edit.";
    if (!in_array($role, $allowedRoles, true)) $errors[] = "Invalid account type selected.";

    $lockChk = $mysqli->prepare("SELECT role, status, campus, username FROM admin_accounts WHERE id = ? LIMIT 1");
    $lockChk->bind_param("i", $id);
    $lockChk->execute();
    $target = $lockChk->get_result()->fetch_assoc();
    $lockChk->close();

    if (!$target) {
        $errors[] = "Account not found.";
    } else {
        $targetRole   = normalizeRole($target['role'] ?? '');
        $targetStatus = strtolower(trim($target['status'] ?? ''));
        $targetCampus = trim($target['campus'] ?? '');
        $targetUser   = trim($target['username'] ?? '');

        if ($targetUser === $currentAdmin) {
            $errors[] = "For security reasons, you cannot modify your own account here.";
        }

        if (
            !$isMainCampusAdmin &&
            $targetRole === 'Admin' &&
            (
                strcasecmp($targetCampus, $currentCampus) !== 0
                || strcasecmp($targetCampus, 'Malolos') === 0
            )
        ) {
            $errors[] = "You are not allowed to modify admin accounts outside your campus.";
        }

        if ($targetRole === 'Researcher' && $targetStatus === 'active') {
            $errors[] = "This researcher account is active and cannot be modified.";
        }
    }

    $campus = $isMainCampusAdmin ? trim($_POST['campus'] ?? $currentCampus) : $currentCampus;
    if ($campus === '' || !in_array($campus, $campusList, true)) $errors[] = "Invalid campus selected.";

    if (empty($errors)) {
        $chk = $mysqli->prepare("SELECT id FROM admin_accounts WHERE username = ? AND id <> ? LIMIT 1");
        $chk->bind_param("si", $username, $id);
        $chk->execute();
        $chk->store_result();

        if ($chk->num_rows > 0) {
            $errors[] = "Username already used by another account.";
            $chk->close();
        } else {
            $chk->close();

            if ($password !== '') {
                $storedPassword = $password;
                $upd = $mysqli->prepare("UPDATE admin_accounts SET username = ?, password = ?, role = ?, campus = ? WHERE id = ?");
                $upd->bind_param("ssssi", $username, $storedPassword, $role, $campus, $id);
            } else {
                $upd = $mysqli->prepare("UPDATE admin_accounts SET username = ?, role = ?, campus = ? WHERE id = ?");
                $upd->bind_param("sssi", $username, $role, $campus, $id);
            }

            if ($upd->execute()) {
                $success = "Account updated successfully.";
                add_activity("Updated account: {$username} (" . roleLabel($role) . ") - Campus: " . campusLabel($role, $campus));
            } else {
                $errors[] = "Update failed: " . $upd->error;
            }
            $upd->close();
        }
    }
}

// ---------------------------
// DELETE ACCOUNT
// ---------------------------
if (isset($_POST['delete_admin'])) {

    $id = intval($_POST['delete_admin']);

    $selfChk = $mysqli->prepare("SELECT username, role, status, campus FROM admin_accounts WHERE id = ? LIMIT 1");
    $selfChk->bind_param("i", $id);
    $selfChk->execute();
    $target = $selfChk->get_result()->fetch_assoc();
    $selfChk->close();

    if (!$target) {
        $errors[] = "Account not found.";
    } else {
        $targetUser   = trim($target['username'] ?? '');
        $targetRole   = normalizeRole($target['role'] ?? '');
        $targetStatus = strtolower(trim($target['status'] ?? ''));
        $targetCampus = trim($target['campus'] ?? '');

        if ($targetUser === $currentAdmin) {
            $errors[] = "For security reasons, you cannot delete the account you are currently signed in with.";
        }

        if (
            !$isMainCampusAdmin &&
            $targetRole === 'Admin' &&
            (
                strcasecmp($targetCampus, $currentCampus) !== 0
                || strcasecmp($targetCampus, 'Malolos') === 0
            )
        ) {
            $errors[] = "You are not allowed to remove admin accounts outside your campus.";
        }

        if ($targetRole === 'Researcher' && $targetStatus === 'active') {
            $errors[] = "This researcher account is active and cannot be removed.";
        }
    }

    if (empty($errors) && $id > 0) {
        $deletedUsername = $target['username'] ?? "Unknown";

        $del = $mysqli->prepare("DELETE FROM admin_accounts WHERE id = ? LIMIT 1");
        $del->bind_param("i", $id);

        if ($del->execute()) {
            $success = "Account removed successfully.";
            add_activity("Deleted account: {$deletedUsername}");
        } else {
            $errors[] = "Delete failed: " . $del->error;
        }
        $del->close();
    }
}

// ---------------------------
// FETCH ACCOUNTS (DISPLAY)
// ---------------------------
$accounts = [];

if ($isMainCampusAdmin) {
    $stmt = $mysqli->prepare("
        SELECT id, username, role, status, campus, created_at
        FROM admin_accounts
        WHERE
            username = ?
            OR LOWER(TRIM(role)) IN ('admin','researcher','campus administrator','campus admin','administrator')
        GROUP BY id
        ORDER BY
            CASE WHEN username = ? THEN 0 ELSE 1 END,
            CASE
                WHEN LOWER(TRIM(role)) IN ('admin','campus administrator','campus admin','administrator') THEN 1
                ELSE 2
            END,
            campus ASC, id ASC
    ");
    $stmt->bind_param("ss", $currentAdmin, $currentAdmin);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) $accounts[] = $r;
    $stmt->close();
} else {
    $stmt = $mysqli->prepare("
        SELECT id, username, role, status, campus, created_at
        FROM admin_accounts
        WHERE
            username = ?
            OR (
                LOWER(TRIM(role)) IN ('admin','campus administrator','campus admin','administrator')
                AND (
                    LOWER(TRIM(IFNULL(campus,''))) = LOWER(TRIM(?))
                    OR LOWER(TRIM(IFNULL(campus,''))) = 'malolos'
                )
            )
            OR (LOWER(TRIM(role))='researcher')
        GROUP BY id
        ORDER BY
            CASE
                WHEN username = ? THEN 0
                WHEN LOWER(TRIM(IFNULL(campus,''))) = 'malolos' THEN 1
                WHEN LOWER(TRIM(role)) IN ('admin','campus administrator','campus admin','administrator') THEN 2
                ELSE 3
            END,
            campus ASC, id ASC
    ");
    $stmt->bind_param("sss", $currentAdmin, $currentCampus, $currentAdmin);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) $accounts[] = $r;
    $stmt->close();
}

// ---------------------------
// SEPARATE TABLE DATA
// ---------------------------
$adminAccounts = [];
$researcherAccounts = [];

foreach ($accounts as $acc) {
    $normalizedRole = normalizeRole($acc['role'] ?? '');
    if ($normalizedRole === 'Researcher') {
        $researcherAccounts[] = $acc;
    } else {
        $adminAccounts[] = $acc;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Account Management - Admin Panel</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
    :root{
        --green:#175515;
        --light:#f3f7f1;
        --text:#1f2937;
        --sidebar-width:80px;
    }

    html, body {
        width:100%;
        max-width:98%;
        overflow-x:hidden;
    }

    body{
        margin:0;
        font-family:Arial,Helvetica,sans-serif;
        background:var(--light);
        color:var(--text);
    }

    .content{
        margin-left:var(--sidebar-width);
        padding:22px;
        width:calc(100% - var(--sidebar-width));
        min-height:100vh;
        box-sizing:border-box;
    }

    h2{
        color:var(--green);
        margin:0 0 12px 0;
    }

    .card{
        background:#fff;
        padding:14px;
        border-radius:10px;
        box-shadow:0 2px 8px rgba(0,0,0,.06);
        margin-bottom:14px;
        width:100%;
        box-sizing:border-box;
    }

    .messages{
        margin:10px 0;
        padding:10px;
        border-radius:6px;
    }

    .messages.error{
        background:#ffecec;
        color:#9b2b2b;
        border:1px solid #f5c3c3;
    }

    .messages.success{
        background:#e8ffe1;
        color:#1b6b1b;
        border:1px solid #bce5b0;
    }

    .table-wrap{
        width:100%;
        overflow-x:auto;
        -webkit-overflow-scrolling:touch;
    }

    table{
        width:100%;
        border-collapse:collapse;
        font-size:14px;
        min-width:700px;
    }

    th,td{
        padding:10px 12px;
        border-bottom:1px solid #eee;
        text-align:left;
        white-space:nowrap;
    }

    th{
        background:var(--green);
        color:#fff;
        font-weight:700;
    }

    tr:hover td{
        background:#fbfff9;
    }

    .btn-create{
        background:var(--green);
        color:#fff;
        padding:10px 14px;
        border-radius:6px;
        border:0;
        cursor:pointer;
        font-weight:700;
    }

    .actions button{
        margin-right:6px;
        padding:6px 10px;
        border:0;
        cursor:pointer;
        font-weight:700;
        border-radius:6px;
    }

    .btn-edit{
        background:#2ecc71;
        color:#fff;
    }

    .btn-delete{
        background:#e74c3c;
        color:#fff;
    }

    .small-muted{
        font-size:12px;
        color:#6b7280;
    }

    .label-disabled{
        color:#555;
        font-weight:700;
        padding:6px 10px;
        background:#f2f2f2;
        border:1px solid #e1e1e1;
        border-radius:6px;
        display:inline-block;
        font-size:13px;
    }

    .modal{
        display:none;
        position:fixed;
        inset:0;
        background:rgba(0,0,0,.5);
        align-items:center;
        justify-content:center;
        z-index:9999;
    }

    .modal.open{
        display:flex;
    }

    .modal-card{
        width:420px;
        max-width:92vw;
        background:#fff;
        border-radius:10px;
        padding:18px;
        box-shadow:0 12px 30px rgba(0,0,0,.25);
        box-sizing:border-box;
    }

    .modal-card h3{
        margin:0 0 12px 0;
        color:var(--green);
    }

    .form-row{
        margin-bottom:12px;
    }

    .form-row label{
        display:block;
        font-size:13px;
        margin-bottom:6px;
        color:#111827;
        font-weight:700;
    }

    .form-row input,
    .form-row select{
        width:100%;
        padding:8px 10px;
        border:1px solid #ccc;
        border-radius:6px;
        font-size:14px;
        box-sizing:border-box;
    }

    .modal-actions{
        text-align:right;
        margin-top:12px;
    }

    .modal-actions button{
        padding:8px 12px;
        border-radius:6px;
        border:0;
        cursor:pointer;
        font-weight:800;
    }

    .btn-cancel{
        background:#ddd;
        color:#111;
        margin-right:8px;
    }

    .btn-save{
        background:var(--green);
        color:#fff;
    }

    .section-title{
        margin:0 0 12px 0;
        color:var(--green);
        font-size:18px;
        font-weight:700;
    }

    @media (max-width: 980px){
        .content{
            margin-left:0;
            width:100%;
            padding:16px;
        }

        table{
            min-width:700px;
        }
    }
</style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="content">
    <h2>Account Management</h2>

    <?php if (!empty($errors)): ?>
        <div class="messages error card">
            <ul style="margin:0; padding-left:18px;">
                <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="messages success card"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="card" style="display:flex; justify-content:space-between; align-items:center; gap:14px; flex-wrap:wrap;">
        <div style="max-width:70%; min-width:260px;">
            <p class="small-muted" style="margin:0 0 8px 0;">
                Create and manage <strong>Campus Administrator</strong> and <strong>Researcher</strong> accounts.
            </p>
            <p class="small-muted" style="margin:0;">
                Your Campus: <strong><?= htmlspecialchars($currentCampus) ?></strong>
                <?php if ($isMainCampusAdmin): ?> • Access: <strong>All Campuses</strong><?php endif; ?>
            </p>
        </div>
        <div>
            <?php if (!$ro): ?>
                <button class="btn-create" id="openCreateBtn">+ Create Account</button>
            <?php else: ?>
                <span class="label-disabled">Action Restricted</span>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <h3 class="section-title">Campus Administrator Accounts</h3>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Account Type</th>
                        <th>Campus</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th style="width:170px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($adminAccounts)): ?>
                        <tr><td colspan="6" style="text-align:center; padding:22px;">No campus administrator accounts found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($adminAccounts as $a): ?>
                            <?php
                                $role = normalizeRole($a['role'] ?? '');
                                $campus = trim($a['campus'] ?? '');
                                $status = strtolower(trim($a['status'] ?? ''));
                                $isSelf = (trim($a['username'] ?? '') === $currentAdmin);

                                $isOtherCampusAdmin = (
                                    !$isMainCampusAdmin &&
                                    $role === 'Admin' &&
                                    (
                                        strcasecmp($campus, $currentCampus) !== 0
                                        || strcasecmp($campus, 'Malolos') === 0
                                    )
                                );

                                $rowLocked = ($status === 'active' && $role === 'Researcher');
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($a['username']) ?></td>
                                <td><?= htmlspecialchars(roleLabel($role)) ?></td>
                                <td><?= htmlspecialchars(campusLabel($role, $campus)) ?></td>
                                <td><?= htmlspecialchars($a['status']) ?></td>
                                <td><?= htmlspecialchars($a['created_at']) ?></td>
                                <td class="actions">
                                    <?php if ($ro || $rowLocked || $isSelf || $isOtherCampusAdmin): ?>
                                        <span class="label-disabled">Action Restricted</span>
                                    <?php else: ?>
                                        <button class="btn-edit"
                                            data-id="<?= (int)$a['id'] ?>"
                                            data-username="<?= htmlspecialchars($a['username'], ENT_QUOTES) ?>"
                                            data-role="<?= htmlspecialchars($role, ENT_QUOTES) ?>"
                                            data-status="<?= htmlspecialchars($a['status'], ENT_QUOTES) ?>"
                                            data-campus="<?= htmlspecialchars($campus, ENT_QUOTES) ?>"
                                            onclick="openEdit(this)">
                                            Edit
                                        </button>

                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Remove this account?');">
                                            <input type="hidden" name="delete_admin" value="<?= (int)$a['id'] ?>">
                                            <button type="submit" class="btn-delete">Delete</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h3 class="section-title">Tracer Accounts</h3>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Account Type</th>
                        <th>Campus</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th style="width:170px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($researcherAccounts)): ?>
                        <tr><td colspan="6" style="text-align:center; padding:22px;">No researcher accounts found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($researcherAccounts as $a): ?>
                            <?php
                                $role = normalizeRole($a['role'] ?? '');
                                $campus = trim($a['campus'] ?? '');
                                $status = strtolower(trim($a['status'] ?? ''));
                                $isSelf = (trim($a['username'] ?? '') === $currentAdmin);

                                $isOtherCampusAdmin = (
                                    !$isMainCampusAdmin &&
                                    $role === 'Admin' &&
                                    (
                                        strcasecmp($campus, $currentCampus) !== 0
                                        || strcasecmp($campus, 'Malolos') === 0
                                    )
                                );

                                $rowLocked = ($status === 'active' && $role === 'Researcher');
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($a['username']) ?></td>
                                <td><?= htmlspecialchars(roleLabel($role)) ?></td>
                                <td><?= htmlspecialchars(campusLabel($role, $campus)) ?></td>
                                <td><?= htmlspecialchars($a['status']) ?></td>
                                <td><?= htmlspecialchars($a['created_at']) ?></td>
                                <td class="actions">
                                    <?php if ($ro || $rowLocked || $isSelf || $isOtherCampusAdmin): ?>
                                        <span class="label-disabled">Action Restricted</span>
                                    <?php else: ?>
                                        <button class="btn-edit"
                                            data-id="<?= (int)$a['id'] ?>"
                                            data-username="<?= htmlspecialchars($a['username'], ENT_QUOTES) ?>"
                                            data-role="<?= htmlspecialchars($role, ENT_QUOTES) ?>"
                                            data-status="<?= htmlspecialchars($a['status'], ENT_QUOTES) ?>"
                                            data-campus="<?= htmlspecialchars($campus, ENT_QUOTES) ?>"
                                            onclick="openEdit(this)">
                                            Edit
                                        </button>

                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Remove this account?');">
                                            <input type="hidden" name="delete_admin" value="<?= (int)$a['id'] ?>">
                                            <button type="submit" class="btn-delete">Delete</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="adminModal" class="modal">
    <div class="modal-card">
        <h3 id="modalTitle">Create Account</h3>

        <form id="adminForm" method="POST" onsubmit="return submitModalForm();">
            <input type="hidden" name="admin_id" id="admin_id" value="0">

            <div class="form-row">
                <label>Username</label>
                <input type="text" name="username" id="usernameField" required>
            </div>

            <div class="form-row">
                <label>Password <span id="pwdHint" class="small-muted">(required when creating)</span></label>
                <input type="password" name="password" id="passwordField">
            </div>

            <div class="form-row">
                <label>Account Type</label>
                <select name="role" id="roleField" required>
                    <option value="Admin">Campus Administrator</option>
                    <option value="Researcher">Researcher</option>
                </select>
            </div>

            <div class="form-row">
                <label>Campus</label>
                <select name="campus" id="campusField">
                    <?php foreach ($campusList as $c): ?>
                        <option value="<?= htmlspecialchars($c, ENT_QUOTES) ?>"><?= htmlspecialchars($c) ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="small-muted" id="campusHint" style="margin-top:6px;"></div>
            </div>

            <div class="modal-actions">
                <button type="button" onclick="closeModal()" class="btn-cancel">Cancel</button>
                <button type="submit" id="modalCreateBtn" name="create_admin" class="btn-save">Create Account</button>
                <button type="submit" id="modalEditBtn" name="edit_admin" class="btn-save" style="display:none;">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
const modal = document.getElementById('adminModal');
const adminIdField = document.getElementById('admin_id');
const usernameField = document.getElementById('usernameField');
const passwordField = document.getElementById('passwordField');
const roleField = document.getElementById('roleField');
const campusField = document.getElementById('campusField');
const modalCreateBtn = document.getElementById('modalCreateBtn');
const modalEditBtn = document.getElementById('modalEditBtn');
const pwdHint = document.getElementById('pwdHint');
const openCreateBtn = document.getElementById('openCreateBtn');
const campusHint = document.getElementById('campusHint');

const IS_MAIN_CAMPUS_ADMIN = <?= $isMainCampusAdmin ? 'true' : 'false' ?>;
const MY_CAMPUS = <?= json_encode($currentCampus) ?>;

function applyCampusRulesByRole() {
    const allOpt = document.querySelector('#campusField option[value="All Campuses"]');
    if (allOpt) allOpt.remove();

    if (IS_MAIN_CAMPUS_ADMIN) {
        campusField.disabled = false;
        campusHint.textContent = "You can choose a campus.";
    } else {
        campusField.disabled = true;
        campusField.value = MY_CAMPUS;
        campusHint.textContent = "Campus is automatically set to your campus.";
    }
}

roleField.addEventListener('change', applyCampusRulesByRole);

openCreateBtn?.addEventListener('click', () => {
    document.getElementById('modalTitle').textContent = "Create Account";
    adminIdField.value = 0;
    usernameField.value = '';
    passwordField.value = '';
    roleField.value = 'Admin';

    modalCreateBtn.style.display = '';
    modalEditBtn.style.display = 'none';
    pwdHint.style.display = '';

    applyCampusRulesByRole();
    modal.classList.add('open');
});

function openEdit(btn) {
    const role = btn.dataset.role;
    const status = (btn.dataset.status || '').toLowerCase();
    const campus = btn.dataset.campus || MY_CAMPUS;

    if (status === 'active' && role === 'Researcher') {
        alert("This researcher account is active and cannot be modified.");
        return;
    }

    document.getElementById('modalTitle').textContent = "Edit Account";
    adminIdField.value = btn.dataset.id;
    usernameField.value = btn.dataset.username;
    passwordField.value = '';
    roleField.value = role;

    modalCreateBtn.style.display = 'none';
    modalEditBtn.style.display = '';
    pwdHint.style.display = 'none';

    campusField.value = campus;
    applyCampusRulesByRole();

    modal.classList.add('open');
}

function closeModal(){
    modal.classList.remove('open');
}

function submitModalForm(){
    if (adminIdField.value === '0' && passwordField.value.trim() === '') {
        alert("Password is required when creating an account.");
        return false;
    }
    return true;
}
</script>

</body>
</html>