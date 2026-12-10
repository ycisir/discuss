<?php 

require_once './config/db.php';
require_once './server/models/Question.php';

// $qId = $_GET["q-id"];

$questionModel = new Question($pdo);
$id = filter_input(INPUT_GET, 'q-id', FILTER_VALIDATE_INT);
$question = $id ? $questionModel->getQuestionById($id) : false;

if (!$question) {
	exit("Question not found!");
}

?>

<div class="mb-3">
	<small class="fst-italic">By <?= htmlspecialchars(ucwords($question['author_name'])) ?> · <?= date('g:i a', strtotime($question['created_at'])) ?></small>

	<h4 class="fw-light text-primary">
		Question: <?= htmlspecialchars($question["title"]) ?>
	</h4>

	<small class="text-muted">
		Category: <?= htmlspecialchars($question["category_name"]) ?>
	</small>

	<p class="text-muted">
		Description: <?= !empty($question["description"]) ? htmlspecialchars($question["description"]) : "No description!" ?>
	<p>
</div>

<div class="mb-3">
	Answers:
</div>

<? if ($currentUser): ?>

	<form action="./server/requests.php" method="post" novalidate>
		<input type="hidden" name="question_id" value="<?= $qId ?>">
		<div class="mb-3">
			<textarea rows="3" name="message_body" class="form-control" value="" placeholder="Write your answer"></textarea>
		</div>

		<div class="mb-3">
			<button type="submit" class="btn btn-primary">Post</button>
		</div>

	</form>
<? else: ?>
	<p class="text-center text-muted small">Register/Login to answer this question.</p>
<? endif; ?>