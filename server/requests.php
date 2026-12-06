<?php

session_start();

require_once '../config/db.php';

$fullName = "";
$emailAddress = "";
$password = "";
$errors = [];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /?register=true');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST")
{
	$fullName = ucfirst(trim($_POST["fullName"] ?? ""));
    $emailAddress = strtolower(trim($_POST["emailAddress"] ?? ""));
    $password = $_POST["securePassword"] ?? "";

    // validate fullname
    if ($fullName === "")
    {
    	$errors[] = "Full name required!";
    }

    // validate email
    if (!filter_var($emailAddress, FILTER_VALIDATE_EMAIL))
    {
    	$errors[] = "Valid email address required!";
    }

    // validate password
    if (strlen($password) < 6)
    {
        $errors[] = "Password must contain at least 6 characters.";
    }

    // process request
    if ($errors)
    {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = ['fullName' => $fullName, 'emailAddress' => $emailAddress];

        header('Location: /?register=true');
        exit;
    }

    // convert password into hash
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users(name, email, password) VALUES(?, ?, ?)");
    $user = $stmt->execute([$fullName, $emailAddress, $hashedPassword]);

    if ($user)
    {
        $_SESSION['success'] = "User registered successfully.";
        $_SESSION['user'] = ["full_name"=>$fullName, "email"=>$emailAddress];
        header('Location: /');
        exit;
    }
}