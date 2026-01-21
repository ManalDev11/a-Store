<?php
session_start(); 


if(isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1){
    header("Location: admin.php");
    exit();
}


if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قسم الجوالات - SmartElectro</title>
    <link rel="stylesheet" href="style.css"> 
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #000;
            padding: 20px;
            direction: rtl;
            margin: 0;
        }
        .navbar{
            background-color: #000;
            text-align: center;
            padding: 15px;
        }
        .navbar a{
            color: #fff;
            text-decoration: none;
            font-size: 18px;
            margin-right: 10px;
        }
        .navbar .section-title{
            display: block;
            color: #fff;
            font-size: 22px;
            margin-top: 10px;
            font-weight: bold;
        }
        .products {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            gap: 20px;
        }
        .product {
            background-color: rgb(88, 87, 87);
            border-radius: 10px;
            width: 250px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 8px 30px rgba(0,0,0,0.6);
            border: 1px solid rgba(255,255,255,0.03);
            transition: 0.3s ease;
        }
        .product img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }
        .product:hover{
            transform: scale(1.03);
            box-shadow: 0 0 25px;
            transition: 0.3s ease;
        }
        .product img:hover{
            filter: brightness(1.2);
            transition: 0.3s ease;
        }
        button {
            background: #f7e8e8;
            padding: 20px;
            border-radius: 25px;
            width: 100px;
            margin: auto;
            box-shadow: 0 0 25px #686665;
            border: 2px solid #5e5c5b;
        }
    </style>
</head>
<body>

<header>
    <nav class="navbar">
        <a href="index.php">الصفحة الرئيسية</a>
        <br><br>
        <span class="section-title">قسم الكاميرات</span>
    </nav>
</header>

<div class="products">
    <div class="product">
         <img src="img/DSLR Camera.jpg" alt="iPhone">
            <h3>DSLR Camera</h3>
            <p>الكاميرا :تصوير إحترافي وثبات ممتاز للفيديو</p>
            <p>   البطارية:تدوم طويلاً وتدعم الشحن السريع واللاسلكي</p>
            <p>التصميم:أنيق وفخم بخامات قوية</p>
            <a href="DSLRPecture.php">..Read more</a>
        </div>

        <div class="product">
            <img src="img/Mirrorless Camera.jpg" alt="آيفون 17">
            <h3>Mirrorless Camera</h3>
            <p>الكاميرا:دقة عالية وزوم قوي</p>
            <p>البطارية:بطارية كبيرة تدوم يوم كامل مع شحن سريع</p>
            <p>التصميم:شكل فخم بخامات قوية وشاشة كبيرة وسلسة</p>
            <a href="MirrorlessPecture.php">..Read more</a>
        </div>

        <div class="product">
            <img src="img/Action Camera.jpg" alt="آيفون 17">
            <h3>Action Camera</h3>
            <p>الكاميرا:تصوير واضح بدقة عالية مع ميزات ذكية لتحسين الصور</p>
            <p>البطارية:بطارية قوية تدوم طويلاً مع شحن فائق السرعة</p>
            <p>التصميم:تصميم أنيق وخفيف بشاشة كبيرة وألوان جذابة</p>
            <a href="ActionPecture.php">..Read more</a>
        </div>

        <div class="product">
            <img src="img/Point and Shoot.jpg" alt="آيفون 17">
            <h3>Point and Shoot</h3>
            <p>الكاميرا:كاميرات قوية جداً مع عدسات واسعة وتقريب ممتاز وتصوير ليلي رائع</p>
            <p>البطارية:بطارية موثوقة تدوم لفترة جيدة مع شحن سريع وفعال</p>
            <p>التصميم:تصميم أنيق وفاخر من زجاج أو معدن مع شاشة واضحة وجذابة</p>
            <a href="PointPecture.php">..Read more</a>
        </div>
</div>

<script>
function checkMembership() {
    const isPremium = localStorage.getItem("isPremium");
    if (isPremium === "true") {
        alert("تمت العملية، يمكنك الشراء.");
    } else {
        alert("لا يمكنك الشراء، يجب عليك الانضمام كعضو مميز.");
    }
}
</script>

</body>
</html>