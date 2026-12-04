<?php
header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/../includes/dbconn.php";

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid JSON body"]);
    exit;
}

$temperature = filter_var($data["temperature"] ?? null, FILTER_VALIDATE_FLOAT);
$humidity = filter_var($data["humidity"] ?? null, FILTER_VALIDATE_FLOAT);
$rainStatus = strtoupper(trim((string)($data["rain_status"] ?? "")));

if ($temperature === false || $humidity === false ||
    !in_array($rainStatus, ["WET", "DRY"], true)) {
    http_response_code(422);
    echo json_encode([
        "success" => false,
        "message" => "Expected numeric temperature/humidity and rain_status WET or DRY"
    ]);
    exit;
}

if ($humidity < 0 || $humidity > 100 || $temperature < -40 || $temperature > 85) {
    http_response_code(422);
    echo json_encode(["success" => false, "message" => "Sensor values are outside expected limits"]);
    exit;
}

$stmt = $conn->prepare(
    "INSERT INTO sensor_readings (temperature, humidity, rain_status) VALUES (?, ?, ?)"
);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Could not prepare database query"]);
    exit;
}

$stmt->bind_param("dds", $temperature, $humidity, $rainStatus);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "id" => $stmt->insert_id]);
} else {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Could not save sensor reading"]);
}

$stmt->close();
$conn->close();
