<?php
header("Content-Type: application/json");

// Enable CORS (optional, useful for testing in Postman or browsers)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// Get the raw POST data
$input = file_get_contents("php://input");

// Decode JSON input
$data = json_decode($input, true);

// Check if JSON is valid
if (!$data) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid JSON input"
    ]);
    exit;
}

// Example: Expecting fields: user_id, values (array)
if (!isset($data['user_id']) || !isset($data['values'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Missing required fields: user_id or values"
    ]);
    exit;
}

// Detect irregularities in 'values' array
$irregularities = [];
foreach ($data['values'] as $index => $value) {
    if (!is_numeric($value)) {
        $irregularities[] = "Value at index $index is not numeric.";
    } elseif ($value < 0 || $value > 100) { // Example threshold
        $irregularities[] = "Value at index $index ($value) is out of expected range (0-100).";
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
        "message" => "No irregularities found."
    ]);
}
?>
