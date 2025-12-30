<?php
header("Content-Type: application/json");

require_once __DIR__ . "/../../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$user_id = isset($data['user_id']) ? (int)$data['user_id'] : 0;
$period_start = $data['period_start'] ?? '';
$cycle_length = isset($data['cycle_length']) ? (int)$data['cycle_length'] : 0;

if ($user_id <= 0 || $period_start === '' || $cycle_length <= 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid input"
    ]);
    exit;
}

/* CALCULATIONS */
$ovulation_day = $cycle_length - 14;
$ovulation_date = date(
    "Y-m-d",
    strtotime($period_start . " +".$ovulation_day." days")
);

/* SIMPLE INSERT (NO PREPARE) */
$sql = "
INSERT INTO ovulation (user_id, period_start, cycle_length, ovulation_date)
VALUES ('$user_id', '$period_start', '$cycle_length', '$ovulation_date')
";

if ($conn->query($sql)) {
    echo json_encode([
        "status" => "success",
        "ovulation_day" => $ovulation_day,
        "ovulation_date" => $ovulation_date
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Insert failed",
        "sql_error" => $conn->error
    ]);
}

$conn->close();
