
<?php
include("settings.php");
include("sql.php");

if (isset($_POST['inputValue'])) {
    $search = '%' . $_POST['inputValue'] . '%';

    $query = "SELECT `search_query_ar`, `search_query_en` FROM `dict` WHERE `search_query_ar` LIKE ? OR `search_query_en` LIKE ? LIMIT 6";

    $stmt = $MM->prepare($query);

    if ($stmt) {
        $stmt->bind_param('ss', $search, $search);
        $stmt->execute();

        $result = $stmt->get_result();

        $names = array();

        while ($row = $result->fetch_assoc()) {
            if (strpos(strtolower($row['search_query_ar']), strtolower($_POST['inputValue'])) !== false) {
                $names[] = $row['search_query_ar'];

            }
            if (strpos(strtolower($row['search_query_en']), strtolower($_POST['inputValue'])) !== false) {
                $names[] = $row['search_query_en'];
            }
        }

        echo json_encode($names);

        $stmt->close();
    } else {
        echo "Error preparing statement";
    }
} else {
    echo "No search term provided";
}
?>
