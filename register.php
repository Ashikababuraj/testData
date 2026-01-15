<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Register</title>
</head>
<body>

	<h1>Register</h1>

	<form method="post" action="registration.php">
    <div style="margin-bottom: 10px;">
    	Name: <input type="text" name="name">
    	<!-- <small style="color: red;">Required</small> -->
    </div>

    <div style="margin-bottom: 10px;">
    	Email: <input type="email" name="email">
    	<!-- <small style="color: red;"></small> -->
	</div>
    <div style="margin-bottom: 10px;">
    	Password: <input type="password" name="password">
		<!-- <small style="color: red;"></small> -->
	</div>

    <input type="submit" name="submit" value="Register">
</form>
<br><br>
	<div>
		<a href="view.php">View Student details</a>
	</div>

</body>
</html>