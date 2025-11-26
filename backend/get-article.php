<?php
include('sql.php');
if(isset($_GET['id'])){
$stmt = $MM->prepare('SELECT * FROM `dict` WHERE `id` = ?');
$stmt->bind_param('s',$_GET['id']);
$stmt->execute();
error_reporting(1);
if($stmt){
    $stmt = $stmt->get_result();
    $stmt = $stmt->fetch_assoc();
    if(isset($stmt['search_query_en']) AND isset($stmt['search_query_ar'])){
        $title = $stmt['search_query_en'] . ' | ' . $stmt['search_query_ar'];
        $desc = $stmt['description'];
    }elseif(!isset($stmt['search_query_en'])){
        $title = $stmt['search_query_ar'];
        $desc = $stmt['description'];
    }else{
        $title = $stmt['search_query_en'];
        $desc = $stmt['description'];
    }
    ?>
    
    <div class="max-w-3xl mx-auto">
            <article class="mb-8 article">
                <h1 class="text-3xl font-bold mb-4" style="margin-bottom:5px"><?=$title?></h1>
                <p class="text-lg mb-4"><?=$desc?></p>
            </article>
            <hr class="line-cl">
            <div class="comments">
            <form class="add-comment mb-4">
                    <textarea id="comment" name="comment" class="w-full px-4 py-2 border rounded-md focus:outline-none focus:border-blue-500" rows="4" placeholder="Write your comment here"></textarea>
                    <input type='text' readonly value="<?=$_GET['id']?>" name='post_id' hidden>
                    <button type="submit" class=" sub-com mt-4 bg-blue-500 text-white font-bold py-2 px-4 rounded-md hover:bg-blue-600 transition duration-300">Submit</button>
                </form>
                <?php
                $post_id = $_GET['id']; // The ID of the current post
                $status = 'approved';
                $query = "
                    SELECT 
                        comments.id,  -- Comment ID
                        comments.comment_text,  -- The actual comment
                        comments.created_at,  -- When the comment was created
                        users.username  -- The username of the person who commented
                    FROM 
                        comments
                    INNER JOIN 
                        users 
                    ON 
                        comments.user_id = users.id  -- Join with the users table on user_id
                    WHERE 
                        comments.post_id = ?  -- The ID of the post to get comments for
                        AND 
                        comments.status = ?  -- Only include comments with the desired status
                    ORDER BY 
                        comments.created_at DESC  -- Sort by the creation date
                ";
                $stmt = $MM->prepare($query);
                $stmt->bind_param('is', $post_id, $status);
                $stmt->execute();
                $result = $stmt->get_result();
                $num = 0;
                while ($comment = $result->fetch_assoc()) {
                    $num++;
                    ?>
                    <div class="bg-white rounded-lg shadow-md p-4 mb-4">
                        <div class="flex justify-between items-center mb-2" style="gap: 20px;">
                            <h3 class="text-lg font-semibold"><?= htmlspecialchars($comment['username']) ?></h3>
                            <span style='font-size:small' class="text-gray-500"><?= htmlspecialchars($comment['created_at']) ?></span>
                        </div>
                        <p class="text-gray-700"><?= htmlspecialchars($comment['comment_text']) ?></p>
                    </div>
                    <?php
                }if($num == 0){
                    ?>
                    <div class="bg-white rounded-lg shadow-md p-4 mb-4">
                        <p class="text-gray-700">No comments yet, Be the first to comment !</p>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    
    <?php
}
}else{
    ?>
    <script>window.location = '/';</script><?php
}
?>
    <script>
    $('.add-comment').on('submit', function(event) {
        event.preventDefault();
    
        $.ajax({
            url: 'backend/add_comment.php',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                let res = JSON.parse(response);
                if (res.status === 'success') {
                    alert('Comment added successfully, Wait for admin to approve it!');
                    location.reload();
                } else {
                    alert(res.message);
                }
            },
            error: function() {
                alert('An error occurred while submitting your comment.');
            }
        });
    });
    </script>