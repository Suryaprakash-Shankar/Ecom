<?php
session_start();
require 'includes/common.php';

$id = $_GET['id'];

$query = "UPDATE users SET status='Active' WHERE id='$id'";

mysqli_query($con,$query);

header('location: admin-users.php');
?>