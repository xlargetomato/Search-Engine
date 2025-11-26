<?php
// error_reporting(E_ALL);
include("sql.php");
session_start();

$user_id = $_SESSION['user_id']; // Assuming the user ID is stored in the session

$search = '%' . $_GET['search'] . '%';
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$results_per_page = 10;
$offset = ($page - 1) * $results_per_page;

if (!isset($search_by)) {
    $query = "SELECT * FROM `dict` WHERE (`search_query_ar` LIKE ? OR `search_query_en` LIKE ?) AND `file_url` IS NULL";
} elseif ($search_by === "image") {
    $query = "SELECT * FROM `dict` WHERE (`search_query_ar` LIKE ? OR `search_query_en` LIKE ?) AND `content_type` = 'image'";
} elseif ($search_by === "doc") {
    $query = "SELECT * FROM `dict` WHERE (`search_query_ar` LIKE ? OR `search_query_en` LIKE ?) AND `content_type` = 'doc'";
} elseif ($search_by === "video") {
    $query = "SELECT * FROM `dict` WHERE (`search_query_ar` LIKE ? OR `search_query_en` LIKE ?) AND `content_type` = 'video'";
}
$fav_query = "SELECT post_id FROM user_favorites WHERE user_id = ?";
$fav_stmt = $MM->prepare($fav_query);
$fav_stmt->bind_param("i", $user_id);
$fav_stmt->execute();
$fav_result = $fav_stmt->get_result();

$fav_ids = array();
$fav_ids[] = 0;
while ($fav_row = $fav_result->fetch_assoc()) {
    $fav_ids[] = $fav_row['post_id']; // Store all favorite item IDs in an array
}

if (isset($_GET['fav']) && count($fav_ids) > 0) {
    $placeholders = implode(',', array_fill(0, count($fav_ids), '?'));
    $query .= " AND id IN (" . $placeholders . ")";
    if(!isset($search_by)){
        $query .= ' LIMIT ?, ?';
    }
    $stmt = $MM->prepare($query);

}else{
    if(!isset($search_by)){
        $query .= ' LIMIT ?, ?';
    }
    $stmt = $MM->prepare($query);
}
if (isset($search_by)) {
    if (isset($_GET['fav']) && count($fav_ids) > 0) {
        $params = array_merge([$search, $search], $fav_ids);
        $types = str_repeat('s', 2) . str_repeat('i', count($fav_ids)); // 2 's' for search, rest 'i' for fav IDs
        $stmt->bind_param($types, ...$params);
    } else {
        $stmt->bind_param('ss', $search, $search);
    }
} else {
    if (isset($_GET['fav']) && count($fav_ids) > 0) {
        $params = array_merge([$search, $search], $fav_ids, [$offset, $results_per_page]);
        $types = str_repeat('s', 2) . str_repeat('i', count($fav_ids) + 2); // +2 for offset and limit
        if ($stmt->param_count !== count($params)) {
            throw new Exception("Parameter count mismatch");
        }
        $stmt->bind_param($types, ...$params);
    } else {
        $stmt->bind_param('ssii', $search, $search, $offset, $results_per_page);
    }
}

$stmt->execute();
$result = $stmt->get_result();


$query2 = "SELECT COUNT(*) AS total_matches FROM `dict` WHERE (`search_query_ar` LIKE ? OR `search_query_en` LIKE ?)";
switch ($search_by) {
    case "image":
        $query2 .= " AND content_type = 'image'";
        break;
    case "video":
        $query2 .= " AND content_type = 'video'";
        break;
    case "doc":
        $query2 .= " AND content_type = 'doc'";
        break;
    default:
        $query2 .= " AND content_type is NULL";
        break;
}
if (isset($_GET['fav']) && count($fav_ids) > 0) {
    $placeholders = implode(',', array_fill(0, count($fav_ids), '?'));
    $query2 .= " AND id IN (" . $placeholders . ")";
}

$stmt2 = $MM->prepare($query2);
if (isset($_GET['fav']) && count($fav_ids) > 0) {
    $params = array_merge([$search, $search], $fav_ids); // Merge arrays to create the correct sequence of parameters
    $types = str_repeat('s', 2) . str_repeat('i', count($fav_ids)); // String types for 'search', 'search', and integer for fav_ids
    $stmt2->bind_param($types, ...$params);
} else {
    $stmt2->bind_param('ss', $search, $search);
}
$stmt2->execute();
$result_count = $stmt2->get_result();
$total_matches = $result_count->fetch_assoc()['total_matches'];

$pages_num = ceil($total_matches / $results_per_page);

?>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-4"><?= $total_matches ?> results found</h1>
        <br>
        <div class="container-lemon grid gap-6">
            <?php
            foreach ($result as $row) {
                $is_favorite = in_array($row['id'], $fav_ids); // Check if the item is in the favorites list
                if(isset($_GET['fav'])){if(!$is_favorite){continue;}}
                if($row['search_query_ar'] != NULL){
                $is_ar_match = strpos(strtolower($row['search_query_ar']), strtolower($_GET['search'])) !== false;
                } if($row['search_query_en'] != NULL){
                $is_en_match = strpos(strtolower($row['search_query_en']), strtolower($_GET['search'])) !== false;
                }
                if (!isset($search_by)) {
                    ?>
                <div class="container-result bg-white dark:bg-gray-900 rounded-lg shadow-md p-6" style='cursor: pointer;'>
                <?php if(isset($is_en_match)): ?>
                        <div class="entext" onclick="window.location = 'article.php?id=<?=$row['id']?><?php if(isset($_GET['search'])) { ?>&search=<?=$_GET['search']?><?php } ?>';">
                            <h2><?= $row['search_query_en'] ?></h2>
                        </div>
                        <i data-id="<?=$row['id']?>" class="star-fav fa-regular fa-star <?= $is_favorite ? 'fa-solid' : '' ?>"></i>
                        <?php elseif(isset($is_ar_match)): ?>
                        <div class="artext" onclick="window.location = 'article.php?id=<?=$row['id']?><?php if(isset($_GET['search'])) { ?>&search=<?=$_GET['search']?><?php } ?>';">
                            <h2><?= $row['search_query_ar'] ?></h2>
                        </div>
                        <i data-id="<?=$row['id']?>" class="star-fav star-fav-toggle fa-regular fa-star <?= $is_favorite ? 'fa-solid' : '' ?>"></i>
                        <?php endif;?>
                    </div>
                    <?php
                } else {
                    if($row['search_query_en'] != NULL AND $row['search_query_ar'] != NULL){
                        $search_query = $row['search_query_en'] . '|' . $row['search_query_ar'];
                    }elseif($row['search_query_en'] == NULL){
                        $search_query = $row['search_query_ar'];
                    }elseif($row['search_query_ar'] == NULL){
                        $search_query = $row['search_query_en'];
                    }
                    if ($search_by === "image") {
                        ?>
                        <div class="custom-image-card">
                            <i data-id="<?=$row['id']?>" class="star-fav fa-regular fa-star <?= $is_favorite ? 'fa-solid' : '' ?>" style="position: absolute; right: 5px; top: 5px;"></i>
                            <img src="<?= $row['file_url'] ?>" alt="Image" class="custom-image">
                        </div>
                        <?php
                    } elseif ($search_by === "video") {
                        ?>
                        <div class="videos-video-card" >
                            <video onclick="toggleVideo(this)" src="<?=$row['file_url']?>" class="videos-video"></video>
                            <div class="videos-video-info">
                                <h2 class="sasa text-lg font-bold"><?=$search_query?><i data-id="<?=$row['id']?>" class="star-fav fa-regular fa-star <?= $is_favorite ? 'fa-solid' : '' ?>"></i></h2>
                            </div>
                        </div>
                        <?php
                    } elseif ($search_by === "doc") {
                        ?>
                        <div class="docs-card">
                            <img onclick="window.location = '<?=$row['file_url']?>';" src="images/document.png" alt="Document Icon" class="docs-video">
                            <div class="docs-info" style="display:flex;flex-direction:column;">
                                <h2 class="text-lg font-bold"><?= $search_query ?><i data-id="<?=$row['id']?>" class="star-fav fa-regular fa-star <?= $is_favorite ? 'fa-solid' : '' ?>"></i></h2>
                            </div>
                        </div>
                        <?php
                    }
                }
            }
            
            if ($total_matches === 0) {
                ?>
                <div style="padding:10px" class="bg-white dark:bg-gray-900 rounded-lg shadow-md p-6">
                    <h2>No results found!</h2>
                </div>
                <?php
            }
            ?>
        </div>
    </div>

<?php if(!isset($search_by)){?>
    <div class="flex justify-center items-center mt-8" style="margin-top: auto; justify-content: center; margin-bottom: 30px;">
        <nav class="inline-flex flex-wrap">
            <?php
                    $pages_to_show = 1;
        $start_page = max(1, $page - $pages_to_show);
        $end_page = min($pages_num, $page + $pages_to_show);

        // "Previous" button
        if ($page > 1) {
            ?>
            <a href="?search=<?= $_GET['search'] ?>&page=<?= $page - 1 ?>" 
               class="bg-white text-gray-900 rounded-l-md px-4 py-2 m-1 font-medium potato-idk"><</a>
            <?php
        }

        // Always show the first page
        if ($start_page > 1) {
            ?>
            <a href="?search=<?= $_GET['search'] ?>&page=1" 
               class="bg-white text-gray-900 px-4 py-2 m-1 font-medium potato-idk">1</a>
            <?php 
            if ($start_page > 2) { 
                ?>
                <span class="bg-white text-gray-900 px-4 py-2 m-1 font-medium potato-idk">..</span>
                <?php
            }
        }

        // Page numbers in the range
        for ($x = $start_page; $x <= $end_page; $x++) {
            ?>
            <a href="?search=<?= $_GET['search'] ?>&page=<?= $x ?>" 
               class="bg-white text-gray-900 px-4 py-2 m-1 font-medium potato-idk <?= ($x == $page) ? 'selected-potato' : '' ?>">
               <?= $x ?>
            </a>
            <?php
        }

        // Always show the last page
        if ($end_page < $pages_num) {
            if ($end_page < $pages_num - 1) {
                ?>
                <span class="bg-white text-gray-900 px-4 py-2 m-1 font-medium potato-idk">..</span>
                <?php
            }
            ?>
            <a href="?search=<?= $_GET['search'] ?>&page=<?= $pages_num ?>" 
               class="bg-white text-gray-900 px-4 py-2 m-1 font-medium potato-idk"><?= $pages_num ?></a>
            <?php
        }

        // "Next" button
        if ($page < $pages_num) {
            ?>
            <a href="?search=<?= $_GET['search'] ?>&page=<?= $page + 1 ?>" 
               class="bg-white text-gray-900 rounded-r-md px-4 py-2 m-1 font-medium potato-idk">></a>
            <?php
        }
    } 
    ?>
        </nav>
        </div>

