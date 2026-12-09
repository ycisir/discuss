<div class="col-6 offset-md-3 py-5">

	<h3 class="mb-3 fw-normal text-center">Ask a question</h3>

	<form action="./server/requests.php" method="post" novalidate>
		
		<div class="mb-3">
			<label for="title" class="form-label">Title</label>
			<input type="text" name="title" class="form-control" value="<?= htmlspecialchars($_GET['old']['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
			<span class="text-danger"><?= htmlspecialchars($_GET['errors']['title'] ?? "", ENT_QUOTES, 'UTF-8') ?></span>
		</div>

		<div class="mb-3">
			<label for="description" class="form-label">Description</label>
			<textarea rows="9" name="description" class="form-control" value="<?= htmlspecialchars($_GET['old']['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></textarea>
			<span class="text-danger"><?= htmlspecialchars($_GET['errors']['description'] ?? "", ENT_QUOTES, 'UTF-8') ?></span>
		</div>

		<div class="mb-3">
			<label for="category" class="form-label">Category</label>
			<?php include_once __DIR__ . '/includes/category-select.php'; ?>
			<span class="text-danger"><?= htmlspecialchars($_GET['errors']['category'] ?? "", ENT_QUOTES, 'UTF-8') ?></span>
		</div>

		<div class="mb-3">
			<button type="submit" class="btn btn-primary" name="ask">Ask</button>
		</div>

	</form>
</div>