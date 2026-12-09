<?php 

require_once './config/db.php'; 
// todo need to apply paginations
$stmt = $pdo->prepare("SELECT * FROM questions ORDER BY created_at DESC");
$stmt->execute();
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<h3 class="my-3 fw-normal text-center">Latest questions</h3>

<? foreach($questions as $question): ?>
	<div class="card mb-3 border-0 border-bottom">
	    <div class="card-body">
	    	<h4 class="card-title fw-light"><a href="#" class="text-dark text-decoration-none"><?= ucfirst($question["title"]) ?></a></h4>
	    	<small class="card-text fw-light"><?= $question["description"] ?? "No description!" ?></small>
	  	</div>
	</div>
<? endforeach; ?>