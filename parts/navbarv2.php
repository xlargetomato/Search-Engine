<?php include('navbar.php'); ?>
<div class="container-all">
    <div class="nav-container-things border-b border-gray-200 dark:border-gray-700">
    <?php
    $currentPage = basename($_SERVER['PHP_SELF']); // Get current script name
    $fav = '';
    if(isset($_GET['fav'])){
        $fav = '&fav=' . $_GET['fav'];
    }
    ?>
        <ul class="ul-thing" style="display: flex; gap: 30px; margin-left: 30px">
            <li class="<?= $currentPage == 'aftersearch.php' ? 'selected' : '' ?>" 
                onclick="window.location = '/aftersearch.php?search=<?=$_GET['search']?><?=$fav?>';">Articles</li>
            <li class="<?= $currentPage == 'Images.php' ? 'selected' : '' ?>" 
                onclick="window.location = './Images.php?search=<?=$_GET['search']?><?=$fav?>';">Images</li>
            <li class="<?= $currentPage == 'Videos.php' ? 'selected' : '' ?>" 
                onclick="window.location = './Videos.php?search=<?=$_GET['search']?><?=$fav?>';">Video</li>
            <li class="<?= $currentPage == 'Docs.php' ? 'selected' : '' ?>" 
                onclick="window.location = './Docs.php?search=<?=$_GET['search']?><?=$fav?>';">Docs</li>
        </ul>

        <i class="down-but fa-solid fa-sort-down"></i>
        <ul class="ul-thing-two" style="display: flex; gap: 30px; margin-right: 30px">
        <?php if(!isset($_SESSION['role'])) { ?>
            <li class="loginBtn">LogIn</li>
            <li class="registerBtn">Register</li>
            <?php }else{ ?>
            <li onclick="window.location = 'backend/logout.php';">Logout</li>
            <li onclick="window.location = '?fav=<?=$_SESSION['user_id']?>';">Favourite</li>
            <?php } ?>
        </ul>
        <ul class="ul-thing-two ul-thing-twov2" style="z-index: 1;gap: 30px; margin-right: 30px">
        <?php if(!isset($_SESSION['role'])) { ?>
            <li class="loginBtn">LogIn</li>
            <li class="registerBtn">Register</li>
            <?php }else{ ?>
            <li onclick="window.location = 'backend/logout.php';">Logout</li>
            <li onclick="window.location = '?search=<?=$_GET['search']?>&fav=<?=$_SESSION['user_id']?>';">Favourite</li>
            <?php } ?>
        </ul>
        <?php if(!isset($_SESSION['role'])) { ?>
        <div class="overlay" id="overlay">
            <div class="popup" id="popup">
                <br>
                <form action="#" method="post">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input class="login-username" type="text" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input class="login-password" type="password" id="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <button class="login" type="submit">Login</button>
                    </div>
                </form>
                <button class="closeBtn">Close</button>
            </div>
        </div>
        <div class="overlay2" id="overlay2">
            <div class="popup2" id="popup2">
                <br>
                <form action="#" method="post">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input class="register-username" type="text" class="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input class="register-password" type="password" class="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <button class="register" type="submit">Register</button>
                    </div>
                </form>
                <button class="closeBtn2">Close</button>
            </div>
        </div>
        <script>
    $(document).ready(function() {
        // Login button click handler
        $(".login").on("click", function() {
            var username = $(".login-username").val();
            var password = $(".login-password").val();

            $.ajax({
                url: "backend/login.php",
                type: "POST",
                data: {
                    username: username,
                    password: password
                },
                success: function(response) {
                    alert(response); // Handle success
                },
                error: function(xhr) {
                    alert("Error: " + xhr.statusText); // Handle error
                }
            });
        });

        // Register button click handler
        $(".register").on("click", function() {
            var username = $(".register-username").val();
            var password = $(".register-password").val();

            $.ajax({
                url: "backend/register.php",
                type: "POST",
                data: {
                    username: username,
                    password: password
                },
                success: function(response) {
                    alert(response); // Handle success
                },
                error: function(xhr) {
                    alert("Error: " + xhr.statusText); // Handle error
                }
            });
        });
    });
    
    var loginBtns = document.querySelectorAll('.loginBtn');
    var registerBtns = document.querySelectorAll('.registerBtn');
    var overlay = document.getElementById('overlay');
    var overlay2 = document.getElementById('overlay2');
    var popups = document.querySelectorAll('.popup');
    var popup2 = document.getElementById('popup2');
    var closeBtns = document.querySelectorAll('.closeBtn');
    var closeBtn2 = document.querySelector('.closeBtn2');
    var downBut = document.querySelector('.down-but');
    var ulthingtwov2 = document.querySelector('.ul-thing-twov2');

    function togglePopup1() {
        overlay.classList.toggle('active');
        popups.forEach(popup => popup.classList.toggle('active'));
    }

    function togglePopup2() {
        overlay2.classList.toggle('active');
        popup2.classList.toggle('active');
    }

    loginBtns.forEach(loginBtn => loginBtn.addEventListener('click', togglePopup1));
    registerBtns.forEach(registerBtn => registerBtn.addEventListener('click', togglePopup2));

    closeBtns.forEach(closeBtn => closeBtn.addEventListener('click', togglePopup1));
    closeBtn2.addEventListener('click', togglePopup2);
    </script>
        <?php } ?>
    </div>
<script>

    var overlay = document.getElementById('overlay');
    var overlay2 = document.getElementById('overlay2');
    var popups = document.querySelectorAll('.popup');
    var popup2 = document.getElementById('popup2');
    var closeBtns = document.querySelectorAll('.closeBtn');
    var closeBtn2 = document.querySelector('.closeBtn2');
    var downBut = document.querySelector('.down-but');
    var ulthingtwov2 = document.querySelector('.ul-thing-twov2');

    function togglePopup1() {
        overlay.classList.toggle('active');
        popups.forEach(popup => popup.classList.toggle('active'));
    }

    function togglePopup2() {
        overlay2.classList.toggle('active');
        popup2.classList.toggle('active');
    }

    downBut.addEventListener("click", function () {
        ulthingtwov2.classList.toggle("active-block");
    });

</script>

