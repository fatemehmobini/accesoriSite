<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سوالات متداول</title>
        <link rel="icon" type="image/jpg" href="../images/logo.png">

    <style>
       * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background-color: #bdc1c8;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, 'Vazir', sans-serif;
            padding: 20px;
             padding-top:0px

        }
        .asli {
            width: 750px;
            margin: 100px auto;
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
        }
        .header {
            background: #6c757d;
            padding: 35px 30px;
            text-align: center;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }

        .header h1 {
            font-size: 26px;
            color: white;
            margin-bottom: 8px;
        }
        .header p {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.85);
        }
        .item {
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e9ecef;
        }
        .question {
            font-size: 17px;
            font-weight: 700;
            color: #343a40;
            margin-bottom: 12px;
            align-items: center;
            gap: 10px;
        }
        .answer {
            font-size: 14px;
            color: #6c757d;
            line-height: 1.65;
            padding-right: 30px;
        }
        .section {
            background: #f8f9fa;
            border-radius: 18px;
            padding: 25px;
            margin-top: 25px;
            text-align: center;
            border: 1px solid #e9ecef;
        }
        .text {
            font-size: 15px;
            color: #495057;
            margin-bottom: 10px;
        }
        .contact {
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 20px;
        }
        .btn{
            width: 180px;
            height: 50px;
            background-color: rgb(107, 94, 94);
            border:2px solid rgb(0, 3, 4);
            border-radius: 20px;
            color:#fcfcfc;
            font-weight: bolder;
            font-size: 15px;
        }
        .btn:hover{
            cursor: pointer;
            box-shadow: 3px 3px 18px rgba(255, 255, 255, 0.602);
            border:4px solid rgba(0,3,4);
             background-color: rgba(94, 94, 107, 0.148);
            color: black;

        }
    </style>
</head>
<body>
            <?php include 'header.html'?>

    <div class="asli">
        <div class="header">
            <h1>سوالات متداول</h1>
            <p>شاید جواب سوالات رو اینجا پیدا کردی</p>
        </div>

        <div style="padding: 30px;">
            <div class="item">
                <div class="question">❓آیا امکان بازگشت کالا وجود دارد؟</div>
                <div class="answer">
                    در صورت معیوب بودن محصول پس از تحویل تا 48 ساعت فرصت ارجاع کالا به آدرس فروشگاه فراهم می باشد.
                </div>
            </div>

            <div class="item">
                <div class="question">❓آیا امکان خرید عمده وجود دارد؟</div>
                <div class="answer">بله، برای خرید عمده می‌توانید با بخش فروش فروشگاه تماس بگیرید.</div>
            </div>
            <div class="section">
                <div class="text">جواب سوالات رو پیدا نکردی؟</div>
                <div class="contact">
                    هر موقع که نیاز داشتید می‌توانید با ما تماس بگیرید
                </div>
                <br><br>
                <a href="contact.html" style="text-decoration: none;">
                     <button class="btn">تماس با ما</button>
                </a>
            </div>
        </div>
    </div>
</body>
</html>