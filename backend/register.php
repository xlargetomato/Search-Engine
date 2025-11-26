<?php
session_start();
include("sql.php"); // Include your database connection

$username = $_POST['username'];
$password = $_POST['password'];

// Hash the password for security
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

// Check if the username already exists
$query = "SELECT * FROM users WHERE username = ?";
$stmt = $MM->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "Username already exists";
} else {
    // Insert the new user
    $query = "INSERT INTO users (username, password, role) VALUES (?, ?, 'user')";
    $stmt = $MM->prepare($query);
    $stmt->bind_param("ss", $username, $hashed_password);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        // Get the ID of the newly inserted user
        $user_id = $MM->insert_id;

        // Set session variables
        $_SESSION['role'] = 'user';
        $_SESSION['username'] = $username;
        $_SESSION['user_id'] = $user_id; // Store the new user ID in the session

        echo "Registration successful";
    } else {
        echo "Registration failed";
    }

    $stmt->close();
}
?>
