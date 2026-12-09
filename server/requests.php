<?php

session_start();
$currentUser = $_SESSION["user"] ?? null;

require_once '../config/db.php';

$errors = [];


if (isset($_GET['logout']))
{
    $_SESSION = [];
    session_destroy();
    header('Location: /?login=true&success_message=' . urlencode('Logged out successfully'));
    exit;
}


if ($_SERVER["REQUEST_METHOD"] !== "POST")
{
    header('Location: /');
    exit;
}

if (isset($_POST['register']))
{
	$fullName = trim($_POST["fullName"] ?? "");
	$emailAddress = trim($_POST["emailAddress"] ?? "");
	$securePassword = $_POST["securePassword"] ?? "";

	if ($fullName === "")
	{
		$errors["fullName"] = "Full name required!";
	}

	// validate email and check unique email
	$stmt = $pdo->prepare("SELECT email FROM users WHERE email=?");
	$stmt->execute([strtolower($emailAddress)]);
	$existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!filter_var(strtolower($emailAddress), FILTER_VALIDATE_EMAIL) || $emailAddress === "")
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
		$stmt->execute([$fullName, strtolower($emailAddress), $hashedPassword]);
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
    $_SESSION['user'] = ["id"=>$user["id"], "name"=>$user['name'], "email"=>$user['email']];
    header('Location: /?success_message=' . urlencode('Logged in successfully.'));
    exit;
}



if (isset($_POST['ask']) && $currentUser)
{
    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $categoryId = $_POST["category_id"] ?? "";

    if ($title === "")
    {
        $errors["title"] = "Title required!";
    }

    if (empty($categoryId))
    {
        $errors["category"] = "Select category!";
    }

    if ($errors)
    {
        $old = ["title" => $title, "description" => $description, "categoryId"=>$categoryId];
        header('Location: /?ask=true&' . http_build_query(["errors" => $errors, "old" => $old]));
        exit;
    }

    if (!$errors)
    {
        $stmt = $pdo->prepare("INSERT INTO questions(title, description, user_id, category_id) VALUES(?, ?, ?, ?)");
        $stmt->execute([$title, $description, $currentUser["id"], $categoryId]);
        header('Location: /?success_message=' . urlencode("Question created successfully."));
        exit;
    }
}


if (isset($_POST['message_body']) && $currentUser)
{
    $body = trim($_POST["message_body"] ?? "");
    $questionId = $_POST["question_id"] ?? "";

    if ($body === "")
    {
        header('Location: /?q-id=' . $questionId . '&error_message=' . urlencode("Please write your answer!"));
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO answers(body, question_id, user_id) VALUES(?, ?, ?)");
    $stmt->execute([$body, $questionId, $currentUser["id"]]);
    header('Location: /?q-id=' . $questionId . '&success_message=' . urlencode("Answer posted successfully."));
    exit;
}