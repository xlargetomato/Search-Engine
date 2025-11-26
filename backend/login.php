<?php
session_start();
include("sql.php");

$username = $_POST['username'];
$password = $_POST['password'];

// Check if the username exists
$query = "SELECT * FROM users WHERE username = ?";
$stmt = $MM->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    
    // Verify the password
    if (password_verify($password, $user['password'])) {
        $_SESSION['role'] = $user['role'];
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        echo "Login successful";
    } else {
        echo "Invalid password";
    }
} else {
    echo "Username not found";
}
?>
