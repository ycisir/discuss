<?php
	session_start();
    $currentUser = $_SESSION["user"] ?? null;
    date_default_timezone_set("Asia/Kolkata");
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Discuss Online</title>
	<?php include_once './client/includes/common-files.php'; ?>
</head>
<body class="d-flex flex-column min-vh-100">

	<?php include_once './client/includes/header.php'; ?>

	<div class="container mt-3">

		<?php
		include_once __DIR__ . '/client/includes/messages.php';

		if (isset($_GET['register']) && !$currentUser)
		{
			include_once './client/register.php';
		}
		elseif (isset($_GET['login']) && !$currentUser)
		{
			include_once './client/login.php';
		}
		elseif (isset($_GET['ask']) && $currentUser)
		{
			include_once './client/ask.php';
		}
		elseif (isset($_GET['q-id']))
		{
			// question details page
			include_once './client/question.php';
		}
		elseif (isset($_GET['c-id']))
		{
			// this show questions list based on clicked category
			include_once './client/questions.php';
		}
		elseif (isset($_GET['u-id']))
		{
			// this show users questions
			include_once './client/questions.php';
		}
		elseif (isset($_GET['search']))
		{
			// this show searched questions
			include_once './client/questions.php';
		}
		else
		{
			// list all questions/home page
			include_once './client/questions.php';
		}
		?>

	</div>

	<?php include_once './client/includes/footer.php'; ?>

</body>
</html>