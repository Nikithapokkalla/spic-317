<?php
// Return JSON response
header("Content-Type: application/json");

// Start session (if using session authentication)
session_start();

// Check if user session exists
if (isset($_SESSION['user_id'])) {
    // Unset all session variables
    session_unset();

    // Destroy the session
    session_destroy();

    echo json_encode([
        "status" => "success",
        "message" => "Logged out successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "No active session found"
    ]);
}
?>
