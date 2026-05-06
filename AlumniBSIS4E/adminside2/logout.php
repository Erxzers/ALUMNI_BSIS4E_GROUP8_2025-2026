<?php
session_start();
require_once "db_connect.php";
require_once "activity_logger.php";

if (isset($_SESSION['admin_username'])) {
    log_admin_activity($mysqli, $_SESSION['admin_username'], "Logged out of the system");
}


if (isset($_SESSION['admin_id'])) {
    $adminId = $_SESSION['admin_id'];

    $stmt = $mysqli->prepare("UPDATE admin_accounts SET status = 'inactive' WHERE id = ?");
    $stmt->bind_param("i", $adminId);
    $stmt->execute();
    $stmt->close();
}


session_unset();
session_destroy();


header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");


echo "
<script>
    history.pushState(null, null, location.href);
    history.replaceState(null, null, 'https://alumnicapstone.com');
    window.location.href = 'https://alumnicapstone.com';
</script>
";
exit;
?>
