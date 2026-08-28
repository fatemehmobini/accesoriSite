<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ارتباط با ما</title>
        <link rel="icon" type="image/jpg" href="../images/logo.png">

    <style>
        * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
        body {
            font-family: Tahoma;
            background: #eee;
            padding: 50px;
            padding-top:0px
        }
        .box {
            width: 1000px;
            margin: 100px auto;
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
        }
        .row {
            display: flex;
            gap: 20px;
            margin-top: 30px;
        }
        .item {
            
            background: #d3d3d3;
            padding: 20px;
            border-radius: 15px;
            flex: 1;
        }
        .item:hover{
            box-shadow: 0 10px 20px rgba(86, 0, 0, 0.641);
            border:2px groove black;
            cursor: pointer;

        }
        h2 {
            margin-bottom: 10px;
        }
        hr {
            margin: 15px 0;
        }
    </style>
</head>
<body>
            <?php include 'header.html'?>

    <div class="box">
        <h2>ارتباط با ما</h2>
        <br><br>
        <div class="row">
            <div class="item">
                <h3>📍دفتر</h3>
                <p>شعبه تهران: پاسدارن، دولت، نبش اختیاریه</p>
                <hr>
                <p>شعبه قم: سالاریه، میدان میثم</p>
            </div>
            <div class="item">
                <h3>📧ایمیل</h3>
                <br>
                <p>info@accessorcienter.com</p>
            </div>
            <div class="item">
                <h3>📞تلفن</h3>
                <p>0253-6709555</p>
                <p>شنبه تا پنجشنبه 8 تا 16</p>
            </div>
        </div>
        <br><br>
    </div>
</body>
</html>