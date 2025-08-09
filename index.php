<?php

require_once 'connect.php';
$id = $password = $confirmPassword = $name = $email = $userType = ""; 
if($_SERVER["REQUEST_METHOD"]=="POST") {
	$id = test_input($_POST["id"]);
	$password = test_input($_POST["password"]);
	$confirmPassword = test_input($_POST["confirmPassword"]);
	$name = test_input($_POST["name"]);
	$email = test_input($_POST["email"]);
	$userType = isset($_POST["userType"]) ? test_input($_POST["name"]) : "";
}
function test_input($data) {
	return htmlspecialchars(stripslashes((trim($data))));
}

try{
	$stmt = $conn->prepare("
	INSERT INTO registration (id, password, confirmPassword, name, email, userType)
	VALUES (:id, :password, :confirmPassword, :name, :email, :userType)
	");

	$stmt->bindParam(':id', $id);
	$stmt->bindParam(':password', $password);
	$stmt->bindParam(':confirmPassword', $confirmPassword);
	$stmt->bindParam(':name', $name);
	$stmt->bindParam(':email', $email);
	$stmt->bindParam(':userType', $userType);
	
	$stmt->execute();
} catch(PDOException $e) {
	echo "failed".$e->getMessage();
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Mini Project</title>
	<style>
		body{
			min-height: 100vh;
			width: 100%;
			display: flex;
			justify-content: center;
			align-items: center;
		}
		.form{
			display: flex;
			flex-direction: column;
			padding: 30px;
		}
		legend{
			font-size: 1.3rem;
			font-weight: 900;
		}
	</style>
</head>

<body>
	<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])	?>" method="post">
		<fieldset class="form">
			<legend>Registration</legend> 
			ID:
			<input type="number" name="id">
			Password:
			<input type="password" name="password">
			Confirm Password:
			<input type="password" name="confirmPassword">
			Name:
			<input type="text" name="name">
			Email:
			<input type="email" name="email">
			User Type[User/Admin]: <br>
			<select name="userType">
				<option value="user">User</option>
				<option value="admin">Admin</option>
			</select>
			<hr>
			<div>
				<button type="submit">Register</button>
				<a href="login.php">Login</a>
			</div>
		</fieldset>
	</form>
</body>

</html>