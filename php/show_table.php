<?php
$s1 = mysqli_connect("localhost", "root", "", "Accessory_Shop");
mysqli_set_charset($s1, "utf8mb4"); 

$s2 = "select * from products";
$s3 = mysqli_query($s1, $s2);

echo "<table border='2px' width='100%' style='text-align:center; background-color:#f0f0f0; border-radius:10px; border:3px solid #6c6c6c; border-collapse:collapse; table-layout:fixed;'>";

echo "<tr style='background-color: #5b0606; color:white; font-weight:bold;'>";
echo "<th style='width:15%;'>کد اکسسوری</th>";
echo "<th style='width:35%;'>نام اکسسوری</th>";
echo "<th style='width:15%;'>قیمت اکسسوری</th>";
echo "<th style='width:15%;'>موجودی اکسسوری</th>";
echo "<th style='width:10%;'>ویرایش</th>";
echo "<th style='width:10%;'>حذف</th>";
echo "</tr>";

while ($s4 = mysqli_fetch_array($s3)) {
    echo "<tr style='border:1px solid #ccc;'>";
    echo "<td style='padding:10px;'>" . $s4['product_code'] . "</td>";
    echo "<td style='padding:10px; word-wrap:break-word; white-space:normal; max-width:200px;'>" . $s4['product_name'] . "</td>";
    echo "<td style='padding:10px;'>" . $s4['product_price'] . "</td>";
    echo "<td style='padding:10px;'>" . $s4['product_count'] . "</td>";
    echo "<td><a style='text-decoration:none; color:red;' href='form_edit_product.php?code=" . $s4['product_code'] . "'>ویرایش</a></td>";
    echo "<td><a style='text-decoration:none; color:red;' href='delete.php?code=" . $s4['product_code'] . "'>حذف</a></td>";
    echo "</tr>";
}
echo "</table>";
?>