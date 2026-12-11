<?php

session_start();
$currentUser = $_SESSION["user"] ?? null;

require_once '../config/db.php';
require_once './models/User.php';
require_once './models/Question.php';
require_once './models/Answer.php';
require_once './validators/UserValidator.php';
require_once './validators/QuestionValidator.php';


$userModel = new User($pdo);
$questionModel = new Question($pdo);
$answerModel = new Answer($pdo);

$uId = filter_input(INPUT_GET, 'u-id', FILTER_VALIDATE_INT);

// check if user is logged-in and question is created-by logged-in user and have question-id then perform delete
if (isset($_GET['delete']) && $currentUser && $uId === $currentUser["id"])
{
    $questionModel->destroy($_GET['delete']);
    header("Location: /?u-id=$uId&success_message=" . urlencode('Question deleted successfully'));
    exit;
}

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
	$emailAddress = strtolower(trim($_POST["emailAddress"] ?? ""));
	$securePassword = $_POST["securePassword"] ?? "";

    $errors = UserValidator::validateRegistration($fullName, $emailAddress, $securePassword, $userModel);

    if ($errors)
    {
		$old = ["fullName" => $fullName, "emailAddress" => $emailAddress];
		header('Location: /?register=true&' . http_build_query(["errors" => $errors, "old" => $old]));
		exit;
    }

    // process request
    if (!$errors)
    {
		$userModel->register($fullName, $emailAddress, $securePassword);
		header('Location: /?login=true&success_message=' . urlencode("User registered successfully."));
		exit;
    }
}


if (isset($_POST['login']))
{
    $emailAddress = strtolower(trim($_POST["emailAddress"] ?? ""));
    $securePassword = $_POST["securePassword"] ?? "";

    $error = UserValidator::validateLogin($emailAddress, $securePassword);

    if ($error)
    {
		header('Location: /?login=true&error_message=' . urldecode($error));
		exit;
    }

    $user = $userModel->findByEmail($emailAddress);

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
    $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);

    $errors = QuestionValidator::validateAsk($title, $description, $categoryId);

    if ($errors)
    {
        $old = ["title" => $title, "description" => $description];
        header('Location: /?ask=true&' . http_build_query(["errors" => $errors, "old" => $old]));
        exit;
    }

    if (!$errors)
    {
        $questionModel->create($title, $description, $currentUser["id"], $categoryId);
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

    $answerModel->create($body, $questionId, $currentUser["id"]);
    header('Location: /?q-id=' . $questionId . '&success_message=' . urlencode("Answer posted successfully."));
    exit;
}