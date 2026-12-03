<?php

$options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];
$hostname = "127.0.0.1";
$dbname = 'discuss_db';
$username = 'root';
$password = 'Root@127';
$dsn = "mysql:host=$hostname;dbname=$dbname";

try
{
	$conn = new PDO($dsn, $username, $password, $options);
}
catch (PDOException $e)
{
	die('Error: ' . $e->getMessage());
}