<?php
session_start();
require "db_connect.php";

date_default_timezone_set('Asia/Manila');

if (!isset($_SESSION['user_id'])) {
    echo "not_logged_in";
    exit;
}

$user_id  = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
$group_id = isset($_POST['group_id']) ? intval($_POST['group_id']) : 0;
$message  = isset($_POST['message']) ? trim($_POST['message']) : "";

if ($message === "") {
    echo "empty";
    exit;
}

/* ------------------------------
   SLOW MODE SETTINGS
------------------------------ */
$slowModeSeconds = 10;

/* ------------------------------
   NORMALIZE MESSAGE
------------------------------ */
function normalizeMessage($text) {
    $text = strtolower($text);

    $map = [
        '@' => 'a',
        '4' => 'a',
        '3' => 'e',
        '1' => 'i',
        '!' => 'i',
        '0' => 'o',
        '$' => 's',
        '5' => 's',
        '7' => 't'
    ];

    $text = strtr($text, $map);

    // remove symbols but keep spaces first
    $text = preg_replace('/[^a-z0-9\s]/i', '', $text);

    // collapse repeated letters: gaaago -> gago
    $text = preg_replace('/(.)\1{2,}/', '$1', $text);

    // collapse spaces
    $text = preg_replace('/\s+/', ' ', $text);

    return trim($text);
}

/* ------------------------------
   LOCAL FILTER
------------------------------ */
function applyLocalFilter($message) {
    $normalized = normalizeMessage($message);
    $compact    = str_replace(' ', '', $normalized);

    // severe words = reject
    $severeWords = [
        'putangina',
        'putanginamo',
        'tangina',
        'gago',
        'bobo',
        'ulol',
        'tarantado',
        'pakyu',
        'fuckyou',
        'motherfucker',
        'nigger',
        'bitch',
        'whore',
        'slut'
    ];

    // mild words = mask
    $mildWords = [
        'shit',
        'damn',
        'ass',
        'stupid',
        'idiot',
        'bwisit',
        'letse'
    ];

    foreach ($severeWords as $word) {
        $check = str_replace(' ', '', normalizeMessage($word));

        if ($check !== '' && strpos($compact, $check) !== false) {
            return [
                "ok" => false,
                "reason" => "inappropriate"
            ];
        }
    }

    $cleanMessage = $message;

    foreach ($mildWords as $word) {
        $pattern = '/\b' . preg_quote($word, '/') . '\b/i';
        $cleanMessage = preg_replace_callback($pattern, function($matches) {
            return str_repeat('*', strlen($matches[0]));
        }, $cleanMessage);
    }

    return [
        "ok" => true,
        "message" => $cleanMessage
    ];
}

/* ------------------------------
   OPENAI MODERATION
------------------------------ */
function moderateMessageAI($text) {

    // IMPORTANT:
    // Revoke the exposed key you pasted earlier and replace this
    // with a new key stored securely.
    $apiKey = "PASTE_YOUR_NEW_OPENAI_KEY_HERE";

    if ($apiKey === "" || $apiKey === "PASTE_YOUR_NEW_OPENAI_KEY_HERE") {
        return [
            "ok" => false,
            "reason" => "moderation_not_configured"
        ];
    }

    $payload = [
        "model" => "omni-moderation-latest",
        "input" => $text
    ];

    $ch = curl_init("https://api.openai.com/v1/moderations");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "Authorization: Bearer " . $apiKey
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);

    curl_close($ch);

    if ($response === false) {
        return [
            "ok" => false,
            "reason" => "curl_failed: " . $curlErr
        ];
    }

    if ($httpCode !== 200) {
        return [
            "ok" => false,
            "reason" => "http_" . $httpCode,
            "raw" => $response
        ];
    }

    $data = json_decode($response, true);

    if (!isset($data["results"][0])) {
        return [
            "ok" => false,
            "reason" => "invalid_response"
        ];
    }

    if (!empty($data["results"][0]["flagged"])) {
        return [
            "ok" => false,
            "reason" => "inappropriate"
        ];
    }

    return [
        "ok" => true
    ];
}

/* ------------------------------
   STEP 0: SLOW MODE CHECK
   One user per group cooldown
------------------------------ */
$checkSlow = $mysqli->prepare("
    SELECT created_at
    FROM group_messages
    WHERE user_id = ? AND group_id = ?
    ORDER BY id DESC
    LIMIT 1
");

if (!$checkSlow) {
    echo "db_error";
    exit;
}

$checkSlow->bind_param("ii", $user_id, $group_id);
$checkSlow->execute();
$slowResult = $checkSlow->get_result();

if ($row = $slowResult->fetch_assoc()) {
    $lastSent  = strtotime($row['created_at']);
    $now       = time();
    $elapsed   = $now - $lastSent;

    if ($elapsed < $slowModeSeconds) {
        $remaining = $slowModeSeconds - $elapsed;
        echo "slowmode_" . $remaining;
        exit;
    }
}

$checkSlow->close();

/* ------------------------------
   STEP 1: LOCAL FILTER FIRST
------------------------------ */
$localCheck = applyLocalFilter($message);

if (!$localCheck["ok"]) {
    echo "inappropriate";
    exit;
}

$cleanMessage = $localCheck["message"];

/* ------------------------------
   STEP 2: AI MODERATION SECOND
   If AI fails / 429, fallback to local result
------------------------------ */
$normalizedMessage = normalizeMessage($cleanMessage);
$aiCheck = moderateMessageAI($normalizedMessage);

if (!$aiCheck["ok"]) {
    // block only if AI explicitly says inappropriate
    if ($aiCheck["reason"] === "inappropriate") {
        echo "inappropriate";
        exit;
    }

    // fallback on 429 / curl / config / other API errors
    // continue saving clean local-filtered message
}

/* ------------------------------
   SAVE MESSAGE
------------------------------ */
$created_at = date("Y-m-d H:i:s");
$imagePath  = null;

$sql = "INSERT INTO group_messages (group_id, user_id, message, image, created_at)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $mysqli->prepare($sql);

if (!$stmt) {
    echo "db_error";
    exit;
}

$stmt->bind_param("iisss", $group_id, $user_id, $cleanMessage, $imagePath, $created_at);

echo $stmt->execute() ? "success" : "db_error";

$stmt->close();
$mysqli->close();
?>