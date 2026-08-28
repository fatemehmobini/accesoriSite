<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s1 = mysqli_connect("localhost", "root", "", "Accessory_Shop");
    
    $name = $_POST['name'];
    $email = $_POST['email'];
    $comment = $_POST['comment'];
    
    $stmt = mysqli_prepare($s1, "INSERT INTO comments (name, email, comment) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $comment);
    
    if (mysqli_stmt_execute($stmt)) {
        ?>
        <!DOCTYPE html>
        <html lang="fa">
        <head>
            <meta charset="UTF-8">
            <title>ثبت نظر</title>
            <style>
                body { font-family: Tahoma; direction: rtl; background: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
                .container { background: #fff; padding: 50px; border-radius: 15px; text-align: center; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
                .icon { font-size: 80px; color: #28a745; }
                h1 { color: #28a745; }
                a { display: inline-block; background: #8d0404; color: #fff; padding: 12px 30px; border-radius: 5px; text-decoration: none; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="icon">✅</div>
                <h1>نظر شما با موفقیت ثبت شد!</h1>
                <a href="../html/index.php">بازگشت به صفحه اصلی </a>
            </div>
        </body>
        </html>
        <?php
    } else {
        echo "خطا در ثبت نظر: " . mysqli_error($s1);
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($s1);
} else {
    header("Location: .php");
    exit;
}
?>