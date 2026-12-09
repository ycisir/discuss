<?php 

require_once './config/db.php'; 
$qId = $_GET["q-id"];

// get question by id includes author name using joins
$stmt = $pdo->prepare("
	SELECT question.title, question.description, question.created_at, user.name AS author_name 
	FROM questions AS question 
	JOIN users AS user 
	ON user.id = question.user_id 
	WHERE question.id=?");

$stmt->execute([$qId]);
$question = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<small class="fst-italic">By <?= htmlspecialchars(ucwords($question['author_name'])) ?> · <?= date('g:i a', strtotime($question['created_at'])) ?></small>		

<h4 class="fw-light text-primary">
	Question: <?= htmlspecialchars($question["title"]) ?>
</h4>

<p class="text-muted">
	Description: <?= htmlspecialchars($question["description"]) ?>
<p>

<div class="mb-3">
	Answers:
</div>


<div class="">

	<form action="" method="post" novalidate>
		
		<div class="mb-3">
			<textarea rows="3" name="description" class="form-control" value="" placeholder="Write your answer"></textarea>
		</div>

		<div class="mb-3">
			<button type="submit" class="btn btn-primary" name="ask">Post</button>
		</div>

	</form>
</div>