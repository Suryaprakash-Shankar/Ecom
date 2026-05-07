<?php
session_start();
require 'includes/common.php';

if(!isset($_SESSION['email'])){
    header('location: login.php');
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['submit'])){

$name = $_POST['name'];
$street = $_POST['street'];
$town = $_POST['town'];
$city = $_POST['city'];
$district = $_POST['district'];
$state = $_POST['state'];
$country = $_POST['country'];
$pincode = $_POST['pincode'];

$query = "SELECT users_products.*, products.name AS pname
FROM users_products
JOIN products ON users_products.item_id=products.id
WHERE users_products.user_id='$user_id'
AND users_products.status='Added To Cart'";

$result = mysqli_query($con,$query);

while($row=mysqli_fetch_array($result)){

$product_name = $row['pname'];

$update = "UPDATE users_products SET
status='Confirmed',
customer_name='$name',
product_name='$product_name',
street='$street',
town='$town',
city='$city',
district='$district',
state='$state',
country='$country',
pincode='$pincode'
WHERE id='".$row['id']."'";

mysqli_query($con,$update);
}

echo "<script>
// alert('Order Placed Successfully');
window.location='success.php';
</script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Checkout</title>

<link rel="stylesheet"
href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

<style>

body{
background:#f4f6f9;
}

.checkout-box{
background:white;
padding:40px;
border-radius:15px;
margin-top:40px;
box-shadow:0 0 20px rgba(0,0,0,0.1);
}

h2{
font-weight:bold;
margin-bottom:30px;
}

.btn-custom{
background:#007bff;
color:white;
width:100%;
padding:12px;
font-size:18px;
border-radius:10px;
}

</style>

</head>

<body>

<div class="container">

<div class="row">

<div class="col-md-8 col-md-offset-2">

<div class="checkout-box">

<h2>Delivery Address</h2>

<form method="POST">

<div class="form-group">
<label>Full Name</label>
<input type="text" name="name"
class="form-control" required>
</div>

<div class="form-group">
<label>Street</label>
<input type="text" name="street"
class="form-control" required>
</div>

<div class="form-group">
<label>Town</label>
<input type="text" name="town"
class="form-control" required>
</div>

<div class="form-group">
<label>City</label>
<input type="text" name="city"
class="form-control" required>
</div>

<div class="form-group">
<label>District</label>
<input type="text" name="district"
class="form-control" required>
</div>

<div class="form-group">
<label>State</label>
<input type="text" name="state"
class="form-control" required>
</div>

<div class="form-group">
<label>Country</label>
<input type="text" name="country"
class="form-control" required>
</div>

<div class="form-group">
<label>Pincode</label>
<input type="text" name="pincode"
class="form-control" required>
</div>

<button type="submit"
name="submit"
class="btn btn-custom">
Place Order
</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>