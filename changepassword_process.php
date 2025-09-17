<?php
session_start();
require_once "config.php";

// Redirect if not logged in
if (!isset($_SESSION["user_id"])) {
  header("Location: login.php");
  exit();
}

$change_password_error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $current_password = $_POST["current_password"];
    $new_password = $_POST["new_password"];
    $confirm_new_password = $_POST["confirm_new_password"];
    $user_id = $_SESSION["user_id"];

    // Basic validation
    if (empty($current_password) || empty($new_password) || empty($confirm_new_password)) {
        $change_password_error = "Please fill in all fields.";
    } elseif ($new_password !== $confirm_new_password) {
        $change_password_error = "New passwords do not match.";
    } elseif (strlen($new_password) < 6) {  // Example:  Minimum length
        $change_password_error = "New password must be at least 6 characters long.";
    } else {
        // Get the current hashed password from the database
        $sql_get_password = "SELECT password FROM users WHERE id = ?";
        $stmt_get_password = $conn->prepare($sql_get_password);
        $stmt_get_password->bind_param("i", $user_id); // "i" for integer (user ID)
        $stmt_get_password->execute();
        $stmt_get_password->store_result();
        $stmt_get_password->bind_result($hashed_password);

        if ($stmt_get_password->num_rows == 1) {
            $stmt_get_password->fetch();

            // Verify the current password
            if (password_verify($current_password, $hashed_password)) {
                // Hash the new password
                $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

                // Update the password in the database
                $sql_update = "UPDATE users SET password = ? WHERE id = ?";
                $stmt_update = $conn->prepare($sql_update);
                $stmt_update->bind_param("si", $new_hashed_password, $user_id);
                if ($stmt_update->execute()) {
                    // Password changed successfully
                    // Optionally, you could log the user out and redirect to login
                    header("Location: index.php"); // Or a success page
                    exit();
                } else {
                    $change_password_error = "Error updating password. Please try again.";
                }
                $stmt_update->close();
            } else {
                $change_password_error = "Incorrect current password.";
            }
        } else {
            $change_password_error = "User not found (this shouldn't happen).";  // Handle unexpected error
        }
        $stmt_get_password->close();
    }
}
?>
