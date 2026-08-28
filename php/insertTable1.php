<?php
$s1 = mysqli_connect("localhost", "root", "", "Accessory_Shop");
if (!$s1) {
    die("خطا در اتصال: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $family = $_POST['family'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        die("رمز عبور و تکرار آن مطابقت ندارند.");
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $s2 = "INSERT INTO users (first_name, last_name, phone_number, email, password) 
           VALUES ('$name', '$family', '$mobile', '$email', '$hashed_password')";
    $s3 = mysqli_query($s1, $s2);

    if ($s3) {
        header("Location: user.php?success=1");
        exit();
    } else {
        echo "خطا در ثبت نام: " . mysqli_error($s1);
    }
} else {
    header("Location: ../html/register_form.html");
    exit();
}

mysqli_close($s1);
?>