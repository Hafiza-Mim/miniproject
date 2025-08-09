<?php
$servername = "localhost";
$username = "root";
$password = "";

try {
	$conn = new PDO("mysql: host=$servername; dbname=my_mini_project", $username, $password);
	$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	// echo "connected";
} catch(PDOException $e) {
	echo "failed".$e->getMessage();
}
?>