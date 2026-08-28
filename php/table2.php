<?php

$s1=mysqli_connect("localhost","root","","Accessory_Shop");
$s2="create table comments(  id INT AUTO_INCREMENT PRIMARY KEY , name VARCHAR(100) , email VARCHAR(100) , comment TEXT)";
$s3=mysqli_query($s1,$s2);
if($s3) echo "Table Created";
else echo "Error";

?>
