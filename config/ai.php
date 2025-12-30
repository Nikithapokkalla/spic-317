<?php
header("Content-Type: application/json");
require_once "security.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["status"=>"error","message"=>"Invalid request method"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["status"=>"error","message"=>"Input data missing"]);
    exit;
}

// Dummy AI logic
echo json_encode([
    "status" => "success",
    "prediction" => "Normal reproductive health",
    "risk_level" => "Low",
    "recommendation" => "Maintain a healthy lifestyle and regular checkups"
]);
