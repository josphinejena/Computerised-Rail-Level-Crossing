<?php
header('Content-Type: application/json');

// Sample logic to control the boom gates.
// You'd replace this with the actual logic to interact with your ESP32 GPIO pins

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action === 'open') {
    // Code to open the boom gate
    // For example: digitalWrite(BOOM_GATE_PIN, HIGH);
    echo json_encode(["message" => "Boom gate is now open."]);
} elseif ($action === 'close') {
    // Code to close the boom gate
    // For example: digitalWrite(BOOM_GATE_PIN, LOW);
    echo json_encode(["message" => "Boom gate is now closed."]);
} else {
    echo json_encode(["message" => "Invalid action."]);
}
?>
