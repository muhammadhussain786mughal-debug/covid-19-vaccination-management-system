<?php
$id=$_GET['cart_id'];
include 'connection.php';
$sql="DELETE  FROM `cart` WHERE `cart_id` = '$id' ";
$result=mysqli_query($conn,$sql);
header('location:cart.php');
?>