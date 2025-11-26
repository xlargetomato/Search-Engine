<?php
include('sql.php');  // Include your database connection file
error_reporting(1);
// Define the status to filter comments, e.g., 'approved'
$status = 'pending';

// Write the SQL query to join comments with users and dict (articles)
$query = "
    SELECT
        comments.id AS comment_id,  -- Comment ID from comments table
        comments.comment_text,  -- The comment text
        comments.created_at AS comment_created_at,  -- The comment's creation time
        users.username,  -- User's username from users table
        dict.search_query_ar,  -- Article's Arabic keyword from dict table
        dict.search_query_en  -- Article's English keyword from dict table
    FROM
        comments
    INNER JOIN
        users
    ON
        comments.user_id = users.id  -- Match comments with their user
    INNER JOIN
        dict
    ON
        comments.post_id = dict.id  -- Match comments with their corresponding article
    WHERE
        comments.status = ?  -- Filter comments based on their status
    ORDER BY
        comments.created_at DESC  -- Order by the creation time
";

// Prepare and execute the SQL statement
$stmt = $MM->prepare($query);
$stmt->bind_param('s', $status);  // Bind the status parameter
$stmt->execute();

// Fetch the result
$result = $stmt->get_result();
$num = 0;
// Loop through the results
while ($row = $result->fetch_assoc()) {
    // Example: Get information from the fetched row
    $comment_id = $row['comment_id'];
    $comment_text = $row['comment_text'];
    $comment_created_at = $row['comment_created_at'];
    $username = $row['username'];
    $search_query_ar = $row['search_query_ar'];
    $search_query_en = $row['search_query_en'];

    ?>
    <div class="comment">
        <div class="content">
                <strong>Article:</strong> <?=($search_query_ar.$search_query_en)?><br>
                <strong>User:</strong> <?=$username?><br>
                <strong>Comment:</strong> <?=$comment_text?><br>
                <strong>Date:</strong> <?=$comment_created_at?>
            </div>
            <div class="actions">
                <button onclick="approveComment(<?=$comment_id?>)" style="    padding: 3px;
    background: #8bedaa;
    border-radius: 5px;" >Approve</button>
                <button onclick="rejectComment(<?=$comment_id?>)" style="    padding: 3px;
    background: #ff9393;
    border-radius: 5px;">Decline</button>
            </div>
        </div>
    <?php
    $num++;
}
if($num == 0){
    ?><BR>
        <div class="comment">
            No comments to approve.
        </div>
    <?php
}