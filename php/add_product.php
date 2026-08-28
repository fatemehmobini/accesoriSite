<?php
$s1=mysqli_connect("localhost","root","","Accessory_Shop");
$code=$_POST['product_code'];
$name=$_POST['product_name'];
$price=$_POST['product_price'];
$count=$_POST['product_quantity'];
$s2="insert into products(product_code,product_name,product_price,product_count) values('$code','$name','$price','$count')";
$s3=mysqli_query($s1,$s2);
header('location:show_table.php');


?>