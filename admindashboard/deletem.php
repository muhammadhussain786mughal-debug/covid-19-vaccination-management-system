<?php

include 'conn.php';
$id=$_GET['id'];
$sql="DELETE FROM `orderstatus` WHERE id=$id";
$result=mysqli_query($conn,$sql);
header('location:vieworderstatus.php');

?>