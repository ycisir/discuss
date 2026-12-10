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
}