<?php
include('sql.php');

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the ID of the record to delete from the POST request
    $id = $_POST['id'];

    // Prepare the SQL query to delete the record
    $stmt = $MM->prepare('DELETE FROM dict WHERE id = ?');

    // Bind the ID parameter
    $stmt->bind_param('i', $id);

    // Execute the query and check if it was successful
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Record deleted successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to delete record']);
    }
}
