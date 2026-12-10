<?php 

require_once './config/db.php'; 
require_once './server/models/Category.php';

$categoryModel = new Category($pdo);
$categories = $categoryModel->getAllCategories();

?>

<select name="category_id" class="form-select">
	<option value="">Select a category</option>
	<? foreach ($categories as $category): ?>
		<option value="<?= $category['id'] ?>"><?= $category['name'] ?></option>
	<? endforeach; ?>
</select>