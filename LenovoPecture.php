<?php
session_start();

// إذا المستخدم غير مسجل دخول → رجعيه للصفحة الرئيسية
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}
?>
<!doctype html>
<html lang="ar">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>iPhone - SmartElectro</title>

  <style>
    :root{
      --bg1: #0f172a;
      --accent: #d8a21a;
      --card-bg: rgba(255,255,255,0.06);
      --max-width: 900px;
    }

    html,body{
      margin:0;
      font-family: Arial, sans-serif;
      background: #000;
      color:#fff;
      padding: 20px;
      direction: rtl;
    }

    .navbar{
        background-color: #000;
        text-align: center;
        padding: 15px;
        position: relative;
    }
    .navbar a{
        color: #fff;
        text-decoration: none;
        font-size: 18px;
        margin-right: 10px;
    }

    .container{
      max-width: var(--max-width);
      margin: 26px auto;
      padding: 18px;
    }

    .card{
      background: var(--card-bg);
      border-radius: 18px;
      overflow: hidden;
      margin: 18px 0;
      box-shadow: 0 8px 30px rgba(0,0,0,0.6);
      border: 1px solid rgba(255,255,255,0.03);
      transition: 0.3s ease;
    }

    .card img{
      display:block;
      width:100%;
      height:auto;
      object-fit: contain;
    }

    .caption{
      padding:12px 16px;
      font-size:14px;
      color: #e8e8e8;
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(0,0,0,0.02));
    }

    .card:hover{
      transform: scale(1.03);
      box-shadow: 0 0 25px;
    }

    button{
      background-color: rgba(255,255,255,0.2);
      color:#fff;
      padding: 10px 20px;
      border:2px solid #fff;
      border-radius: 12px;
      cursor:pointer;
      margin: 10px;
      transition: all 0.3s ease;
    }

    button:hover{
      background-color: rgba(255,255,255,0.5);
      transform: scale(1.05);
    }

  </style>
</head>

<body>

<header class="hero">
  <nav class="navbar">
    <a href="laptops.php"> قسم اللابتوبات</a>
  </nav>
</header>

<main class="container">

  <article class="card">
               <img src="Laptop Pecture/Lenovo Ideapad5.jpg" alt="iPhone">
      <div class="caption">iPhone - موديل 1</div>
      <button onclick="checkMembership()">شراء</button>
  </article>

  <article class="card">
         <img src="Laptop Pecture/Lenovo Thinkbook14.jpg" alt="iPhone">
      <div class="caption">iPhone - موديل 2</div>
      <button onclick="checkMembership()">شراء</button>
  </article>

  <article class="card">
        <img src="Laptop Pecture/Lenovo Yoga C740.jpg" alt="iPhone">
      <div class="caption">iPhone - موديل 3</div>
      <button onclick="checkMembership()">شراء</button>
  </article>

  <article class="card">
        <img src="Laptop Pecture/Lenovo Yoga7.jpg" alt="iPhone">
      <div class="caption">iPhone - موديل 4</div>
      <button onclick="checkMembership()">شراء</button>
  </article>

  <article class="card">
        <img src="Laptop Pecture/Lenovo Yoga9.jpg" alt="iPhone">
      <div class="caption">iPhone - موديل 5</div>
      <button onclick="checkMembership()">شراء</button>
  </article>

</main>

<script>
function checkMembership() {
    const isPremium = localStorage.getItem("isPremium");
    if (isPremium === "true") {
        alert("تمت العملية بنجاح.");
    } else {
        alert("لا يمكنك الشراء، يجب عليك الانضمام كعضو مميز.");
    }
}
</script>

</body>
</html>