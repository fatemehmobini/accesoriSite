<?php
session_start();
$connect = mysqli_connect("localhost","root","","Accessory_Shop");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $password = $_POST["password"];
$sql = "select * from users where first_name='$name' and password='$password'";
    $result = mysqli_query($connect, $sql);
    if (mysqli_num_rows($result) == 0) {
    echo "کاربری با این اطلاعات وجود ندارد. لطفا از صحت اطلاعات مطمئن شوید یا ثبت نام کنید.";
    exit();
    }
    $user = mysqli_fetch_assoc($result);
    $_SESSION["first_name"] = $user["first_name"];
    $_SESSION["password"] = $user["password"];
    if ($user["first_name"] == "admin" && $user["password"] == "admin") {
        header("Location: admin.php");
    } else {
        header("Location:user.php");
    }

    exit();
}
?>