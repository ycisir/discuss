<?php

class UserValidator
{
	public static function validateRegistration(string $fullname, string $email, string $password, User $user) : array
	{
		$errors = [];

		if ($fullname === "")
		{
			$errors["fullName"] = "Full name required!";
		}

		// validate email and check unique email
	    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $email === "")
	    {
			$errors["emailAddress"] = "Valid email address required!";
	    }
	    elseif ($user->emailExists($email)) // if valid email but also in db
	    {
			$errors["emailAddress"] = "Email address is already registered!";
	    }

	    // validate password
	    if (strlen($password) < 6 || $password === "")
	    {
	        $errors["securePassword"] = "Password must contain at least 6 characters.";
	    }

	    return $errors;
	}

	public static function validateLogin(string $email, string $password) : string
	{
		$error = "";

		if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "")
    	{
    		$error = "Enter valid email address and password!";
    	}

    	return $error;
	}
}