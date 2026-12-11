<?php

class Question
{
	private PDO $pdo;

	public function __construct(PDO $pdo)
	{
		$this->pdo = $pdo;
	}

	public function getAll()
	{
		// todo need to apply paginations
		$stmt = $this->pdo->prepare("SELECT * FROM questions ORDER BY created_at DESC");
		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

	public function findById($id)
	{
		$stmt = $this->pdo->prepare("
		SELECT question.title, question.description, question.created_at,
		user.name AS author_name,
		category.id AS category_id,
		category.name AS category_name
		FROM questions AS question
		JOIN users AS user
		ON user.id = question.user_id
		JOIN categories AS category
		ON category.id = question.category_id
		WHERE question.id=?");

		$stmt->execute([$id]);

		return $stmt->fetch(PDO::FETCH_ASSOC);
	}

	public function findByCategory($category_id)
	{
		$stmt = $this->pdo->prepare("SELECT * FROM questions WHERE category_id=? ORDER BY created_at DESC");
        $stmt->execute([$category_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

	public function findByUser($user_id)
	{
		$stmt = $this->pdo->prepare("SELECT * FROM questions WHERE user_id=? ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

	public function create($title, $description, $user_id, $category_id)
	{
		$stmt = $this->pdo->prepare("INSERT INTO questions(title, description, user_id, category_id) VALUES(?, ?, ?, ?)");
        $stmt->execute([$title, $description, $user_id, $category_id]);
	}

	public function searchByTitle($search)
	{
		$stmt = $this->pdo->prepare("SELECT * FROM questions WHERE title LIKE ? ORDER BY created_at DESC");
        $stmt->execute(["%$search%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

	public function destroy($id)
	{
		$stmt = $this->pdo->prepare("DELETE FROM questions WHERE id=?");
		$stmt->execute([$id]);
	}
}