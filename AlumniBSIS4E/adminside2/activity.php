<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Create activity storage if not existing
if (!isset($_SESSION['activity_logs'])) {
    $_SESSION['activity_logs'] = [];
}

/**
 * Add a temporary activity log message
 * NOTE: This does NOT save to database.
 */
function add_activity($text) {
    $_SESSION['activity_logs'][] = [
        'text' => $text,
        'time' => date("Y-m-d H:i:s")
    ];
}

/**
 * Get all activity logs (most recent first)
 */
function get_activity_logs() {
    return array_reverse($_SESSION['activity_logs']);
}

/**
 * Clear activity logs (optional)
 */
function clear_activity_logs() {
    $_SESSION['activity_logs'] = [];
}
