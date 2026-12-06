<?php

$success = $_SESSION['success'] ?? [];
unset($_SESSION['success']);

?>

<div class="col-6 offset-md-3 py-5">

	<h3 class="mb-3 fw-normal text-center">Welcom back!</h3>

	<?php

	if ($success)
	{
		include_once __DIR__ . '/includes/success-message.php';
	}

	?>

	<form action="" method="post">
		
		<div class="mb-3">
			<label for="emailAddress" class="form-label">Email address</label>
			<input type="email" name="emailAddress" class="form-control" id="email">
		</div>


		<div class="mb-3">
			<label for="password" class="form-label">Password</label>
			<input type="email" name="password" class="form-control" id="email">
		</div>

		<div class="mb-3">
			<button type="submit" class="btn btn-primary">Login</button>
		</div>

	</form>
</div>