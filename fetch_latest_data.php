<?php
// Database configuration
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "railway_control_db";

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize response array
$response = [];

// Fetch the latest train speed
$trainLogQuery = "SELECT speed FROM train_logs ORDER BY id DESC LIMIT 1";
$trainLogResult = $conn->query($trainLogQuery);
$response['speed'] = $trainLogResult->fetch_assoc()['speed'] ?? 'No data';

// Fetch the latest gate status
$gateStatusQuery = "SELECT status FROM gate_status ORDER BY id DESC LIMIT 1";
$gateStatusResult = $conn->query($gateStatusQuery);
$response['gateStatus'] = $gateStatusResult->fetch_assoc()['status'] ?? 'No data';

// Fetch the latest LED status
$ledStatusQuery = "SELECT red_led, green_led FROM led_status ORDER BY id DESC LIMIT 1";
$ledStatusResult = $conn->query($ledStatusQuery);
$ledStatus = $ledStatusResult->fetch_assoc();
$response['redLED'] = $ledStatus['red_led'] ?? 'No data';
$response['greenLED'] = $ledStatus['green_led'] ?? 'No data';

// Fetch the latest buzzer status
$buzzerStatusQuery = "SELECT status FROM buzzer_status ORDER BY id DESC LIMIT 1";
$buzzerStatusResult = $conn->query($buzzerStatusQuery);
$response['buzzerState'] = $buzzerStatusResult->fetch_assoc()['status'] ?? 'No data';

$conn->close();

// Return the JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>
