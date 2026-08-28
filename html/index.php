<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صفحه اصلی</title>
        <link rel="icon" type="image/jpg" href="../images/logo.png">

    <style>
        * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

        .container2
        {
            padding: 40px;
            font-weight: bolder;
            display: flex;
            gap: 30px;
            margin-right: 180px;
        }

        .button:hover
        {   cursor: pointer;
            width: 170px;
            height:60px ;
            border: 1px solid black;
            border-radius: 15px;
         box-shadow: 5px 4px 22px rgba(49, 49, 49, 0.691);
        }

        #list
        {
            width: 100px;
            height: 50px;
        }

        .container3
        {
            font-weight: bolder;
            display: flex;
            gap: 20px;
            margin-right: 50px;
        }
        .off {
            width: 240px;        
            min-height: 380px;   
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(2px);
            border-radius: 2rem;
            box-shadow: 6px 20px 45px -12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 1px solid rgba(223, 223, 28, 0.5);
            display: flex;
            flex-direction: column;
            padding-bottom: 15px;
            align-items: center;
        }

        .off img {
            width: 150px;
            height: 180px;
            object-fit: cover;
            border-radius: 1.5rem 1.5rem 0 0;
        }
        .product-info {
            padding: 12px;
            text-align: center;
            flex-grow: 1;
        }

        .product-title {
            font-size: 1rem;
            font-weight: bold;
            margin: 8px 0;
            color: #333;
        }

        .product-price {
            font-size: 1.1rem;
            font-weight: bold;
            color: #800000;
            margin: 6px 0;
        }

        .product-desc {
            font-size: 0.75rem;
            color: #555;
            margin: 8px 0;
            line-height: 1.4;
        }

        .btn-detail {
            background-color: #800000;
            color: white;
            border: none;
            border-radius: 25px;
            padding: 6px 12px;
            font-size: 0.8rem;
            cursor: pointer;
            margin-top: 8px;
            width: 100%;
        }

        .btn-detail:hover {
            background-color: #a00000;
        }

        .off:hover
        {
         transform: translateY(-8px);
         box-shadow: 4px 30px 70px -12px rgba(0, 0, 0, 0.2);
         border-color: #ffd5d5;

        }
       
    </style>
</head>
<body dir="rtl">

    <?php include 'header.html'?>

    <div >
        <img src="../images/img1.webp" style="width: 1000px; height: 300px; margin-top: 30px;
          border-radius: 20px; align-items: center; margin-right: 160px;">
    </div>
    <br>
    <div> <img src="../images/list.webp" style="width: 40px; height: 40px; margin-right: 50px;"> دسته ها</div>
    
    <div class="container2"> 
           <button class="button" onclick="location.href='bracelet.php'">دستبند <img src="../images/list1.webp" id="list"></button>
           <button class="button" onclick="location.href='necklace.php'">گردنبند <img src="../images/list2.webp" id="list"></button>
           <button class="button" onclick="location.href='earing.php'">گوشواره <img src="../images/list3.webp" id="list"></button>
           <button class="button" onclick="location.href='clips.php'">کلیپس <img src="../images/list4.webp" id="list"></button>
           <button class="button" onclick="location.href='hair.php'">گیره مو <img src="../images/list5.webp" id="list"></button>
          
        </div>
    </div>

    <div> <img src="../images/trend.png" style="width: 40px; height: 40px; margin-right: 50px; :hover{width: 60px;}"> جدیدها </div>
     <br>
    <div class="container3"> 
 <div class="off">
        <img src="../images/trend1.jpg" >
        <div class="product-info">
            <h3 class="product-title">دستبند زنانه مدل ونکلیف </h3>
            <div class="product-price">۲۵۰,۰۰۰ تومان</div>
            <p class="product-desc">یکی از محبوب‌ترین اکسسوری‌های زنانه است که با الهام از طراحی کلاسیک و مدرن برند ونکلیف</p>
            <a href="bracelet6.html"><button class="btn-detail">مشاهده و خرید</button></a>
        </div>
    </div>
           <div class="off">
              <img src="../images/trend2.jpg" >
        <div class="product-info">
            <h3 class="product-title">کانزاشی فلزی مدل مرواریدی </h3>
            <div class="product-price">۵۰۰,۰۰۰ تومان</div>
            <p class="product-desc">ظریف و شیکه که ترکیب فلز براق با مرواریدهای لطیف</p>
            <a href="hair4.html"><button class="btn-detail">مشاهده و خرید</button></a>
        </div>
           </div>
           <div class="off"> <img src="../images/trend33.jpg" >
        <div class="product-info">
            <h3 class="product-title">گوشواره زنانه مدل گل سه بعدی  </h3>
            <div class="product-price">۴۹۸,۰۰۰ تومان</div>
            <p class="product-desc">طراحی الهام‌گرفته از گل، نمادی از لطافت، طراوت و زیبایی</p>
            <a href="earing1.html"><button class="btn-detail">مشاهده و خرید</button></a>
        </div>
    </div>
           <div class="off">
             <img src="../images/trend4.jpg" >
        <div class="product-info">
            <h3 class="product-title">دستبند مردانه بنگل طرح دو لاین خطی </h3>
            <div class="product-price">۶۰۰,۰۰۰ تومان</div>
            <p class="product-desc">تعریف جدیدی از اکسسوری قدرتمند</p>
            <a href="bracelet7.html"><button class="btn-detail">مشاهده و خرید</button></a>
        </div>
           </div>
           <div class="off">
              <img src="../images/neck7.jpg" >
        <div class="product-info">
            <h3 class="product-title">گردنبند دخترانه مدل صدف و مهره</h3>
            <div class="product-price">۳۹۸,۰۰۰ تومان</div>
            <p class="product-desc">کلاسیک و مدرن همزمان</p>
            <a href="necklace7.html"><button class="btn-detail">مشاهده و خرید</button></a>
        </div>
           </div>
    </div><br>
    
    <div> <img src="../images/off.webp" style="width: 40px; height: 40px; margin-right: 50px; :hover{width: 60px;}"> فروش ویژه</div>
     <br>
    <div class="container3"> 
 <div class="off">
        <img src="../images/off5.jpg" >
        <div class="product-info">
            <h3 class="product-title">گوشواره زنانه مدل سنگی سه پله </h3>
            <div class="product-price" style="text-decoration: line-through; font-size: small;">۹۹۸,۰۰۰ تومان</div>
            <div class="product-price">۷۸۰,۰۰۰ تومان</div>
            <p class="product-desc">گوشواره زنانه مدل سنگی سه پله با طراحی شیک و چشم نواز</p>
            <a href="earing2.html"><button class="btn-detail">مشاهده و خرید</button></a>
        </div>
    </div>
           <div class="off">
              <img src="../images/off3.jpg" >
        <div class="product-info">
            <h3 class="product-title">کلیپس زنانه مدل فلزی گل </h3>
            <div class="product-price" style="text-decoration: line-through; font-size: small;">۳۰۰,۰۰۰ تومان</div>
            <div class="product-price">۲۵۰,۰۰۰ تومان</div>
            <p class="product-desc">با گل‌های ظریف حکاکی‌شده و براق جلوه‌ای لوکس و طبیعی</p>
            <a href="clips8.html"><button class="btn-detail">مشاهده و خرید</button></a>
        </div>
           </div>
           <div class="off"> <img src="../images/off2.jpg" >
        <div class="product-info">
            <h3 class="product-title">کانزاشی طرح قلب قلبی </h3>
            <div class="product-price" style="text-decoration: line-through; font-size: small;">۴۶۸,۰۰۰ تومان</div>
            <div class="product-price">۳۵۰,۰۰۰ تومان</div>
            <p class="product-desc">یک اکسسوری موی ظریف و فانتزی است که با طراحی زیبا از قلب‌های کوچک</p>
            <a href="hair6.html"><button class="btn-detail">مشاهده و خرید</button></a>
        </div>
    </div>
           <div class="off">
             <img src="../images/off44.jpg" >
        <div class="product-info">
            <h3 class="product-title">گردنبند دخترانه مدل طوق دو لاین گوی دار </h3>
            <div class="product-price" style="text-decoration: line-through; font-size: small;">۸۰۰,۰۰۰ تومان</div>
            <div class="product-price">۶۸۰,۰۰۰ تومان</div>
            <p class="product-desc">تلفیقی زیبا از سادگی و ظرافت مدرن</p>
            <a href="necklace9.html"><button class="btn-detail">مشاهده و خرید</button></a>
        </div>
           </div>
         <div class="off">
             <img src="../images/off1.jpg" >
              <div class="product-info">
            <h3 class="product-title">دستبند زنجیری مدل دولاین ستاره </h3>
            <div class="product-price" style="text-decoration: line-through; font-size: small;">۴۹۸,۰۰۰ تومان</div>
            <div class="product-price">۳۸۰,۰۰۰ تومان</div>
            <p class="product-desc">ترکیبی بی‌نظیر از ظرافت و جلوه‌ی زیبای آسمانی </p>
            <a href="bracelet8.html"><button class="btn-detail">مشاهده و خرید</button></a>
        </div>
           </div>
          
        </div>
    </div><br>

    <?php include 'futer.html'?>


    
</body>
</html>