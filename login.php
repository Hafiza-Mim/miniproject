<!DOCTYPE html>
	<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Login</title>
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
		<form action="user.php" method="post">
			<fieldset class="form">
				<legend>Login</legend>
				User Id:
				<input type="number" name="userid">
				Password:
				<input type="password" name="password">
				<div>
					<input type="checkbox" name="remember me"> Remember Me
				</div>
				<hr>
				<div>
					<button type="submit">Login</button>
					<a href="index.php">Register</a>
				</div>
			</fieldset>
		</form>
	</body>
	</html>