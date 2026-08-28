<?php
$s1=mysqli_connect("localhost","root","","Accessory_Shop");
$s2="create table users(first_name VARCHAR(20),last_name VARCHAR(20),phone_number VARCHAR(20),email VARCHAR(10) , password VARCHAR(20))";
$s3=mysqli_query($s1,$s2);
if($s3) echo "Table Created";
else echo "Error";

?>