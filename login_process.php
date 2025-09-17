<?php

require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Basic input validation (you should enhance this!)
    if (empty($username) || empty($password)) {
        $login_error = "Please enter both username and password.";
    } else {
        // Prepare and execute the SQL query
        $sql = "SELECT id, username, password FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result(); // Store results for row count
        $stmt->bind_result($user_id, $db_username, $db_password);

        if ($stmt->num_rows == 1) {
            $stmt->fetch();  // Fetch the result
            // Verify password using password_verify()
            if (password_verify($password, $db_password)) {
                // Password is correct, start a session
                $_SESSION["user_id"] = $user_id;
                $_SESSION["username"] = $db_username;  // Store username in session
                // Redirect to a protected page (e.g., index.php or dashboard.php)
                header("Location: index.php");
                exit();
            } else {
                $login_error = "Invalid username or password.";
            }
        } else {
            $login_error = "Invalid username or password.";
        }
        $stmt->close();
    }
}
?>
