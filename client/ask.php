<div class="col-6 offset-md-3 py-5">

	<h3 class="mb-3 fw-normal text-center">Ask a question</h3>

	<form action="./server/requests.php" method="post" novalidate>
		
		<div class="mb-3">
			<label for="title" class="form-label">Title</label>
			<input type="text" name="title" class="form-control">
		</div>

		<div class="mb-3">
			<label for="description" class="form-label">Description</label>
			<textarea rows="9" name="description" class="form-control"></textarea>
		</div>

		<div class="mb-3">
			<label for="category" class="form-label">Category</label>
			<select name="category" class="form-select">
				<option value="">Select a category</option>
				<option value="">General</option>
				<option value="">Linux</option>
				<option value="">PHP</option>
				<option value="">Laravel</option>
			</select>
		</div>

		<div class="mb-3">
			<button type="submit" class="btn btn-primary" name="ask">Ask</button>
		</div>

	</form>
</div>