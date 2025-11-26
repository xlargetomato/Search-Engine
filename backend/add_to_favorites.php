<?php
include("sql.php"); // Include your database connection

session_start();

// Assuming the user ID is stored in the session
$user_id = $_SESSION['user_id'] ?? null;

$post_id = $_POST['post_id']; // Item's data-id from AJAX
$action = $_POST['action']; // 'add' or 'remove'

if ($user_id === null) {
    echo "User not logged in";
    exit();
}

if ($action === "add") {
    // Add to favorites
    $query = "INSERT INTO user_favorites (user_id, post_id) VALUES (?, ?)";
} else if ($action === "remove") {
    // Remove from favorites
    $query = "DELETE FROM user_favorites WHERE user_id = ? AND post_id = ?";
}

$stmt = $MM->prepare($query);
$stmt->bind_param("ii", $user_id, $post_id);

if ($stmt->execute()) {
    echo "Success";
} else {
    echo "Error";
}

$stmt->close();
?>
