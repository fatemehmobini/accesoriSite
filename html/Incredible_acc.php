<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>اکسسوری شگفت انگیز روز</title>
<link rel="icon" type="image/jpg" href="../images/logo.png">
<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:tahoma;
}
body{
display:flex;
justify-content:center;
align-items:center;
padding:20px;
}

.card{
width:800px;
background:white;
border-radius:20px;
overflow:hidden;
box-shadow:5px 10px 25px rgba(242, 0, 0, 0.754);
border-top: 2px groove purple;
border-bottom: 2px groove purple;
border-left: 2px groove rgb(46, 46, 46);
border-right: 2px groove rgb(46, 46, 46);
}

.header{
background:#4b0000d8;
color:white;
text-align:center;
padding:25px;
padding-bottom: 0;
}

.header h1{
font-size:30px;
}

.weather{
background:#8c8c8c;
padding:12px;
text-align:center;
font-weight:bold;
color:#000000;
}

.img-box{
padding:20px;
text-align:center;
}

.img-box img{
width:260px;
height:260px;
object-fit:cover;
border-radius:15px;
border:4px solid #800020;
}

.content{
padding:20px;
text-align:center;
}

.content h2{
color:#6dfb00;
margin-bottom:15px;
}

.content p{
line-height:30px;
color:#555;
margin-bottom:20px;
}

.price-box{
margin-bottom:20px;
}

.old-price{
display:block;
font-size:16px;
color:#888;
text-decoration:line-through;
margin-bottom:5px;
}

.new-price{
display:block;
font-size:24px;
font-weight:bold;
color:#008000;
}

.buy-btn{
display:inline-block;
background:#800020;
color:white;
padding:12px 30px;
text-decoration:none;
border-radius:30px;
}
.buy-btn:hover{
background:#a91f47;
cursor:pointer;
box-shadow:2px 5px 10px rgb(91, 0, 116);
}
button{
background:rgba(0, 86, 35, 0.867);
backdrop-filter:blur(5px);
border:1px solid rgba(255,255,255,0.7);
padding:14px 30px;
font-size:18px;
color:white;
cursor:pointer;
width:30%;
text-shadow:2px 3px 5px rgba(200,200,200,0.8);
border-radius:10px;
height:40px;
}
button:hover{
box-shadow:3px 5px 15px rgba(0, 45, 18, 0.866);
}

.suggest{
padding:15px;
text-align:center;
background:#4b0000d8;
color:#ffffff;
}
</style>
</head>

<body>


<div class="card">
<div class="header">
<h1>اکسسوری شگفت انگیز روز</h1>
</div>
<div class="suggest">
پیشنهاد بر اساس آب و هوا
</div>
<div class="weather" id="weather"></div>
<div class="img-box">
<img id="image" src="">
</div>
<div class="content">
<h2 id="name"></h2>
<p id="description"></p>
<div class="price-box">
<span class="old-price" id="oldPrice"></span>
<span class="new-price" id="newPrice"></span>
</div>
<br>
<a id="buy" class="buy-btn">
همین حالا بخر
</a>
<br><br><br>
<a href="index.php">
<button type="submit">بازگشت</button>
</a>
</div>
<br>
</div>

<script>
const products = [
{
weather:"🌧️ بارانی",
name:"گردنبند مدل طوق دو لاین گوی دار",
desc:"انعکاس و ایجاد رنگین کمان زیبا در هوای بارانی",
oldPrice:"۷۹۸,۰۰۰ تومان",
newPrice:"۶۸۰,۰۰۰ تومان",
image:"../images/neck9.jpg",
link:"necklace9.html"
},

{
weather:"☁️ ابری",
name:"گوشواره زنانه مدل اشکی میخی",
desc:"گوشواره سفید، انتخابی ساده و هماهنگ با حال‌وهوای ابری.",
oldPrice:"۱,۲۹۸,۰۰۰تومان",
newPrice:"۷۹۸,۰۰۰ تومان",
image:"../images/earing9.jpg",
link:"earing9.html"
},

{
weather:"❄️ سرد",
name:"کلیپس زنانه پشمی طرح تاج",
desc:"کلیپسی محکم،عدم پخش مو با وزش باد",
oldPrice:"۳۹۸,۰۰۰ تومان",
newPrice:"۲۹۸,۰۰۰ تومان",
image:"../images/clips1.jpg",
link:"clips1.html"
},
{
weather:"🔥 گرم",
name:"کانزاشی طرح قلب قلبی",
desc:"گیره مو، اکسسوری ایده‌آل برای روزهای گرم؛ زیبا، راحت و کاربردی",
oldPrice:"۴۹۸,۰۰۰ تومان",
newPrice:"۳۵۰,۰۰۰ تومان",
image:"../images/off2.jpg",
link:"hair6.html"
}
];
const randomProduct =products[Math.floor(Math.random() * products.length)];
document.getElementById("weather").innerHTML ="وضعیت هوا: " + randomProduct.weather;
document.getElementById("name").innerHTML =randomProduct.name;
document.getElementById("description").innerHTML =randomProduct.desc;
document.getElementById("oldPrice").innerHTML ="قیمت اصلی: " + randomProduct.oldPrice;
document.getElementById("newPrice").innerHTML ="قیمت با تخفیف: " + randomProduct.newPrice;
document.getElementById("image").src =randomProduct.image;
document.getElementById("buy").href =randomProduct.link;
</script>
</body>
</html>
