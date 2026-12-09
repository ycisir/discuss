<?php 

require_once './config/db.php'; 

// todo apply count and get only category who has atleast one questions
$stmt = $pdo->prepare("SELECT * FROM categories ORDER BY created_at DESC");
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<h3 class="my-3 fw-normal text-center">Categories</h3>

<ul class="list-group text-center">
	<? foreach($categories as $category): ?>
		<li class="list-group-item align-items-center border-0">
			<a href="#" class="text-decoration-none"><?= htmlspecialchars(ucfirst($category["name"])) ?></a>
			<span class="text-muted">( 19 )</span>
		</li>
 	<? endforeach; ?>
</ul>