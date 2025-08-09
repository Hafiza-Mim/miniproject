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
			padding: 14px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.4)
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
			<select name="dropdown">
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