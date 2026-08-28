<?php
$s1=mysqli_connect("localhost","root","","Accessory_Shop");
$s2="create table products(product_code INT , product_name VARCHAR(50),product_price VARCHAR(50),product_count INT )";
$s3=mysqli_query($s1,$s2);
if($s3) echo "Table  products Created";
else echo "Error";

?>