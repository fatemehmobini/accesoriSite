<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود</title>
        <link rel="icon" type="image/jpg" href="../images/logo.png">

<style>

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        direction: rtl;
        background-color: rgb(255, 255, 255);
        min-height: 100vh;
        
        padding: 20px;
    }
    
        

    form {
        width: 500px;
        height: 450px;
        margin: 0 auto;
        margin-top: 40px;
        padding: 40px 35px;
        background: rgba(189, 190, 190, 0.594);
        border-radius: 20px;
        box-shadow: 5px 5px 18px 20px rgba(29, 29, 30, 0.626);
        font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        text-align: right;
        font-size: 20px;
        color:rgba(0, 0, 0, 0.952);
        
    }
    .text {
        width: 100%;
        padding: 12px 16px;
        margin: 8px 0 25px 0;
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        font-size: 14px;
        font-family: inherit;
        background: #f9f9f9;
    }

    .text:hover {
        border-color: #212121;
        background: #fff;
        box-shadow: 4px 5px 8px rgba(38, 38, 38, 0.877);
        cursor:pointer;
    }

    .text::placeholder {
        color: #bbb;
        font-size: 13px;
    }
    .btn {
    width: 45%;
    height: 45px;
    color: rgba(255, 255, 255, 0.744);
    font-family: 'Times New Roman', Times, serif;
    font-size: 20px;
    border: 2px solid rgba(0, 0, 0, 0.844);
    cursor: pointer;
    border-radius: 5px;
}

    .btn:hover{
         box-shadow: 4px 4px 8px rgba(46, 46, 46, 0.89);
         font-size:20px;
         border-radius: 20px;
         color:rgb(255, 255, 255);
         font-weight: bolder;
         
    }
</style>
  
</head>
<body style="direction: rtl;">
        <?php include 'header.html'?>

<form action="../php/insertTable2.php" method="post">
نام کاربری:
<br>
<input class="text" type="text" name="name" placeholder="">
<br>
 ایمیل:
<br>
<input class="text" type="email" name="email" placeholder="sara45@gmail.com">
<br><br>
نظر شما :
<br>
<textarea name="comment" rows="5" cols="57"  style="resize:none;"  placeholder="نظر خود را وارد کنید"></textarea>
<br><br>
<input type="submit" class="btn" value="ورود" style="background-color: rgb(96, 96, 96); margin-right: 100px;" >
<br><br><br>
</form>
</div>
</body>
</html>