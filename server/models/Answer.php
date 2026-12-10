<?php

class Answer
{
	private $pdo;

	public function __construct(PDO $pdo)
	{
		$this->pdo = $pdo;
	}

	public function create($body, $question_id, $user_id)
	{
		$stmt = $this->pdo->prepare("INSERT INTO answers(body, question_id, user_id) VALUES(?, ?, ?)");
    	$stmt->execute([$body, $question_id, $user_id]);
	}

	public function byQuestionId($question_id)
	{
		$stmt = $this->pdo->prepare("
			SELECT answer.body, answer.created_at, user.name AS user_name
			FROM answers AS answer
			JOIN users as user
			ON user.id = answer.user_id
			WHERE question_id=?
		");
		$stmt->execute([$question_id]);
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
}