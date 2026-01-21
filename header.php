<?php
session_start(); 


if(isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1){
    header("Location: admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>SmartElectro</title>
    <link rel="stylesheet" href="style.css">
    <style>
        *{padding:0;margin:0;font-family:sans-serif;}
        body{background: linear-gradient(#111,#222);height:100vh;width:100%;display:flex;justify-content:center;align-items:center;}
        .container{width:80%;height:80%;background: rgba(255, 255, 255, 0.1);border-radius: 20px;}
        nav{display:flex;justify-content:space-between;align-items:center;width:80%;margin:auto;padding:20px;}
        nav .logo{color:#fff;text-decoration:none;font-size:32px;text-transform:uppercase;letter-spacing:3px;font-weight:700;}
        nav ul li{display:inline-block;margin:0 6px;}
        nav ul li a{color:#fff;text-decoration:none;font-size:18px;font-weight:500;}
        nav ul li a:hover{color:#e80202;}
        button{background-color:rgba(255,255,255,0.2);color:#fff;padding:15px 30px;font-size:14px;border:2px solid #fff;border-radius:10px;cursor:pointer;transition: all 0.3s ease;}
        button:hover{background-color: rgba(255,255,255,0.5);transform: scale(1.05);}
        button:active{transform: scale(0.95);}
    </style>
</head>
<body>
    <div class="container">
        <nav>
            <a class="logo" href="index.php">SmartElectro</a>
            <a href="cart.php">🛒 السلة</a>
            
            <ul class="nav-list">
                <li><a href="phones.php"><button class="category-btn">جوالات</button></a></li>
                <li><a href="laptops.php"><button class="category-btn">لابتوبات</button></a></li>
                <li><a href="cameras.php"><button class="category-btn">كاميرات</button></a></li>
            </ul>
        </nav>