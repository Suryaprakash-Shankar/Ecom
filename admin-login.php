<?php
session_start();
require 'includes/common.php';

if(isset($_POST['login'])){

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM admins
WHERE email='$email'
AND password='$password'";

$result = mysqli_query($con,$query);

if(mysqli_num_rows($result)>0){

$row = mysqli_fetch_array($result);

$_SESSION['admin_id'] = $row['id'];
$_SESSION['admin_email'] = $row['email'];

header('location: admin-orders.php');
}
else{
    echo "Invalid Admin Login";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet"
href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
</head>

<body>

<div class="container" style="margin-top:100px; width:400px;">

<h2>Admin Login</h2>

<form method="POST">

<div class="form-group">
<input type="email" name="email"
class="form-control"
placeholder="Admin Email" required>
</div>

<div class="form-group">
<input type="password" name="password"
class="form-control"
placeholder="Password" required>
</div>

<button type="submit"
name="login"
class="btn btn-primary btn-block">
Login
</button>

</form>

</div>

</body>
</html>
