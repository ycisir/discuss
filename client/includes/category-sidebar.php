<?php 

require_once './config/db.php'; 
require_once './server/models/Category.php';
require_once './server/models/Question.php';

$categoryModel = new Category($pdo);
$categories = $categoryModel->getCategoriesWithQuestionsCount();

// use to count all questions
$questionModel = new Question($pdo);
$questions = $questionModel->getAll();

?>

<h3 class="my-3 fw-normal text-center">Categories</h3>

<ul class="list-group text-center">
	<li class="list-group-item align-items-center border-0">
		<a href="/" class="text-decoration-none">All</a>
		<span class="text-muted" style="font-size: 13px;">(<?= count($questions) ?>)</span>
	</li>
	<? foreach($categories as $category): ?>
		<li class="list-group-item align-items-center border-0">
			<a href="?c-id=<?= $category["id"] ?>" class="text-decoration-none"><?= htmlspecialchars(ucfirst($category["name"])) ?></a>
			<span class="text-muted" style="font-size: 13px;">(<?= $category["question_count"] ?>)</span>
		</li>
 	<? endforeach; ?>
</ul>