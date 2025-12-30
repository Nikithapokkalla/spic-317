<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../../config/db.php";

$userId = $_GET['user_id'] ?? null;

if (!$userId) {
    echo json_encode([
        "status" => "error",
        "message" => "User ID required"
    ]);
    exit;
}

$stmt = $conn->prepare(
    "SELECT id, name, email, age, gender, role, created_at
     FROM users WHERE id = ?"
);
$stmt->bind_param("i", $userId);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    echo json_encode([
        "status" => "success",
        "profile" => $user
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "User not found"
    ]);
}
