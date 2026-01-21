<?php
session_start();

include 'db.php';

if(isset($_POST['register'])){
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows > 0){
        $error = "هذا البريد مسجل مسبقًا، الرجاء تسجيل الدخول";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $full_name, $email, $hashed_password);

        if($stmt->execute()){
            header("Location: login.php?success=1");
            exit();
        } else {
            $error = "حدث خطأ أثناء التسجيل، الرجاء المحاولة لاحقًا";
        }
    }

    $stmt->close();
}
?>


<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>إنشاء حساب جديد</title>

  <style>
    .login {height: 100vh;
      font-family: 'Cairo', sans-serif;
      background: linear-gradient(135deg, #000000, #1c1c1c);
      color: #f9f4f8;
      text-align: center;
      padding: 20px;
    }

    .login .container {
      background: #111;
      padding: 30px;
      border-radius: 25px;
      width: 340px;
      margin: auto;
      box-shadow: 0 0 25px #4b2c13ff;
      border: 2px solid #4b2c13ff;
      transition: 0.3s ease;
    }

    .login h1 {
      color: #b3aba5ff;
      margin-bottom: 20px;
      text-shadow: 0 0 10px #4b2c13ff;
    }

    .login label {
      display: block;
      margin-top: 20px;
      font-weight: bold;
      color: #4b2c13ff;
      text-align: right;
      position: relative;
    }

    .login label::before {
      content: '★';
      color: #4b2c13ff;
      position: absolute;
      right: -20px;
    }

    .login input, button {
      display: block;
      width: 95%;
      margin: 10px 0 20px 0;
      padding: 12px;
      border-radius: 10px;
      border: 1px solid #4b2c13ff;
      background-color: #222;
      color: #4b2c13ff;
      font-size: 15px;
      transition: 0.3s ease;
    }

    .login button {
      background-color: #4b2c13ff;
      color: white;
      border: none;
      cursor: pointer;
      font-size: 16px;
      font-weight: bold;
    }

    .login .back-btn {
      display: block;
      margin-top: 15px;
      padding: 10px;
      background: transparent;
      color: #4b2c13ff;
      border: 2px solid #4b2c13ff;
      border-radius: 10px;
      text-decoration: none;
      font-weight: bold;
      transition: all 0.3s ease;
    }
  </style>

  
</head>

<body>

<div class="login">

  <div class="container">
    
    <h1>إنشاء حساب جديد</h1>

    <form action="register.php" method="POST">

      <label for="full_name">الاسم الكامل</label>
      <input type="text" name="full_name" placeholder="ادخلي اسمك الكامل" required>

      <label for="email">البريد الإلكتروني</label>
      <input type="email" name="email" placeholder="ادخلي بريدك الإلكتروني" required>

      <label for="password">كلمة المرور</label>
      <input type="password" name="password" placeholder="اختر كلمة مرور قوية" required>

      <?php if(isset($error)) echo "<p style='color:#ff8ab8;'>$error</p>"; ?>

      <button type="submit" name="register">إنشاء الحساب</button>

    </form>

    <p style="color:#ccc;">
      لديك حساب بالفعل؟
      <a href="login.php" style="color:#ff9fc8;">تسجيل الدخول</a>
    </p>

    <a href="index.php" class="back-btn">العودة إلى الصفحة الرئيسية</a>

  </div>
</div>

</body>
</html>