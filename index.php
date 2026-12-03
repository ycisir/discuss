<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Discuss</title>
	<?php include_once './client/commonFiles.php'; ?>
</head>
<body class="d-flex flex-column min-vh-100">

	<?php include_once './client/header.php'; ?>

	<div class="container">

		<?php

			if (isset($_GET['register']))
			{
				include_once './client/register.php';
			}
			elseif (isset($_GET['login']))
			{
				include_once './client/login.php';
			}
			else
			{

			}

		?>

	</div>

	<?php include_once './client/footer.php'; ?>

</body>
</html>