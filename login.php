<?php
session_start();

include 'db.php';

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT id, full_name, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $full_name, $hashed_password, $role);

    if($stmt->num_rows == 1){
        $stmt->fetch();

        if(password_verify($password, $hashed_password)){
            $_SESSION['user_id'] = $id;
            $_SESSION['full_name'] = $full_name;
            $_SESSION['role'] = $role;

            if($role == 'admin'){
                header("Location: admin.php");
                exit();
            } else {
                header("Location: index.php");
                exit();
            }
        } else {
            $login_error = "كلمة المرور غير صحيحة";
        }
    } else {
        $login_error = "البريد غير موجود، الرجاء التسجيل";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>تسجيل الدخول</title>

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
      color: #ffffff;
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
      color: #fff;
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
  <?php 
if(isset($_GET['success']) && $_GET['success'] == 1){
    echo '<div class="success-message">تم إنشاء الحساب بنجاح، يمكنك تسجيل الدخول الآن</div>';
}
?>

  <div class="container">
    
    <h1>تسجيل الدخول</h1>

    <form action="login.php" method="POST">

      <label for="email">البريد الإلكتروني</label>
      <input type="email" name="email" placeholder="ادخلي بريدك الإلكتروني" required>

      <label for="password">كلمة المرور</label>
      <input type="password" name="password" placeholder="ادخلي كلمة المرور" required>

      <?php if(isset($error)) echo "<p style='color:#ff8ab8;'>$error</p>"; ?>

      <button type="submit" name="login">تسجيل الدخول</button>
      <?php if(isset($login_error)) echo "<div class='error'>$login_error</div>"; ?>

    </form>

    <p style="color:#ccc;">
      ليس لديك حساب؟
      <a href="register.php" style="color:#ff9fc8;">إنشاء حساب</a>
    </p>

    <a href="index.php" class="back-btn">العودة إلى الصفحة الرئيسية</a>

  </div>
</div>

</body>
</html>