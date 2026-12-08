<?php

session_start();

require_once '../config/db.php';

$fullName = "";
$emailAddress = "";
$securePassword = "";
$errors = [];

if (isset($_POST['register']))
{
	$fullName = ucfirst(trim($_POST["fullName"] ?? ""));
	$emailAddress = strtolower(trim($_POST["emailAddress"] ?? ""));
	$securePassword = $_POST["securePassword"] ?? "";

	if ($fullName === "")
	{
		$errors["fullName"] = "Full name required!";
	}

	// validate email and check unique email
	$stmt = $pdo->prepare("SELECT email FROM users WHERE email=?");
	$stmt->execute([$emailAddress]);
	$existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!filter_var($emailAddress, FILTER_VALIDATE_EMAIL) || $emailAddress === "")
    {
		$errors["emailAddress"] = "Valid email address required!";
    }
    elseif ($existingUser) // if valid email but also in db
    {
		$errors["emailAddress"] = "Email address is already registered!";
    }

    // validate password
    if (strlen($securePassword) < 6 || $securePassword === "")
    {
        $errors["securePassword"] = "Password must contain at least 6 characters.";
    }

    if ($errors)
    {
		$old = ["fullName" => $fullName, "emailAddress" => $emailAddress];
		header('Location: /?register=true&' . http_build_query(["errors" => $errors, "old" => $old]));
		exit;
    }

    // process request
    if (!$errors)
    {
		// convert password into hash
		$hashedPassword = password_hash($securePassword, PASSWORD_DEFAULT);
		$stmt = $pdo->prepare("INSERT INTO users(name, email, password) VALUES(?, ?, ?)");
		$stmt->execute([$fullName, $emailAddress, $hashedPassword]);
		header('Location: /?login=true&success_message=' . urlencode("User registered successfully."));
		exit;
    }
}


if (isset($_POST['login']))
{
    $emailAddress = strtolower(trim($_POST["emailAddress"] ?? ""));
    $securePassword = $_POST["securePassword"] ?? "";

    if (!filter_var($emailAddress, FILTER_VALIDATE_EMAIL) || $securePassword === "")
    {
		header('Location: /?login=true&error_message=' . urldecode('Enter valid email address and password!'));
		exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$emailAddress]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);


    if (!$user || !password_verify($securePassword, $user['password']))
    {
        header('Location: /?login=true&error_message=' . urlencode('Invalid email/password!'));
        exit;
    }

    session_regenerate_id(true);
    $_SESSION['user'] = ["name"=>$user['name'], "email"=>$user['email']];
    header('Location: /?success_message=' . urlencode('Logged in successfully.'));
    exit;
}



if (isset($_GET['logout']))
{
    $_SESSION = [];
	session_destroy();
	header('Location: /?login=true&success_message=' . urlencode('Logged out successfully'));
    exit;
}