<?php
session_start();
require 'includes/common.php';

if(!isset($_SESSION['email'])){
    header('location: index.php');
}

$user_id = $_SESSION['user_id'];

$query = "SELECT users_products.id,
users_products.order_status,
users_products.admin_message,
users_products.cancel_reason,
products.name,
products.price
FROM users_products
JOIN products
ON users_products.item_id = products.id
WHERE users_products.user_id='$user_id'
AND users_products.status='Confirmed'";

$result = mysqli_query($con,$query);
?>

<!DOCTYPE html>
<html>

<head>

<title>My Orders</title>

<link rel="stylesheet"
href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

<style>

body{
background:#f4f6f9;
font-family:Arial;
}

.container{
margin-top:40px;
}

.order-box{
background:white;
padding:30px;
border-radius:15px;
box-shadow:0 0 15px rgba(0,0,0,0.1);
}

h2{
margin-bottom:25px;
font-weight:bold;
}

.table{
background:white;
}

.status{
font-weight:bold;
color:#007bff;
}

.msg{
color:green;
font-weight:bold;
}

.cancel{
color:red;
font-weight:bold;
}

.btn-danger{
border-radius:8px;
}

</style>

</head>

<body>

<div class="container">

<div class="order-box">

<h2>My Orders</h2>

<table class="table table-bordered table-striped">

<tr>

<th>Order ID</th>
<th>Product</th>
<th>Price</th>
<th>Status</th>
<th>Tracking</th>
<th>Cancel Reason</th>
<th>Action</th>

</tr>

<?php while($row=mysqli_fetch_array($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td>₹ <?php echo $row['price']; ?></td>

<td class="status">

<?php

if($row['order_status']==""){
echo "Pending";
}
else{
echo $row['order_status'];
}

?>

</td>

<td class="msg">

<?php
echo $row['admin_message'];
?>

</td>

<td class="cancel">

<?php
echo $row['cancel_reason'];
?>

</td>

<td>

<?php if($row['order_status']!="Cancelled" && $row['order_status']!="Delivered"){ ?>

<a href="cancel-page.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm">
Cancel Order
</a>

<?php } else { ?>

<b>Not Available</b>

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>

</html>