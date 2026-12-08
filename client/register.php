<div class="col-6 offset-md-3 py-5">

	<h3 class="mb-3 fw-normal text-center">Create account</h3>

	<form action="./server/requests.php" method="post" novalidate>
		
		<div class="mb-3">
			<label for="fullName" class="form-label">Full name</label>
			<input type="text" name="fullName" class="form-control" value="<?= htmlspecialchars($_GET['old']['fullName'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
			<span class="text-danger"><?= htmlspecialchars($_GET['errors']['fullName'] ?? "", ENT_QUOTES, 'UTF-8') ?></span>
		</div>

		<div class="mb-3">
			<label for="emailAddress" class="form-label">Email address</label>
			<input type="email" name="emailAddress" class="form-control" value="<?= htmlspecialchars($_GET['old']['emailAddress'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
			<span class="text-danger"><?= htmlspecialchars($_GET['errors']['emailAddress'] ?? "", ENT_QUOTES, 'UTF-8') ?></span>
		</div>


		<div class="mb-3">
			<label for="securePassword" class="form-label">Password</label>
			<input type="password" name="securePassword" class="form-control">
			<span class="text-danger"><?= htmlspecialchars($_GET['errors']['securePassword'] ?? "", ENT_QUOTES, 'UTF-8') ?></span>
		</div>

		<div class="mb-3">
			<button type="submit" class="btn btn-primary" name="register">Create</button>
		</div>

		<div class="mb-3">
			Already have an account ? <a href="?login=true">Login</a>
		</div>

	</form>
</div>