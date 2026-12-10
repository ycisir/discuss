<?php

class QuestionValidator
{
	public static function validateAsk(string $title, string $description, int $category_id) : array
	{
		$errors = [];

		if ($title === "")
	    {
	        $errors["title"] = "Title required!";
	    }

	    if (empty($category_id))
	    {
	        $errors["category"] = "Select category!";
	    }

	    return $errors;
	}
}