<?php
include "includes/common.php";
$query = "SELECT users_products.*, products.name AS product_name FROM users_products JOIN products ON users_products.item_id=products.id WHERE order_status='Shipped' OR order_status='On The Way'";
$result = mysqli_query($con,$query);
?>
<html><body>
<h2>Delivery Partner Panel</h2>
<table border="1" cellpadding="10">
<tr><th>Order ID</th><th>Product</th><th>Status</th><th>Update</th></tr>
<?php while($row=mysqli_fetch_array($result)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['product_name']; ?></td>
<td><?php echo $row['order_status']; ?></td>
<td>
<form method="post" action="update-order.php">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<select name="order_status">
<option>On The Way</option>
<option>Delivered</option>
</select>
<button type="submit">Update</button>
</form>
</td>
</tr>
<?php } ?>
</table>
</body></html>