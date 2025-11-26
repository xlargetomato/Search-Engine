<?php include('backend/settings.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/all.min.css">
    <link rel="stylesheet" href="./src/input.css">
    <link rel="stylesheet" href="./src/output.css">
    <link rel="stylesheet" href="./css/style.css">
    <title><?=$title?></title></head>
<body class="font-sans bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-white"  >
<?php include('parts/navbarv2.php'); ?>
    
<div class="custom-container">
        <div class="custom-grid">
        <?php $search_by = 'image';include('backend/search.php'); ?>
        </div>
        </div>
        <div style="margin-top:auto;">
        <?php include("./parts/footer.php")?>
        </div>
    </div>
<script src="js/scripts.js"></script>
</body>
</html>
