<?php
include "includes/common.php";

$id = $_POST['id'];
$order_status = $_POST['order_status'];
$admin_message = $_POST['admin_message'];
$cancel_reason = $_POST['cancel_reason'];

$query = "UPDATE users_products SET
order_status='$order_status',
admin_message='$admin_message',
cancel_reason='$cancel_reason'
WHERE id='$id'";

mysqli_query($con,$query);

header('location: admin-orders.php');
?>
