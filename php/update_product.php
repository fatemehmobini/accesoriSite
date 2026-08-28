<?php
$connect = mysqli_connect("localhost","root","","Accessory_Shop");
$sql = 'update products set product_code="'.$_POST['product_code'].'",product_name="'.$_POST['product_name'].'",
product_price="'.$_POST['product_price'].'",
product_count="'.$_POST['product_quantity'].'"
WHERE product_code=' . intval($_GET['code']);
$result = mysqli_query($connect,$sql);
header('location:show_table.php');
?>