<?php
session_start();
require "db_connect.php"; // $mysqli

if (isset($_GET['mode']) && $_GET['mode'] === 'json') {

    $sql = "
        SELECT 
            insights.*, 
            alumni_accounts.username, 
            user_profiles.name AS fullname,
            user_profiles.profile_pic
        FROM insights
        JOIN alumni_accounts 
            ON alumni_accounts.id = insights.user_id
        LEFT JOIN user_profiles
            ON user_profiles.username = alumni_accounts.username
        ORDER BY insights.posted_at DESC
    ";

    $result = $mysqli->query($sql);

    $data = [];
    while ($row = $result->fetch_assoc()) {

        $data[] = [
            "id" => $row["id"],
            "user_id" => $row["user_id"],
            "user" => $row["fullname"],
            "profile_pic" => ($row["profile_pic"] !== "" ? $row["profile_pic"] : "images/default.png"),
            "type" => $row["type"],
            "title" => $row["title"],
            "company" => $row["company"],
            "description" => $row["description"],
            "posted" => date("M d, Y", strtotime($row["posted_at"])),
            "image" => $row["image"]
        ];
    }

    header("Content-Type: application/json");
    echo json_encode($data);
    exit;
}

if (isset($_GET['mode']) && $_GET['mode'] === 'my_posts') {

    if (!isset($_SESSION['user_id'])) {
        header("Content-Type: application/json");
        echo json_encode([]);
        exit;
    }

    $user_id = $_SESSION['user_id'];

    $sql = "
        SELECT id, user_id, type, title, company, description, image, posted_at
        FROM insights
        WHERE user_id = ?
        ORDER BY posted_at DESC
    ";

    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            "id" => $row["id"],
            "user_id" => $row["user_id"],
            "type" => $row["type"],
            "title" => $row["title"],
            "company" => $row["company"],
            "description" => $row["description"],
            "image" => $row["image"],
            "posted" => date("M d, Y", strtotime($row["posted_at"]))
        ];
    }

    header("Content-Type: application/json");
    echo json_encode($data);
    exit;
}
?>