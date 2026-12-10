<?php 

require_once './config/db.php'; 
require_once './server/models/Category.php';

$categoryModel = new Category($pdo);
$categories = $categoryModel->getAllCategories();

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