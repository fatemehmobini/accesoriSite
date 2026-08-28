<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فرم ثبت نام</title>
        <link rel="icon" type="image/jpg" href="../images/logo.png">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #ffffff;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, 'Vazir', sans-serif;
            padding: 20px;
        }
        
        
        form {
        margin-top: 80px;
        width: 900px;
        height: 460px;
        margin: 50px auto;
        padding: 40px 35px;
        background: rgba(230, 228, 228, 0.637);
        border-radius: 20px;
        box-shadow: 3px 3px 18px 14px #4f0000 ;
        font-family:'Times New Roman', Times, serif;
        text-align: right;
        font-size: 20px;
        color:rgb(8, 8, 8);
        
    }
    .forrm
    {
        display: flex;
        gap: 30px;
    }
        .stl1 {
            width: 280px;
            height: 40px;
            padding: 10px 10px;
            margin: 6px 0 20px 0;
            margin-right: 80px;
            border: 2px groove #575757;
            border-radius: 12px;
            font-size:20px;
            font-family: inherit;
            background: #f8fafc;
            color: rgb(1, 1, 1);
            box-shadow: 3px 8px 40px rgba(152, 152, 153, 0.394);

        }

        .stl1:focus {
            cursor: pointer;
        }

        .stl1:hover {
          
            border-color: #310101;
            border-radius:24px;
            color: black;
            border: 2.5px groove #2b2a2a;
            box-shadow: 3px 8px 40px rgba(34, 34, 35, 0.671);

           
        }

        .btn {
        width: 180px;
        height: 45px;
        color: rgba(252, 252, 252, 0.992);
        font-family: 'Times New Roman', Times, serif;
        font-size: 20px;
        border: 1px groove rgba(254, 254, 254, 0.716);
        cursor: pointer;
        border-radius: 10px;
        font-weight: bold;
        margin-right:320px;
        background-color: #006b29c1;
        }

        .btn:hover{
         box-shadow: 5px 4px 8px rgba(5, 132, 20, 0.691);
         font-size:23px;
         border-radius: 10px;
         color:#ffffff;
         background-color: #0a622cac;
         
    }
        input::placeholder {
            font-size: 15px;
            color: #9c9d9c;
            font-size: 17px;
        }
       
    </style>
</head>
<body>
         <?php include 'header.html'?>

    <form action="../php/insertTable1.php" method="post">
      <label style="text-align: center;align-items: center;margin-right:250px;color: #260116ac;font-size: 40px;font-family: Arial, Helvetica, sans-serif;font-weight: bolder;"> * فرم ثبت نام در سایت*</label>
       <br><br>
       <div class="forrm">
        <div >
        نام
        <br>
        <input type="text" name="name" class="stl1" required >
        <br>
        نام خانوادگی
        <br>
        <input type="text" name="family" class="stl1" required >
        <br>
        شماره همراه
        <br>
        <input type="text" name="mobile" placeholder="0912*******" class="stl1" maxlength="11" required>
        <br>
    </div>
    <div>
        ایمیل
        <br>
        <input type="email" name="email" placeholder="example@gmail.com" class="stl1" required>
        <br>
        رمز عبور
        <br>
        <input type="password" name="password" class="stl1" required>
        <br>
        تکرار رمز عبور
        <br>
        <input type="password"  name="confirm_password" placeholder="رمز خود را دوباره وارد کنید" class="stl1" required>
        <br>
    </div>
    </div>
        <input type="submit"  class="btn" value="ثبت نام">
    </form>
</div>
</body>
</html>