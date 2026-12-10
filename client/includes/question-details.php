<?php 

require_once './config/db.php'; 
$qId = $_GET["q-id"];

// get question by id includes author name using joins
$stmt = $pdo->prepare("
	SELECT question.title, question.description, question.created_at, user.name AS author_name, category.name AS category_name
	FROM questions AS question
	JOIN users AS user
	ON user.id = question.user_id
	JOIN categories AS category
	ON category.id = question.category_id
	WHERE question.id=?");

$stmt->execute([$qId]);
$question = $stmt->fetch(PDO::FETCH_ASSOC);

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