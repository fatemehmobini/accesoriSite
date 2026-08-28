<?php
$s1=mysqli_connect("localhost","root","");
$s2="create database Accessory_Shop";
$s3=mysqli_query($s1,$s2);
if($s3) echo " Database Created";
else echo "Error";
?>