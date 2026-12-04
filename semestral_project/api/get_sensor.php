<?php
header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");

require_once __DIR__ . "/../includes/dbconn.php";

$result = $conn->query(
    "SELECT id, temperature, humidity, rain_status, created_at
     FROM sensor_readings
     ORDER BY id DESC
     LIMIT 1"
);

if (!$result) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Could not retrieve sensor data"]);
    exit;
}

$row = $result->fetch_assoc();

if (!$row) {
    echo json_encode(["success" => true, "data" => null]);
} else {
    echo json_encode(["success" => true, "data" => $row]);
}

$conn->close();
