<?php 

require_once './config/db.php'; 
require_once './server/models/Question.php';

$questionModel = new Question($pdo);
$cId = filter_input(INPUT_GET, 'c-id', FILTER_VALIDATE_INT);

if ($cId)
{
	$questions = $questionModel->findByCategory($cId);
}
else
{
	$questions = $questionModel->getAll();
}

?>

<div class="text-center">
	<h3 class="mt-3 mb-1 fw-normal">Latest questions</h3>
	<small class="text-muted fw-light">Our forums have total <?= count($questionModel->getAll()) ?> questions and still counting...</small>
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