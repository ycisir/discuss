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
		All questions
	</h3>

	<small class="text-muted fw-light">
		Our forums have total <?= count($questionModel->getAll()) ?> questions and still counting...
	</small>
</div>

<? foreach ($questions as $question): ?>
    <div class="card mb-3 border-0 border-bottom">
        <div class="card-body">
            <div class="d-flex align-items-start">
                <h4 class="card-title fw-light mb-0">
                    <a href="/?q-id=<?= $question["id"] ?>" class="text-decoration-none">
                        <?= htmlspecialchars(ucfirst($question["title"])) ?>
                    </a>
                </h4>

                <!-- check if user is logged-in and have visited user-id and visited user id is equal to logged-in user id then show delete button -->
                <? if ($currentUser && $uId && $uId === $currentUser["id"]): ?>
                    <a href="./server/requests.php?delete=<?= $question["id"] ?>&u-id=<?= $uId ?>"
                       class="text-danger ms-auto small text-decoration-none" onclick="return confirm('Are you sure you want to delete this question?');">
                        Delete
                    </a>
                <? endif; ?>
            </div>

            <small class="card-text fw-light d-block mt-2">
                Description: <?= !empty($question["description"]) ? htmlspecialchars($question["description"]) : "No description!" ?>
            </small>
        </div>
    </div>
<? endforeach; ?>