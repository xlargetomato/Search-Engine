<?php
// Include your database connection script
include('sql.php');  // Adjust this to your actual database connection script

// SQL query to fetch all rows where 'content_type' is NULL
$query = "
    SELECT
        *  -- Select all columns
    FROM
        dict  -- The target table
";

// Prepare the SQL statement
$stmt = $MM->prepare($query);

// Execute the query
$stmt->execute();

// Get the result
$result = $stmt->get_result();

// Check if any rows are returned
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Example: Display the row's information
        if($row['content_type'] == NULL){
            $row['content_type'] = 'article';
            $id = $row['id'];
            $url = 'onclick="' . 'window.location =' . "'article.php?id=" . "$id" . "';" . '"';
            $style = 'style="cursor: pointer;"';
        }
                ?>
                <tr>
                    <td <?php if($row['content_type'] == 'article'){ echo $url . ' ' . $style; } ?> class="a-td"><?=$row['search_query_en'].$row['search_query_ar']?></td>
                    <td class="a-td"><?=$row['content_type']?></td>
                    <td class="a-td options-q">
                        <?php if($row['content_type'] == 'article'){?>
                        <img onclick="editForm(<?=$row['id']?>,'<?=$row['search_query_en']?><?=$row['search_query_ar']?>','<?=$row['description']?>')" class="editBtn-uniques" src="./images/edit.png" alt="">
                        <?php }?>
                        <img onclick="deleteArticle(<?=$row['id']?>)" class="deleteBtn-unique" src="./images/delete.png" alt="">
                    </td>
                </tr>
                <?php
            }
} else {
    echo "No rows found.";
}
?>
<script>
    function editForm(id,keyword,desc){
        $('#editForm-unique').trigger("reset");
        $('#editTitleInput-unique').val(keyword);
        $('#editDescriptionInput-unique').val(desc);
        $('#editPopup-unique').show();
        $('#overlay-unique').show();
        $('#editBtn-unique').attr('onclick', 'editRecord(' + id + ')');
    }
</script>