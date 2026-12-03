<?php


require_once '../config/db.php';

$fullName = "";
$emailAddress = "";
$password = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST")
{
	$fullName = trim($_POST["fullName"] ?? "");
    $emailAddress = trim($_POST["emailAddress"] ?? "");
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
        $errors[] = "Password must contain at least 8 characters.";
    }

    // process request
    if (empty($errors))
    {
    	// convert password into hash
    	$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    	echo $fullName . "<br>";
    	echo $emailAddress . "<br>";
    	echo $password . "<br>";
    }
}