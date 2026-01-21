<?php
include 'header.php'; 
?>

<div class="content">
    <div class="text">
        <h2>STORE</h2>
        <p>
            متجر متخصص في بيع أحدث الأجهزة الإلكترونية بجودة عالية وخدمة مميزة يوفر متجرنا تشكيلة من الأجهزة الإلكترونية مثل: جوالات - لابتوبات - كاميرات.
            يمكنك تصفح جميع المنتجات وإذا رغبت بالشراء يمكنك الانضمام كعضو مميز.
        </p>
        <?php if(!isset($_SESSION['user_id'])): ?>
            <a href="login.php"><button class="category-btn">الانضمام كعضو مميز</button></a>
        <?php else: ?>
            <a href="logout.php?to=index"><button class="category-btn">تسجيل الخروج</button></a>
        <?php endif; ?>
    </div>

    <div class="img">
        <img src="imges/Apple Phone.jpg" alt="">
    </div>
</div>
 <style>
        *{
    padding: 0;
    margin: 0;
    font-family: sans-serif;
}
body{
    background: linear-gradient(#111,#222);
    height: 100vh;
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
}


.container{
    width: 80%;
    height: 80%;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 20px;
}
nav{
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 80%;
    margin: auto;
    padding: 2opx;
}
nav .logo{
    color: #fff;
    text-decoration: none;
    font-size: 32px;
    text-transform: uppercase;
    letter-spacing: 3px;
    font-weight: 700;
}
nav ul li{
    display: inline-block;
    margin: 0 6px;
}
nav ul li a{
    color: #fff;
    text-decoration: none;
    font-size: 18px;
    font-weight: 500;
}
nav ul li a:hover{
    color: #e80202;
}
.content{
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 100%;
    width: 80%;
    margin: auto;
}
.content .text{
    color: #fff;
    width: 40%;
}
.content .text h2{
    font-size: 40px;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 2px;
}
.content .text p{
    font-size: 18px;
    line-height: 25px;
    margin: 10px;
    letter-spacing: 1px;
}
        body::after{
    content: '';
    width: 100%;
    height: 100%;
    background:  #4e3e7aff;
    position: absolute;
    z-index: -1;
    clip-path: circle(40% at right 70%);
}
 button {
            background-color:rgba(255,255, 255, 0.2);
            color:#fff;
            padding: 15px 30px;
            font-size: 8px;
            border:2px solid #fff;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        button:hover{
            background-color: rgb(255, 255,255,0.5);
            transform: scale(1.05);
            box-shadow: 0 0 15px rgb(255, 255, 255,0.7);
        }
        button:active{
            transform: scale(0.95);
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }
        
      
    </style>