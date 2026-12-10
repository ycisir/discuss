<?php

require_once './config/db.php';
require_once './server/models/Answer.php';

$answerModel = new Answer($pdo);
// dont confuse with $id
// this $id comes from index.php page to question.php then question-details.php
// we are using answer.php as partial under includes folder and we include this partial in question-details.php where $id exists
$answers = $answerModel->byQuestionId($id)

?>

<div class="mb-3">
	<h6 class="text-bold mb-0">Answers:</h6>
	<a href="/?q-id=<?= $id ?>" style="font-size: 12px;">refresh</a>
	<? if ($answers): ?>
		<ul class="bg-light rounded py-2">
			<? foreach ($answers as $answer): ?>
				<li class="list-group-item fw-light small mb-1">
					<u><?= strtolower($answer["user_name"]) ?></u>:
					<span><?= $answer["body"] ?></span>
					<p style="font-size: 11px;" class="m-0"><?= date('g:i a', strtotime($answer['created_at'])) ?></p>
				</li>
			<? endforeach; ?>
		</ul>
	<? else: ?>
		<small class="text-muted">There's no answers post one!</small>
	<? endif; ?>
</div>