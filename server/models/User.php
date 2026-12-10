<?php

class User
{
	private $pdo;

	public function __construct(PDO $pdo)
	{
		$this->pdo = $pdo;
	}

	public function emailExists($email)
	{
		$stmt = $this->pdo->prepare("SELECT 1 FROM users WHERE email=? LIMIT 1");
		$stmt->execute([$email]);
		return $stmt->fetchColumn();
	}

	public function register($fullname, $email, $password)
	{
		$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
		$stmt = $this->pdo->prepare("INSERT INTO users(name, email, password) VALUES(?, ?, ?)");
		$stmt->execute([$fullname, $email, $hashedPassword]);
	}

	public function findByEmail($email)
	{
		$stmt = $this->pdo->prepare("SELECT id, name, email, password FROM users WHERE email=?");
	    $stmt->execute([$email]);
	    return $stmt->fetch(PDO::FETCH_ASSOC);
	}
}