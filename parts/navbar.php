<header class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-700" style="gap: 10px;display: flex; justify-content: space-around; align-items: center; height: 90px; border-color: transparent;padding:10px">
    <h1 style="margin: 0;" class="btates" onclick="window.location = '/';"><?=$title?></h1>
    <script src="js/jquery-3.7.1.min.js"></script>
    <?php include("searchbar.php");
if(explode('?',end(explode('/',trim($_SERVER['REQUEST_URI'],'/'))))[0] == "aftersearch.php"){ ?>
    <!-- <div class="toggle-switch">
        <input type="checkbox" class="language-checkbox">
        <div class="slider"></div>
        <div class="label en">EN</div>
        <div class="label ar">AR</div>
    </div> -->
    
<?php } session_start();if($_SESSION['role'] == 'admin'){ ?>
    <Button style="padding: 2px;
    background: black;
    border-radius: 5px;
    color: white;" onclick="window.location = './controlpanel.php<?php if(isset($_GET['search'])){echo '?search=' . $_GET['search'];} ?>';">Control Panel</Button>
    <?php } ?>
</header>
