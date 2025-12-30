<?php
header("Content-Type: application/json");

// Enable CORS (frontend or Postman testing)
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
$requiredFields = ['user_id', 'symptoms', 'severity_levels'];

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

// Validate symptoms array
$irregularities = [];
$symptoms = $data['symptoms'];
$severityLevels = $data['severity_levels'];

if (!is_array($symptoms) || count($symptoms) == 0) {
    $irregularities[] = "Symptoms must be a non-empty array.";
} else {
    foreach ($symptoms as $index => $symptom) {
        if (!is_string($symptom) || empty(trim($symptom))) {
            $irregularities[] = "Symptom at index $index is invalid or empty.";
        }
    }
}

// Validate severity_levels array
if (!is_array($severityLevels) || count($severityLevels) !== count($symptoms)) {
    $irregularities[] = "severity_levels must be an array of same length as symptoms.";
} else {
    foreach ($severityLevels as $index => $level) {
        if (!is_numeric($level) || $level < 1 || $level > 5) { // Example: severity 1-5
            $irregularities[] = "Severity level at index $index ($level) is out of range (1-5).";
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
    // Optional: calculate triage priority based on severity
    $maxSeverity = max($severityLevels);
    $priority = $maxSeverity >= 4 ? "High" : ($maxSeverity >= 2 ? "Medium" : "Low");

    echo json_encode([
        "status" => "ok",
        "user_id" => $data['user_id'],
        "triage_priority" => $priority,
        "message" => "Triage assessment completed successfully."
    ]);
}
?>
