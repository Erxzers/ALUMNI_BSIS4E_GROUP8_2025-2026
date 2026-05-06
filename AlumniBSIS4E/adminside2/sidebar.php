<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "db_connect.php";

$role     = $_SESSION['admin_role'] ?? 'Administrator';
$username = $_SESSION['admin_username'] ?? 'Admin User';
$campus   = $_SESSION['admin_campus'] ?? 'Malolos';

/* ✅ ACCESS RULES */
$canSeeAll    = (strtolower(trim($campus)) === 'malolos');
$isResearcher = (strtolower(trim($role)) === 'researcher');

/* ✅ One-time unlock per login */
if (!isset($_SESSION['alumni_records_unlocked'])) {
    $_SESSION['alumni_records_unlocked'] = false;
}
if (!isset($_SESSION['manage_accounts_unlocked'])) {
    $_SESSION['manage_accounts_unlocked'] = false;
}

$pinError       = "";
$pinSuccess     = "";
$pinTarget      = "";
$openChangeForm = false;

/* ✅ GET CURRENT PIN HASH */
function getCurrentPinHash($mysqli) {
    $sql = "SELECT id, pin_hash FROM admin_security ORDER BY id DESC LIMIT 1";
    $result = $mysqli->query($sql);

    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }

    return null;
}

/* ✅ Verify PIN using admin_security */
if (isset($_POST['verify_section_pin'])) {

    $entered   = trim($_POST['security_pin'] ?? '');
    $pinTarget = trim($_POST['pin_target'] ?? '');

    if ($entered === "") {
        $pinError = "PIN is required.";
    } else {
        $securityRow = getCurrentPinHash($mysqli);

        if (!$securityRow || empty($securityRow['pin_hash'])) {
            $pinError = "Security PIN is not set yet.";
        } elseif (password_verify($entered, $securityRow['pin_hash'])) {

            if ($pinTarget === "alumni_records") {
                $_SESSION['alumni_records_unlocked'] = true;
                echo "<script>window.location.href='alumni_records.php';</script>";
                exit;
            }

            if ($pinTarget === "manage_accounts") {
                $_SESSION['manage_accounts_unlocked'] = true;
                echo "<script>window.location.href='create_admin.php';</script>";
                exit;
            }

            $pinError = "Invalid access request!";
        } else {
            $pinError = "Incorrect PIN!";
        }
    }
}

/* ✅ Change PIN inside popup */
if (isset($_POST['change_admin_password'])) {

    $openChangeForm   = true;
    $current_password = trim($_POST['current_password'] ?? '');
    $new_pin          = trim($_POST['new_password'] ?? '');
    $confirm_pin      = trim($_POST['confirm_password'] ?? '');
    $pinTarget        = trim($_POST['pin_target'] ?? '');

    if ($current_password === "" || $new_pin === "" || $confirm_pin === "") {
        $pinError = "All fields are required.";
    } else {
        $stmt = $mysqli->prepare("SELECT id, username, password, status FROM admin_accounts WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin  = $result->fetch_assoc();
        $stmt->close();

        if (!$admin) {
            $pinError = "Admin account not found!";
        } elseif (strtolower(trim($admin['status'])) !== 'active') {
            $pinError = "This admin account is inactive!";
        } elseif ($current_password !== $admin['password']) {
            $pinError = "Current admin password is incorrect.";
        } elseif (!preg_match('/^[0-9]+$/', $new_pin)) {
            $pinError = "New PIN must contain numbers only.";
        } elseif (!preg_match('/^[0-9]+$/', $confirm_pin)) {
            $pinError = "Confirm PIN must contain numbers only.";
        } elseif ($new_pin !== $confirm_pin) {
            $pinError = "New PIN and confirm PIN do not match.";
        } elseif (strlen($new_pin) < 4) {
            $pinError = "New PIN must be at least 4 digits.";
        } elseif (strlen($new_pin) > 10) {
            $pinError = "New PIN must not exceed 10 digits.";
        } else {
            $pinHash = password_hash($new_pin, PASSWORD_DEFAULT);
            $securityRow = getCurrentPinHash($mysqli);

            if ($securityRow && !empty($securityRow['id'])) {
                $update = $mysqli->prepare("UPDATE admin_security SET pin_hash = ? WHERE id = ?");
                $update->bind_param("si", $pinHash, $securityRow['id']);

                if ($update->execute()) {
                    $pinSuccess = "PIN changed successfully. Please use your new PIN to unlock.";
                    $pinError = "";
                    $openChangeForm = false;
                } else {
                    $pinError = "Failed to update PIN.";
                }

                $update->close();
            } else {
                $insert = $mysqli->prepare("INSERT INTO admin_security (pin_hash) VALUES (?)");
                $insert->bind_param("s", $pinHash);

                if ($insert->execute()) {
                    $pinSuccess = "PIN created successfully. Please use your new PIN to unlock.";
                    $pinError = "";
                    $openChangeForm = false;
                } else {
                    $pinError = "Failed to save PIN.";
                }

                $insert->close();
            }
        }
    }
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<script>
// Prevent back after logout
history.pushState(null, null, location.href);
window.onpopstate = function () {
    history.go(1);
};
</script>

<style>
:root{
    --sb-width: 205px;
    --sb-gap: 16px;
    --sb-green-1:#1b5e20;
    --sb-green-2:#2e7d32;
    --sb-text:#edf7ee;
    --sb-line:rgba(255,255,255,0.12);

    --pin-primary:#1b5e20;
    --pin-primary-2:#2e7d32;
    --pin-bg:rgba(9, 20, 10, 0.58);
    --pin-card:#ffffff;
    --pin-text:#182018;
    --pin-muted:#6b766b;
    --pin-border:#dfe7df;
    --pin-shadow:0 24px 60px rgba(0,0,0,.22);
    --pin-radius:22px;
}

html, body{
    margin:0;
    padding:0;
    min-height:100%;
    font-family:"Segoe UI", Arial, sans-serif;
    background:#f4f6fb;
}

body{
    padding-left: calc(var(--sb-width) + var(--sb-gap));
    box-sizing: border-box;
}

/* ===== SIDEBAR ===== */
.sidebar{
    position: fixed;
    top: 0;
    left: 0;
    width: var(--sb-width);
    height: 100vh;
    background: linear-gradient(180deg, var(--sb-green-1), var(--sb-green-2));
    color: #fff;
    padding: 14px 10px;
    box-sizing: border-box;
    display: flex;
    flex-direction: column;
    z-index: 1000;
    overflow-y: auto;
    overflow-x: hidden;
    box-shadow: 8px 0 24px rgba(0,0,0,0.10);
    border-top-right-radius: 18px;
    border-bottom-right-radius: 18px;
}

.sidebar:hover{
    width: var(--sb-width);
}

/* ===== CONTENT / HEADER COMPATIBILITY ===== */
.content,
.main-content,
.page-content,
.wrapper,
.container,
.admin-header{
    box-sizing: border-box;
}

.content{
    margin-left: 0 !important;
    width: 100% !important;
}

.admin-header{
    margin-left: 0 !important;
}

/* ===== HEADER PROFILE ===== */
.sidebar-header{
    padding: 0 2px 12px;
    margin-bottom: 12px;
    border-bottom: 1px solid var(--sb-line);
}

.admin-profile{
    display:flex;
    align-items:center;
    gap:10px;
    background: rgba(255,255,255,0.10);
    padding:10px;
    border-radius:14px;
}

.admin-avatar-icon{
    width:42px;
    height:42px;
    border-radius:12px;
    background: rgba(255,255,255,0.92);
    display:flex;
    align-items:center;
    justify-content:center;
    color: var(--sb-green-1);
    font-size:18px;
    flex: 0 0 auto;
}

.admin-name{
    font-size:14px;
    font-weight:800;
    color:#fff;
    line-height:1.15;
    margin-bottom:4px;
}

.admin-role{
    display:inline-block;
    font-size:11px;
    padding:4px 9px;
    background: rgba(255,255,255,0.92);
    color: var(--sb-green-1);
    border-radius:999px;
    font-weight:800;
    line-height:1.1;
}

/* ===== MENU ===== */
.sidebar-menu,
.sidebar-bottom{
    list-style:none;
    margin:0;
    padding:0;
}

.sidebar-menu li,
.sidebar-bottom li{
    margin:0 0 8px 0;
}

.sidebar-menu li a,
.sidebar-bottom li a{
    display:flex;
    align-items:center;
    gap:10px;
    width:100%;
    min-height:52px;
    padding:10px 12px;
    box-sizing:border-box;
    text-decoration:none;
    color:var(--sb-text);
    border-radius:13px;
    border:1px solid rgba(255,255,255,0.08);
    background: transparent;
    font-size:14px;
    font-weight:600;
    line-height:1.2;
    transition: background .18s ease, border-color .18s ease, transform .18s ease;
}

.sidebar-menu li a .icon,
.sidebar-bottom li a .icon{
    width:38px;
    height:38px;
    border-radius:11px;
    display:flex;
    align-items:center;
    justify-content:center;
    background: rgba(255,255,255,0.12);
    box-shadow: inset 0 0 0 1px rgba(255,255,255,0.08);
    font-size:15px;
    flex:0 0 auto;
}

.sidebar-menu li a:hover,
.sidebar-bottom li a:hover{
    background: rgba(255,255,255,0.10);
    border-color: rgba(255,255,255,0.10);
    transform: translateX(2px);
}

.sidebar-bottom{
    margin-top:auto;
    padding-top:12px;
    border-top:1px solid var(--sb-line);
}

/* ===== PIN MODAL ===== */
#pinModal{
    position: fixed;
    inset: 0;
    display: none;
    justify-content: center;
    align-items: center;
    padding: 20px;
    background: var(--pin-bg);
    backdrop-filter: blur(7px);
    -webkit-backdrop-filter: blur(7px);
    z-index: 9999;
    box-sizing: border-box;
    animation: modalFade .22s ease;
}

.pin-modal-card{
    width: 100%;
    max-width: 460px;
    background: var(--pin-card);
    color: var(--pin-text);
    border-radius: var(--pin-radius);
    box-shadow: var(--pin-shadow);
    overflow: hidden;
    animation: cardPop .22s ease;
    border: 1px solid rgba(255,255,255,.65);
}

.pin-modal-top{
    position: relative;
    padding: 26px 26px 20px;
    background: linear-gradient(135deg, var(--pin-primary), var(--pin-primary-2));
    color: #fff;
}

.pin-modal-pattern{
    position: absolute;
    inset: 0;
    pointer-events: none;
    opacity: .12;
    background:
        radial-gradient(circle at 18% 20%, #fff 0 2px, transparent 3px),
        radial-gradient(circle at 78% 28%, #fff 0 2px, transparent 3px),
        radial-gradient(circle at 62% 72%, #fff 0 2px, transparent 3px),
        radial-gradient(circle at 24% 82%, #fff 0 2px, transparent 3px);
}

.pin-lock-badge{
    position: relative;
    z-index: 1;
    width: 58px;
    height: 58px;
    border-radius: 18px;
    background: rgba(255,255,255,.18);
    border: 1px solid rgba(255,255,255,.22);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin-bottom: 14px;
    box-shadow: inset 0 0 0 1px rgba(255,255,255,.08);
}

.pin-title{
    position: relative;
    z-index: 1;
    margin: 0;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: .2px;
}

.pin-subtitle{
    position: relative;
    z-index: 1;
    margin: 8px 0 0;
    font-size: 14px;
    line-height: 1.55;
    color: rgba(255,255,255,.90);
}

.pin-modal-body{
    padding: 24px 26px 26px;
}

.pin-error,
.pin-success{
    display:flex;
    align-items:center;
    gap:10px;
    margin: 0 0 16px;
    padding: 12px 14px;
    border-radius: 14px;
    font-size: 14px;
    font-weight: 700;
}

.pin-error{
    background: #fff3f3;
    border: 1px solid #f2c5c5;
    color: #b42318;
}

.pin-success{
    background: #eefaf0;
    border: 1px solid #cfe6d3;
    color: #1b5e20;
}

.pin-field{
    margin-bottom: 16px;
}

.pin-label{
    display:block;
    margin-bottom: 9px;
    font-size: 13px;
    font-weight: 700;
    color: #294029;
}

.pin-input-wrap{
    position: relative;
}

.pin-input-icon{
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #6f7d6f;
    font-size: 16px;
    pointer-events: none;
}

.pin-input{
    width: 100%;
    height: 54px;
    padding: 0 48px 0 46px;
    border-radius: 14px;
    border: 1px solid var(--pin-border);
    background: #fbfdfb;
    color: var(--pin-text);
    font-size: 16px;
    font-weight: 700;
    outline: none;
    box-sizing: border-box;
    transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
}

.pin-input.pin-code{
    font-size: 20px;
    letter-spacing: 4px;
    text-align: center;
}

.pin-input:focus{
    border-color: var(--pin-primary-2);
    background: #fff;
    box-shadow: 0 0 0 4px rgba(46,125,50,.14);
}

/* hide browser default password reveal icons */
input[type="password"]::-ms-reveal,
input[type="password"]::-ms-clear {
    display: none;
}

input[type="password"]::-webkit-credentials-auto-fill-button,
input[type="password"]::-webkit-contacts-auto-fill-button {
    display: none !important;
    visibility: hidden;
    pointer-events: none;
}

input::-ms-reveal,
input::-ms-clear {
    display: none;
}

.pin-toggle{
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    width: 34px;
    height: 34px;
    border: none;
    outline: none;
    background: transparent;
    color: #607060;
    border-radius: 10px;
    cursor: pointer;
    transition: background .18s ease, color .18s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.pin-toggle:hover{
    background: #eef4ee;
    color: var(--pin-primary);
}

.pin-help{
    margin-top: 10px;
    font-size: 12px;
    line-height: 1.5;
    color: var(--pin-muted);
    text-align: center;
}

.pin-actions{
    display: flex;
    gap: 12px;
    margin-top: 22px;
    flex-wrap: wrap;
}

.pin-btn{
    flex: 1;
    min-width: 130px;
    height: 50px;
    border: none;
    border-radius: 14px;
    font-size: 14px;
    font-weight: 800;
    cursor: pointer;
    transition: transform .18s ease, box-shadow .18s ease, opacity .18s ease;
}

.pin-btn:hover{
    transform: translateY(-1px);
}

.pin-btn-primary{
    background: linear-gradient(135deg, var(--pin-primary), var(--pin-primary-2));
    color: #fff;
    box-shadow: 0 12px 24px rgba(27,94,32,.20);
}

.pin-btn-secondary{
    background: #f1f5f1;
    color: #2c3b2c;
    border: 1px solid #dbe5db;
}

.pin-btn-light{
    background: #edf4ee;
    color: #1b5e20;
    border: 1px solid #d7e3d8;
}

.pin-btn:active{
    transform: translateY(0);
}

.pin-modal-close{
    position: absolute;
    top: 14px;
    right: 14px;
    width: 38px;
    height: 38px;
    border: none;
    border-radius: 12px;
    background: rgba(255,255,255,.14);
    color: #fff;
    cursor: pointer;
    font-size: 15px;
    transition: background .18s ease, transform .18s ease;
    z-index: 2;
}

.pin-modal-close:hover{
    background: rgba(255,255,255,.22);
    transform: rotate(90deg);
}

.pin-access-note{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    margin-top: 16px;
    font-size: 12px;
    color: var(--pin-muted);
    text-align: center;
}

.hidden-form{
    display:none;
}

.visible-form{
    display:block;
}

@keyframes modalFade{
    from{ opacity:0; }
    to{ opacity:1; }
}

@keyframes cardPop{
    from{
        opacity:0;
        transform: translateY(12px) scale(.98);
    }
    to{
        opacity:1;
        transform: translateY(0) scale(1);
    }
}

/* ===== RESPONSIVE ===== */
@media (max-width: 991px){
    :root{
        --sb-width: 190px;
        --sb-gap: 12px;
    }
}

@media (max-width: 768px){
    :root{
        --sb-width: 176px;
        --sb-gap: 10px;
    }

    .sidebar{
        padding:12px 8px;
    }

    .sidebar-menu li a,
    .sidebar-bottom li a{
        min-height:48px;
        padding:9px 10px;
        font-size:13px;
    }

    .sidebar-menu li a .icon,
    .sidebar-bottom li a .icon{
        width:34px;
        height:34px;
        font-size:14px;
    }

    .admin-name{
        font-size:13px;
    }

    .admin-role{
        font-size:10px;
    }

    .pin-modal-card{
        max-width: 100%;
        border-radius: 18px;
    }

    .pin-modal-top{
        padding: 22px 18px 18px;
    }

    .pin-modal-body{
        padding: 18px 18px 20px;
    }

    .pin-title{
        font-size: 21px;
    }

    .pin-subtitle{
        font-size: 13px;
    }

    .pin-actions{
        flex-direction: column;
    }

    .pin-input.pin-code{
        font-size: 18px;
        letter-spacing: 3px;
    }
}
</style>

<nav class="sidebar">
    <div class="sidebar-header">
        <div class="admin-profile">
            <div class="admin-avatar-icon">
                <i class="fas fa-user-shield"></i>
            </div>

            <div>
                <div class="admin-name"><?= htmlspecialchars($username); ?></div>
                <div class="admin-role"><?= htmlspecialchars($role); ?></div>
            </div>
        </div>
    </div>

    <ul class="sidebar-menu">

        <li>
            <a href="index.php">
                <i class="fas fa-chart-pie icon"></i> Dashboard
            </a>
        </li>

        <?php if (!$isResearcher): ?>
            <li>
                <a href="alumni_accounts.php">
                    <i class="fas fa-users icon"></i> Alumni Accounts
                </a>
            </li>
        <?php endif; ?>

        <?php if ($canSeeAll && !$isResearcher): ?>
            <li>
                <?php if (!empty($_SESSION['alumni_records_unlocked'])): ?>
                    <a href="alumni_records.php">
                        <i class="fas fa-book icon"></i> Alumni Records
                    </a>
                <?php else: ?>
                    <a href="#" onclick="openPin('alumni_records'); return false;">
                        <i class="fas fa-book icon"></i> Alumni Records
                    </a>
                <?php endif; ?>
            </li>

            <li>
                <?php if (!empty($_SESSION['manage_accounts_unlocked'])): ?>
                    <a href="create_admin.php">
                        <i class="fas fa-user-shield icon"></i> Manage Accounts
                    </a>
                <?php else: ?>
                    <a href="#" onclick="openPin('manage_accounts'); return false;">
                        <i class="fas fa-user-shield icon"></i> Manage Accounts
                    </a>
                <?php endif; ?>
            </li>
        <?php endif; ?>
    </ul>

    <ul class="sidebar-bottom">
        <li>
            <a href="logout.php" onclick="return confirm('Are you sure you want to logout?');">
                <i class="fas fa-sign-out-alt icon"></i> Logout
            </a>
        </li>
    </ul>
</nav>

<div id="pinModal" aria-hidden="true">
    <div class="pin-modal-card" role="dialog" aria-modal="true" aria-labelledby="pinModalTitle">

        <div class="pin-modal-top">
            <div class="pin-modal-pattern"></div>

            <button type="button" class="pin-modal-close" onclick="closePin()" aria-label="Close PIN modal">
                <i class="fas fa-times"></i>
            </button>

            <div class="pin-lock-badge">
                <i class="fas fa-lock"></i>
            </div>

            <h3 class="pin-title" id="pinModalTitle">Secure Access</h3>
            <p class="pin-subtitle" id="pinSubtitle">
                Enter your PIN to continue.
            </p>
        </div>

        <div class="pin-modal-body">

            <?php if (!empty($pinError)): ?>
                <div class="pin-error">
                    <i class="fas fa-circle-exclamation"></i>
                    <span><?= htmlspecialchars($pinError) ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($pinSuccess)): ?>
                <div class="pin-success">
                    <i class="fas fa-circle-check"></i>
                    <span><?= htmlspecialchars($pinSuccess) ?></span>
                </div>
            <?php endif; ?>

            <div id="unlockSection" class="<?= $openChangeForm ? 'hidden-form' : 'visible-form'; ?>">
                <form method="POST" style="margin:0;" autocomplete="off">
                    <input type="hidden" name="pin_target" id="pinTarget" value="<?= htmlspecialchars($pinTarget); ?>">

                    <div class="pin-field">
                        <label for="pinInput" class="pin-label">Security PIN</label>

                        <div class="pin-input-wrap">
                            <span class="pin-input-icon">
                                <i class="fas fa-key"></i>
                            </span>

                            <input type="password"
                                   name="security_pin"
                                   id="pinInput"
                                   class="pin-input pin-code"
                                   placeholder="••••"
                                   maxlength="10"
                                   inputmode="numeric"
                                   required>

                            <button type="button" class="pin-toggle" onclick="toggleField('pinInput','pinEyeIcon')" aria-label="Show or hide PIN">
                                <i class="fas fa-eye" id="pinEyeIcon"></i>
                            </button>
                        </div>

                        <div class="pin-help" id="pinHelp">
                            Only authorized administrators can continue.
                        </div>
                    </div>

                    <div class="pin-actions">
                        <button type="submit" name="verify_section_pin" class="pin-btn pin-btn-primary">
                            <i class="fas fa-unlock-alt"></i> Unlock
                        </button>

                        <button type="button" onclick="showChangePasswordForm()" class="pin-btn pin-btn-light">
                            <i class="fas fa-key"></i> Change PIN
                        </button>

                        <button type="button" onclick="closePin()" class="pin-btn pin-btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </button>
                    </div>
                </form>
            </div>

            <div id="changePasswordSection" class="<?= $openChangeForm ? 'visible-form' : 'hidden-form'; ?>">
                <form method="POST" style="margin:0;" autocomplete="off">
                    <input type="hidden" name="pin_target" id="changePinTarget" value="<?= htmlspecialchars($pinTarget); ?>">

                    <div class="pin-field">
                        <label for="currentPassword" class="pin-label">Current Admin Password</label>
                        <div class="pin-input-wrap">
                            <span class="pin-input-icon"><i class="fas fa-lock"></i></span>
                            <input type="password" name="current_password" id="currentPassword" class="pin-input" maxlength="50" required>
                            <button type="button" class="pin-toggle" onclick="toggleField('currentPassword','eye1')" aria-label="Show or hide current admin password">
                                <i class="fas fa-eye" id="eye1"></i>
                            </button>
                        </div>
                    </div>

                    <div class="pin-field">
                        <label for="newPassword" class="pin-label">New PIN</label>
                        <div class="pin-input-wrap">
                            <span class="pin-input-icon"><i class="fas fa-hashtag"></i></span>
                            <input type="password" name="new_password" id="newPassword" class="pin-input" maxlength="10" inputmode="numeric" pattern="[0-9]*" required>
                            <button type="button" class="pin-toggle" onclick="toggleField('newPassword','eye2')" aria-label="Show or hide new pin">
                                <i class="fas fa-eye" id="eye2"></i>
                            </button>
                        </div>
                    </div>

                    <div class="pin-field">
                        <label for="confirmPassword" class="pin-label">Confirm PIN</label>
                        <div class="pin-input-wrap">
                            <span class="pin-input-icon"><i class="fas fa-hashtag"></i></span>
                            <input type="password" name="confirm_password" id="confirmPassword" class="pin-input" maxlength="10" inputmode="numeric" pattern="[0-9]*" required>
                            <button type="button" class="pin-toggle" onclick="toggleField('confirmPassword','eye3')" aria-label="Show or hide confirm pin">
                                <i class="fas fa-eye" id="eye3"></i>
                            </button>
                        </div>
                    </div>

                    <div class="pin-help">
                        PIN must be 4 to 10 digits only.
                    </div>

                    <div class="pin-actions">
                        <button type="submit" name="change_admin_password" class="pin-btn pin-btn-primary">
                            <i class="fas fa-save"></i> Update PIN
                        </button>

                        <button type="button" onclick="showUnlockForm()" class="pin-btn pin-btn-light">
                            <i class="fas fa-arrow-left"></i> Back
                        </button>

                        <button type="button" onclick="closePin()" class="pin-btn pin-btn-secondary">
                            <i class="fas fa-times"></i> Close
                        </button>
                    </div>
                </form>
            </div>

            <div class="pin-access-note">
                <i class="fas fa-shield-halved"></i>
                <span id="pinAccessNote">Protected admin section</span>
            </div>
        </div>
    </div>
</div>

<script>
function openPin(target){
    const modal = document.getElementById("pinModal");
    const targetInput = document.getElementById("pinTarget");
    const changeTargetInput = document.getElementById("changePinTarget");
    const subtitle = document.getElementById("pinSubtitle");
    const help = document.getElementById("pinHelp");
    const note = document.getElementById("pinAccessNote");

    showUnlockForm();

    targetInput.value = target || "";
    if (changeTargetInput) {
        changeTargetInput.value = target || "";
    }

    if(target === "alumni_records"){
        subtitle.textContent = "Enter your PIN to unlock Alumni Records.";
        help.textContent = "Only authorized administrators can continue to Alumni Records.";
        note.textContent = "Protected Alumni Records section";
    } else if(target === "manage_accounts"){
        subtitle.textContent = "Enter your PIN to unlock Manage Accounts.";
        help.textContent = "Only authorized administrators can continue to Manage Accounts.";
        note.textContent = "Protected Manage Accounts section";
    } else {
        subtitle.textContent = "Enter your PIN to continue.";
        help.textContent = "Only authorized administrators can continue.";
        note.textContent = "Protected admin section";
    }

    modal.style.display = "flex";
    modal.setAttribute("aria-hidden", "false");

    setTimeout(() => {
        const i = document.getElementById("pinInput");
        if(i) i.focus();
    }, 0);
}

function closePin(){
    const modal = document.getElementById("pinModal");
    modal.style.display = "none";
    modal.setAttribute("aria-hidden", "true");

    const forms = document.querySelectorAll('#pinModal input[type="password"], #pinModal input[type="text"]');
    forms.forEach(function(input){
        if (input.id === 'pinInput' || input.id === 'currentPassword' || input.id === 'newPassword' || input.id === 'confirmPassword') {
            input.value = "";
            input.type = "password";
        }
    });

    const eyes = ['pinEyeIcon', 'eye1', 'eye2', 'eye3'];
    eyes.forEach(function(id){
        const eye = document.getElementById(id);
        if (eye) {
            eye.className = "fas fa-eye";
        }
    });

    showUnlockForm();
}

function showChangePasswordForm(){
    document.getElementById("unlockSection").className = "hidden-form";
    document.getElementById("changePasswordSection").className = "visible-form";
    document.getElementById("pinSubtitle").textContent = "Change your security PIN here.";
    document.getElementById("pinAccessNote").textContent = "Admin PIN settings";

    setTimeout(() => {
        const i = document.getElementById("currentPassword");
        if(i) i.focus();
    }, 0);
}

function showUnlockForm(){
    document.getElementById("unlockSection").className = "visible-form";
    document.getElementById("changePasswordSection").className = "hidden-form";

    const target = document.getElementById("pinTarget").value;
    const subtitle = document.getElementById("pinSubtitle");
    const help = document.getElementById("pinHelp");
    const note = document.getElementById("pinAccessNote");

    if(target === "alumni_records"){
        subtitle.textContent = "Enter your PIN to unlock Alumni Records.";
        help.textContent = "Only authorized administrators can continue to Alumni Records.";
        note.textContent = "Protected Alumni Records section";
    } else if(target === "manage_accounts"){
        subtitle.textContent = "Enter your PIN to unlock Manage Accounts.";
        help.textContent = "Only authorized administrators can continue to Manage Accounts.";
        note.textContent = "Protected Manage Accounts section";
    } else {
        subtitle.textContent = "Enter your PIN to continue.";
        help.textContent = "Only authorized administrators can continue.";
        note.textContent = "Protected admin section";
    }
}

function toggleField(inputId, eyeId){
    const input = document.getElementById(inputId);
    const eye = document.getElementById(eyeId);

    if(!input || !eye) return;

    if(input.type === "password"){
        input.type = "text";
        eye.className = "fas fa-eye-slash";
    } else {
        input.type = "password";
        eye.className = "fas fa-eye";
    }
}

function allowDigitsOnly(inputId){
    const input = document.getElementById(inputId);
    if (!input) return;

    input.addEventListener('input', function(){
        this.value = this.value.replace(/[^0-9]/g, '');
    });
}

window.addEventListener("click", function(e){
    const modal = document.getElementById("pinModal");
    if(e.target === modal){
        closePin();
    }
});

window.addEventListener("keydown", function(e){
    const modal = document.getElementById("pinModal");
    if(e.key === "Escape" && modal.style.display === "flex"){
        closePin();
    }
});

allowDigitsOnly('pinInput');
allowDigitsOnly('newPassword');
allowDigitsOnly('confirmPassword');

<?php if (!empty($pinError) && $openChangeForm): ?>
document.getElementById("pinModal").style.display = "flex";
document.getElementById("pinModal").setAttribute("aria-hidden", "false");
showChangePasswordForm();
<?php elseif (!empty($pinSuccess)): ?>
document.getElementById("pinModal").style.display = "flex";
document.getElementById("pinModal").setAttribute("aria-hidden", "false");
showUnlockForm();
<?php elseif (!empty($pinError)): ?>
openPin('<?= htmlspecialchars($pinTarget, ENT_QUOTES); ?>');
<?php endif; ?>
</script>