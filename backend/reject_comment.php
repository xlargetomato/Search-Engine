<?php 
include('sql.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $comment_id = $_POST['id'];

    $stmt = $MM->prepare('UPDATE comments SET status = "rejected" WHERE id = ?');
    $stmt->bind_param('i', $comment_id);
    $stmt->execute();
}