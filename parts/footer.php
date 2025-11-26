<footer
			class="bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-700;"
			style=" width: 100%; bottom: 0;

"

		>
		<div class="fbuttons">
		<a href="about.php">
				About us
			</a>

				&copy; 2024 <?=$title?>
			

			<a href="howtouse.php">
				How to use
			</a>
			</div>
		</footer>

<?php session_start();?>
<script>
<?php if(!isset($_SESSION['role'])){
        ?>
        $('.star-fav').hide()
        <?php
    } ?>
</script>