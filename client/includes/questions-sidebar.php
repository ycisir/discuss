<?php

// todo use getQuestionsByCategory in Quesition model
require_once './config/db.php';
require_once './server/models/Question.php';

$questionModel = new Question($pdo);

// got this from question-details $question["category_id"] which i got from joins in findById in Question model
// and $id is the current question id also got it from question-details
$relatedQuestions = $questionModel->findByCategory($question["category_id"]);

?>

<h3 class="my-3 fw-normal">More questions from <?= $question["category_name"] ?></h3>

<ul class="list-group">
	<? foreach($relatedQuestions as $relatedQuestion): ?>
		<? if ($relatedQuestion["id"] === $id) continue; ?>
		<li class="list-group-item align-items-center border-0">
			<a href="?q-id=<?= $relatedQuestion["id"] ?>" class="text-decoration-none"><?= htmlspecialchars(ucfirst($relatedQuestion["title"])) ?></a>
		</li>
	<? endforeach; ?>
</ul>