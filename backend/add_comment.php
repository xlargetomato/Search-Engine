<?php
session_start();
include('sql.php');
if(isset($_SESSION['user_id'])){
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_id = $_POST['post_id'];
    $user_id = $_SESSION['user_id'];
    $comment = $_POST['comment'];

    if (!empty($post_id) && !empty($user_id) && !empty($comment)) {
        $stmt = $MM->prepare('INSERT INTO comments (post_id, user_id, comment_text) VALUES (?, ?, ?)');
        $stmt->bind_param('iss', $post_id, $user_id, $comment);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database error']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid data']);
    }
}
}else{
    echo json_encode(['status' => 'error', 'message' => 'You have to be signed in to comment']);
}