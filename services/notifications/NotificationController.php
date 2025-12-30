<?php
header("Content-Type: application/json");

// Enable CORS for frontend or Postman
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// Get raw POST data
$input = file_get_contents("php://input");

// Decode JSON input
$data = json_decode($input, true);

// Validate JSON
if (!$data) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid JSON input"
    ]);
    exit;
}

// Required fields
$requiredFields = ['user_id', 'notification_type', 'message'];

// Check for missing fields
$missingFields = [];
foreach ($requiredFields as $field) {
    if (!isset($data[$field])) {
        $missingFields[] = $field;
    }
}

if (count($missingFields) > 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Missing required fields: " . implode(", ", $missingFields)
    ]);
    exit;
}

// Validate notification_type
$validTypes = ['info', 'warning', 'critical'];
$type = strtolower($data['notification_type']);
if (!in_array($type, $validTypes)) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid notification_type. Must be one of: " . implode(", ", $validTypes)
    ]);
    exit;
}

// Validate message
$message = trim($data['message']);
if (empty($message)) {
    echo json_encode([
        "status" => "error",
        "message" => "Notification message cannot be empty."
    ]);
    exit;
}

// Response
echo json_encode([
    "status" => "ok",
    "user_id" => $data['user_id'],
    "notification_type" => $type,
    "message" => $message,
    "timestamp" => date("Y-m-d H:i:s")
]);
?>
