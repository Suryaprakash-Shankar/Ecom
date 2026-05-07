<?php

include "includes/common.php";

$id = $_POST['id'];

$reason = "";

if(isset($_POST['reason'])){
    $reason = $_POST['reason'];
}

if($_POST['custom_reason']!=""){
    $reason = $_POST['custom_reason'];
}

$query = "UPDATE users_products SET

order_status='Cancelled',
user_cancel_reason='$reason'

WHERE id='$id'";

mysqli_query($con,$query);

header('location: my-orders.php');

?>


