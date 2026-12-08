<div class="col-6 offset-md-3 py-5">

	<h3 class="mb-3 fw-normal text-center">Welcom back!</h3>

	<form action="./server/requests.php" method="post" novalidate>
		
		<div class="mb-3">
			<label for="emailAddress" class="form-label">Email address</label>
			<input type="email" name="emailAddress" class="form-control">
		</div>


		<div class="mb-3">
			<label for="securePassword" class="form-label">Password</label>
			<input type="password" name="securePassword" class="form-control">
		</div>

		<div class="mb-3">
			<button type="submit" class="btn btn-primary" name="login">Login</button>
		</div>

		<div class="mb-3">
			New user create an account ? <a href="?register=true">Register</a>
		</div>

	</form>
</div>