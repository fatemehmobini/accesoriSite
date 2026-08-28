<?php
$connect=mysqli_connect("localhost","root","","Accessory_Shop");
$sql='update products set product_code="'.$_POST['product_code'].'",product_name="'.$_POST['product_name'].'",product_price="'.$_POST['product_porice'].' ,product_count="'.$_POST['product_quantity'].' ,  where product_code='.intval($_POST['product_code']);
$result=mysqli_query($connect,$sql);
header('location:form_insert_product.php');



?>