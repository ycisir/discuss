<?php

class Category
{
	private $pdo;

	public function __construct(PDO $pdo)
	{
		$this->pdo = $pdo;
	}

	public function getAll()
	{
		// todo apply count and get only category who has atleast one questions
		$stmt = $this->pdo->prepare("SELECT * FROM categories ORDER BY created_at DESC");
		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

	public function getCategoriesWithQuestionsCount()
	{
		$stmt = $this->pdo->prepare("
	        SELECT category.id, category.name, COUNT(question.id) AS question_count
	        FROM categories AS category
	        JOIN questions AS question
	        ON question.category_id = category.id
	        GROUP BY category.id, category.name
	        ORDER BY question_count DESC
	        LIMIT 30
		");

	    $stmt->execute();
	    return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
}