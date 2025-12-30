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
$requiredFields = ['user_id', 'request_type', 'details'];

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

// Validate details based on request_type
$irregularities = [];

$requestType = strtolower($data['request_type']);
$details = $data['details'];

if (!is_array($details) || count($details) == 0) {
    $irregularities[] = "Details must be a non-empty array.";
} else {
    foreach ($details as $index => $item) {
        if ($requestType === 'symptom') {
            if (!is_string($item) || empty(trim($item))) {
                $irregularities[] = "Symptom at index $index is invalid or empty.";
            }
        } elseif ($requestType === 'diagnostic') {
            if (!isset($item['name']) || !isset($item['value'])) {
                $irregularities[] = "Diagnostic at index $index is missing 'name' or 'value'.";
            } elseif (!is_string($item['name']) || empty(trim($item['name']))) {
                $irregularities[] = "Diagnostic name at index $index is invalid.";
            } elseif (!is_numeric($item['value'])) {
                $irregularities[] = "Diagnostic value at index $index is not numeric.";
            }
        } elseif ($requestType === 'report') {
            if (!isset($item['section']) || !isset($item['value'])) {
                $irregularities[] = "Report item at index $index is missing 'section' or 'value'.";
            } elseif (!is_string($item['section']) || empty(trim($item['section']))) {
                $irregularities[] = "Report section at index $index is invalid.";
            } elseif (!is_string($item['value']) && !is_numeric($item['value'])) {
                $irregularities[] = "Report value at index $index must be string or number.";
            }
        } else {
            $irregularities[] = "Unknown request_type: " . $data['request_type'];
            break;
        }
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
        "message" => ucfirst($requestType) . " details are valid."
    ]);
}
?>
