<?php include("backend/settings.php");
include("backend/sql.php"); ?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="stylesheet" href="./src/output.css" />
	<link rel="stylesheet" href="./src/input.css" />
	<link rel="stylesheet" href="./css/all.min.css" />
	<link rel="stylesheet" href="./css/style.css" />
	<title><?= $title ?></title>
</head>

<body class="font-sans bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-white" style="
			display: flex;
			align-items: center;
			height: 100vh;
			flex-direction: column;
			justify-content: center;
		">
	<div class="links-container">
		<div class="con">
			<a href="https://en.wikipedia.org/wiki/CiteULike">
				<img src="/images/Wikipedia's_W.svg.png" alt="">
			</a> <span class="sas">Cuitelike</span>
		</div>
		<div class="con">
			<a href="https://scholar.google.com/">

				<img src="/images/Google_Scholar_logo.svg.png" alt="">
			</a>
			<span class="sas" style="    bottom: -65px;
">Google Scholar</span>
		</div>

		<div class="con">
			<a href="https://www.refseek.com/ar/docs">

				<img src="/images/refseek-icon.png" alt="">
			</a>
			<span class="sas">Refseek</span>
		</div>

		<div class="con">
			<a href="https://www.ekb.eg/ar/login">

				<img src="/images/logo_ekb.png" alt="">
			</a>
			<span class="sas" style="    bottom: -65px;
">بنك المعرفه</span>
		</div>

	</div>
	<div class="full">
		<canvas id="canvas" class="canvas"></canvas>
	</div>

	<div class="case-of-idk">
		<h1 class="text-3xl font-bold mb-4" style="font-size: 35px; font-weight: bold;font-size: 35px;
    font-weight: bold;
    margin: auto;
    text-align: center;
    margin-bottom: 15px;">
			<?= $title ?>
		</h1>
		<div class="container mx-auto px-4 py-8 newclass" style="padding-top: 0.5rem">
			<?php include("./parts/searchbar.php") ?>
		</div>
	</div>
	<?php include("./parts/footer.php") ?>
	<script src="js/jquery-3.7.1.min.js"></script>
	<script src="js/scripts.js"></script>

</body>

</html>