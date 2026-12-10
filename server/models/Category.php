<?php

class Category
{
	private $pdo;

	public function __construct(PDO $pdo)
	{
		$this->pdo = $pdo;
	}

	public function getAllCategories()
	{
		// todo apply count and get only category who has atleast one questions
		$stmt = $this->pdo->prepare("SELECT * FROM categories ORDER BY created_at DESC");
		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
}