<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود موفق</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background-color: #bdc1c8;
            font-family: 'Segoe UI', Tahoma, 'Vazir', sans-serif;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .asli {
            width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
            text-align: center;
            padding: 50px 30px;
        }
        .header {
            background: #6c757d;
            padding: 35px 30px;
            text-align: center;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
            margin: -50px -30px 30px -30px;
        }
        .header h1 {
            font-size: 26px;
            color: white;
            margin-bottom: 8px;
        }
        .success-icon {
            font-size: 80px;
            margin-bottom: 20px;
        }
        .message {
            font-size: 24px;
            font-weight: bold;
            color: #2c7a4d;
            margin-bottom: 15px;
        }
        .sub-message {
            font-size: 16px;
            color: #6c757d;
            margin-bottom: 40px;
        }
        .btn {
            width: 220px;
            height: 50px;
            background-color: #7c0606;
            border: none;
            border-radius: 25px;
            color: #ffffff;
            font-weight: bolder;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn:hover {
            background-color: #a2a2a2;
            transform: scale(1.02);
        }
        a {
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="asli">
        <div class="header">
            <h1>✅ ورود موفق</h1>
        </div>

        <div class="success-icon">🎉</div>
        <div class="message">ورود با موفقیت انجام شد</div>

        <a href="../html/index.php">
            <button class="btn">ورود به صفحه اصلی</button>
        </a>
    </div>
</body>
</html>