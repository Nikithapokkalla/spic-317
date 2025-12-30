<?php
header("Content-Type: application/json");

/* CORRECT DB PATH */
require_once __DIR__ . "/../../config/db.php";

/* READ JSON INPUT */
$data = json_decode(file_get_contents("php://input"), true);

/* GET & SANITIZE INPUTS */
$user_id = isset($data['user_id']) ? (int)$data['user_id'] : 0;
$start   = $data['period_start'] ?? '';
$length  = isset($data['cycle_length']) ? (int)$data['cycle_length'] : 0;

/* VALIDATION */
if ($user_id <= 0 || empty($start) || $length <= 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid or missing fields"
    ]);
    exit;
}

/* PREPARED STATEMENT (SAFE) */
$stmt = $conn->prepare(
    "INSERT INTO cycles (user_id, period_start, cycle_length)
     VALUES (?, ?, ?)"
);

$stmt->bind_param("isi", $user_id, $start, $length);

/* EXECUTE */
if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Cycle saved successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to save cycle"
    ]);
}

$stmt->close();
$conn->close();
