<?php

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['errors'], $_SESSION['old']);

?>

<div class="col-6 offset-md-3 py-5">

	<h3 class="mb-3 fw-normal text-center">Create account</h3>

	<?php

	if ($errors)
	{
		include_once __DIR__ . '/includes/errors-message.php';
	}

	?>

	<form action="./server/requests.php" method="post" novalidate>
		
		<div class="mb-3">
			<label for="fullName" class="form-label">Full name</label>
			<input type="text" name="fullName" class="form-control" value="<?= htmlspecialchars($old['fullName'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
		</div>

		<div class="mb-3">
			<label for="emailAddress" class="form-label">Email address</label>
			<input type="email" name="emailAddress" class="form-control" value="<?= htmlspecialchars($old['emailAddress'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
		</div>


		<div class="mb-3">
			<label for="password" class="form-label">Password</label>
			<input type="password" name="securePassword" class="form-control">
		</div>

		<div class="mb-3">
			<button type="submit" class="btn btn-primary">Create</button>
		</div>

	</form>
</div>