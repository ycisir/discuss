<?php 

require_once './config/db.php'; 
require_once './server/models/Question.php';

$questionModel = new Question($pdo);
// category_id
$cId = filter_input(INPUT_GET, 'c-id', FILTER_VALIDATE_INT);

// user_id
$uId = filter_input(INPUT_GET, 'u-id', FILTER_VALIDATE_INT);

// search query
$searchQuery = $_GET["search"] ?? "";

if ($cId)
{
	$questions = $questionModel->findByCategory($cId);
}
elseif ($uId)
{
	$questions = $questionModel->findByUser($uId);
}
elseif ($searchQuery)
{
	$questions = $questionModel->searchByTitle($searchQuery);
}
else
{
	$questions = $questionModel->getAll();
}

?>

<div class="text-center">
	<h3 class="mt-3 mb-1 fw-normal">
		<?= $uId ? "My questions" : "Latest questions" ?>
	</h3>

	<small class="text-muted fw-light">
		<? if($uId): ?>
			You have posted <?= count($questionModel->findByUser($uId)) ?> questions.
		<? else: ?>
			Our forums have total <?= count($questionModel->getAll()) ?> questions and still counting...
		<? endif; ?>
	</small>
</div>

<? foreach($questions as $question): ?>
	<div class="card mb-3 border-0 border-bottom">
	    <div class="card-body">
			<h4 class="card-title fw-light"><a href="/?q-id=<?= $question["id"] ?>" class="text-decoration-none"><?= htmlspecialchars(ucfirst($question["title"])) ?></a></h4>
			<small class="card-text fw-light">
				Description: <?= !empty($question["description"]) ? htmlspecialchars($question["description"]) : "No description!" ?>
			</small>
	  	</div>
	</div>
<? endforeach; ?>