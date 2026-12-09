<?php 

require_once './config/db.php'; 

$stmt = $pdo->prepare("SELECT * FROM categories");
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<select name="category_id" class="form-select">
	<option value="">Select a category</option>
	<? foreach ($categories as $category): ?>
		<option value="<?= $category['id'] ?>"><?= $category['name'] ?></option>
	<? endforeach; ?>
</select>