<?php
session_start();
require 'includes/common.php';

if(!isset($_SESSION['admin_email'])){
    header('location: admin-login.php');
}

$query = "SELECT * FROM users";
$result = mysqli_query($con,$query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
</head>
<body>

<div class="container" style="margin-top:50px;">
<h2>Manage Users</h2>

<table class="table table-bordered">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_array($result)){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['first_name']; ?></td>
<td><?php echo $row['email_id']; ?></td>
<td><?php echo $row['status']; ?></td>

<td>

<?php if($row['status']=='Active'){ ?>

<a href="block-user.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">
Block
</a>

<?php } else { ?>

<a href="unblock-user.php?id=<?php echo $row['id']; ?>" class="btn btn-success">
Unblock
</a>

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>
