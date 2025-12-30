<?php
header("Content-Type: application/json");

// Enable CORS (optional, useful for Postman or frontend testing)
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
$requiredFields = ['user_id', 'symptoms'];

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

// Example: Validate symptoms array
$irregularities = [];
foreach ($data['symptoms'] as $index => $symptom) {
    if (!is_string($symptom) || empty(trim($symptom))) {
        $irregularities[] = "Symptom at index $index is invalid or empty.";
    }
}

// Response
if (count($irregularities) > 0) {
    echo json_encode([
        "status" => "irregularities_found",
        "user_id" => $data['user_id'],
        "details" => $irregularities
    ]);
} else {
    echo json_encode([
        "status" => "ok",
        "user_id" => $data['user_id'],
        "message" => "All symptoms are valid."
    ]);
}
?>
