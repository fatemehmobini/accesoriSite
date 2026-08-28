<?php
$connect = mysqli_connect("localhost","root","","Accessory_Shop");
$sql='delete from products where product_code='.intval($_GET['code']);
$result=mysqli_query($connect,$sql);
header('location:show_table.php');



?>