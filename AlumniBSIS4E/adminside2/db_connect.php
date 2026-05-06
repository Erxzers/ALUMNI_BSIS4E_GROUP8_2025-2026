<?php
$host = "localhost";
$user = "u759721780_alumnicaps";
$pass = "@Group8e"; 
$dbname = "u759721780_alumni_system";

$mysqli = new mysqli($host, $user, $pass, $dbname);

if ($mysqli->connect_errno) {
    die("Database connection failed: " . $mysqli->connect_error);
}

$mysqli->set_charset("utf8mb4");
?>
