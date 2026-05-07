<?php
include "includes/common.php";

$query = "SELECT users_products.*,
users.first_name,
products.name AS product_name
FROM users_products
JOIN users ON users_products.user_id=users.id
JOIN products ON users_products.item_id=products.id
WHERE users_products.status='Confirmed'";

$result = mysqli_query($con,$query);
?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Order Control</title>

<link rel="stylesheet"
href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

<style>

body{
background:#f4f6f9;
}

.container-box{
background:white;
padding:30px;
margin-top:30px;
border-radius:15px;
box-shadow:0 0 15px rgba(0,0,0,0.1);
}

table{
background:white;
}

h2{
margin-bottom:25px;
font-weight:bold;
}

</style>

</head>

<body>

<div class="container">

<div class="container-box">

<h2>Admin Order Control</h2>

<table class="table table-bordered table-striped">

<tr>
<th>Order ID</th>
<th>User</th>
<th>Product</th>
<th>Address</th>
<th>Status</th>
<th>Update</th>
</tr>

<?php while($row=mysqli_fetch_array($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['first_name']; ?></td>

<td><?php echo $row['product_name']; ?></td>

<td>

<?php
echo $row['street'].", ";
echo $row['town'].", ";
echo $row['city'].", ";
echo $row['district'].", ";
echo $row['state'].", ";
echo $row['country']." - ";
echo $row['pincode'];
?>

</td>

<td><?php echo $row['order_status']; ?></td>

<td>

<form method="post" action="update-order.php">

<input type="hidden"
name="id"
value="<?php echo $row['id']; ?>">

<select name="order_status" class="form-control">

<option>Shipped</option>
<option>On The Way</option>
<option>Delivered</option>
<option>Cancelled</option>

</select>

<br>

<textarea
name="admin_message"
class="form-control"
placeholder="Parcel tracking update"></textarea>

<br>

<textarea
name="cancel_reason"
class="form-control"
placeholder="Cancel reason"></textarea>

<br>

<button type="submit"
class="btn btn-primary btn-block">
Update
</button>

</form>


</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>

</html>