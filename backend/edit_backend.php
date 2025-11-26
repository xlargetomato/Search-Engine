<?php
include('sql.php');
error_reporting(1);
function detectLanguage($input) {
    // Arabic Unicode range: \x{0600} to \x{06FF}
    // The regular expression checks for any Arabic characters in the string
    if (preg_match('/[\x{0600}-\x{06FF}]/u', $input)) {
        return 'Arabic';
    }
    return 'English';
}

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(!empty($_POST['keyword']) AND !empty($_POST['id']) AND !empty($_POST['description'])){
    // Get the data from the POST request
    $id = $_POST['id'];  // The ID of the record to update
    $keyword = $_POST['keyword'];  // The new keyword
    $description = $_POST['description'];  // The new description
    $null = NULL;
    // Prepare the SQL query to update the record
    $stmt = $MM->prepare('UPDATE dict SET search_query_ar = ?, search_query_en = ?, description = ? WHERE id = ?');

    if(detectLanguage($keyword) == 'Arabic'){
    // Bind the parameters to the query
    $stmt->bind_param('sssi', $keyword, $null, $description,  $id);

    }else{
    $stmt->bind_param('sssi', $null, $keyword, $description, $id);
    }

    // Execute the query and check if it was successful
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Record updated successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update record']);
    }
}else{
    echo json_encode(['status' => 'error', 'message' => 'You have to enter both the keywork and the article.']);
}
}
