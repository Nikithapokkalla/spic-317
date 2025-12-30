<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'] ?? '';
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';
$age = $data['age'] ?? null;
$gender = $data['gender'] ?? null;

if (!$name || !$email || !$password) {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
    exit;
}

$hashed = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO users (name, email, password, age, gender) VALUES (?, ?, ?, ?, ?)"
);
$stmt->bind_param("sssis", $name, $email, $hashed, $age, $gender);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    if ($conn->errno === 1062) {
        echo json_encode(["status" => "error", "message" => "Email already exists"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Registration failed"]);
    }
}
