<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../../config/db.php";

// Use an existing user for testing
$user_id = 1; // existing user in your table

// Get JSON input
$data = json_decode(file_get_contents("php://input"), true);
$action = $data['action'] ?? 'view'; // default action is 'view'

// -----------------------------
// VIEW user details
// -----------------------------
if ($action === 'view') {
    $stmt = $conn->prepare("SELECT id AS user_id, name, email, password, age, gender, role, created_at FROM users WHERE id = ?");
    if (!$stmt) {
        echo json_encode(["status"=>"error","message"=>"SQL prepare failed: ".$conn->error]);
        exit;
    }

    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if ($user) {
        echo json_encode(["status"=>"success","data"=>$user]);
    } else {
        echo json_encode(["status"=>"error","message"=>"User not found"]);
    }
}

// -----------------------------
// UPDATE user details
// -----------------------------
elseif ($action === 'update') {
    $name = $data['name'] ?? null;
    $email = $data['email'] ?? null;
    $password = $data['password'] ?? null;

    if (!$name && !$email && !$password) {
        echo json_encode(["status"=>"error","message"=>"Nothing to update"]);
        exit;
    }

    $fields = [];
    $types = '';
    $params = [];

    if ($name) { $fields[] = "name=?"; $types .= "s"; $params[] = $name; }
    if ($email) { $fields[] = "email=?"; $types .= "s"; $params[] = $email; }
    if ($password) { $fields[] = "password=?"; $types .= "s"; $params[] = $password; }

    $params[] = $user_id;
    $types .= "i";

    $sql = "UPDATE users SET ".implode(", ", $fields)." WHERE id=?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(["status"=>"error","message"=>"SQL prepare failed: ".$conn->error]);
        exit;
    }

    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $stmt->close();

    echo json_encode(["status"=>"success","message"=>"Settings updated successfully"]);
}

// -----------------------------
// INVALID action
// -----------------------------
else {
    echo json_encode(["status"=>"error","message"=>"Invalid action"]);
}

$conn->close();
?>
