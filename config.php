<?php
// Database configuration (Replace with your actual credentials)
$db_host = "localhost";  // Or your database server address
$db_user = "root";
$db_pass = "";
$db_name = "railway_control_db"; // The database name

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Set character set (important for handling different character sets)
$conn->set_charset("utf8mb4"); // or 'utf8'

?>
