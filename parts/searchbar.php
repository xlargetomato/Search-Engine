<?php error_reporting(0); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" href="../src/output.css" />
		<link rel="stylesheet" href="../src/input.css" />
		<link rel="stylesheet" href="../css/all.min.css" />
		<link rel="stylesheet" href="../css/style.css" /> -->
    <title>SearchBar</title>
</head>
<body>
<form class="max-w-lg mx-auto items-center form" style="position:relative; width:100%;">
            <div class="foucs-input flex items-center border-b border-gray-500 py-2">
                <i class="fa-solid fa-magnifying-glass" style="margin-left: 10px"></i>
                <input id="searchInput"  autocomplete="off" value="<?=$_GET['search']?>" class="appearance-none bg-transparent border-none w-full text-gray-700 mr-3 py-1 px-2 leading-tight focus:outline-none" type="text" placeholder="<?=$title?>" style="width: 90%">              </div>

            <hr class="line-xd" hidden>
				<div id="searchResults" class="dropdown container" hidden></div>
        </form>
</body>
</html>