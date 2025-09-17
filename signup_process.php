<?php
require_once "config.php";

$signup_error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    $email = $_POST["email"]; // Get the email from the form

    // Basic input validation
    if (empty($username) || empty($password) || empty($confirm_password)) {
        $signup_error = "Please fill in all required fields.";
    } elseif ($password !== $confirm_password) {
        $signup_error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $signup_error = "Password must be at least 6 characters long.";
    } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $signup_error = "Invalid email format.";
    } else {
        // Check if username or email already exists
        $sql_check = "SELECT id FROM users WHERE username = ? OR email = ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("ss", $username, $email); // Check both username and email
        $stmt_check->execute();
        $stmt_check->store_result();

        if ($stmt_check->num_rows > 0) {
            $signup_error = "Username or email already exists. Please choose another.";
        } else {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Prepare and execute the SQL query to insert the new user
            $sql_insert = "INSERT INTO users (username, password, email) VALUES (?, ?, ?)"; // Add email
            $stmt_insert = $conn->prepare($sql_insert);
            $stmt_insert->bind_param("sss", $username, $hashed_password, $email); // Add email to the bind_param
            if ($stmt_insert->execute()) {
                // Registration successful, redirect
                header("Location: login.php");
                exit();
            } else {
                $signup_error = "Error creating user. Please try again later.";
                error_log("Signup error: " . $stmt_insert->error);
            }
            $stmt_insert->close();
        }
        $stmt_check->close();
    }
}
?>
