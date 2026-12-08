<?php

session_start();

require_once '../config/db.php';

$params = ["fullName" => "", "emailAddress" => "", "securePassword" => ""];
$errors = [];

if (isset($_POST['register']))
{
	$params["fullName"] = trim($_POST["fullName"] ?? "");
	$params["emailAddress"] = trim($_POST["emailAddress"] ?? "");
	$params["securePassword"] = $_POST["securePassword"] ?? "";

	if ($params["fullName"] === "")
	{
		$errors["fullName"] = "Full name required!";
	}

	// validate email and check unique email
	$stmt = $pdo->prepare("SELECT email FROM users WHERE email=?");
	$stmt->execute([$params["emailAddress"]]);
	$existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!filter_var($params['emailAddress'], FILTER_VALIDATE_EMAIL) || $params['emailAddress'] === "")
    {
		$errors["emailAddress"] = "Valid email address required!";
    }
    elseif ($existingUser) // if valid email but also in db
    {
		$errors["emailAddress"] = "Email address is already registered!";
    }

    // validate password
    if (strlen($params["securePassword"]) < 6 || $params["securePassword"] === "")
    {
        $errors["securePassword"] = "Password must contain at least 6 characters.";
    }

    if ($errors)
    {
		$old = ["fullName" => $params["fullName"], "emailAddress" => $params["emailAddress"]];
		header('Location: /?register=true&' . http_build_query(["errors" => $errors, "old" => $old]));
		exit;
    }

    // process request
    if (!$errors)
    {
		// convert password into hash
		$hashedPassword = password_hash($params["securePassword"], PASSWORD_DEFAULT);
		$stmt = $pdo->prepare("INSERT INTO users(name, email, password) VALUES(?, ?, ?)");
		$stmt->execute([ucfirst($params['fullName']), strtolower($params['emailAddress']), $hashedPassword]);
		header('Location: /?login=true&success_message=' . urlencode("User registered successfully."));
		exit;
    }
}


if (isset($_POST['login']))
{
    $params['emailAddress'] = strtolower(trim($_POST["emailAddress"] ?? ""));
    $params['password'] = $_POST["securePassword"] ?? "";

    if ($params['emailAddress'] === "" || $params['securePassword'])
    {
		header('Location: /?login=true&error_message=' . urldecode('Enter valid email address and password!'));
		exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$params['emailAddress']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);


    if ($user && password_verify($params['password'], $user['password']))
    {
        $_SESSION['user'] = ["name"=>$user['name'], "email"=>$user['email']];
        header('Location: /?success_message=' . urlencode('Logged in successfully.'));
    }
    else
    {
        header('Location: /?login=true&error_message=' . urlencode('Invalid email/password!'));
        exit;
    }
}



if (isset($_GET['logout']))
{
	session_unset();
	header('Location: /?login=true&success_message=' . urlencode('Logged out successfully'));
}