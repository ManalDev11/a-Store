<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

include 'db.php';
if(isset($_POST['add'])){
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $category = trim($_POST['category']);
    $image = trim($_POST['image']);

    $stmt = $conn->prepare("INSERT INTO products (name, description, price, category_id, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", $name, $description, $price, $category, $image);
    $stmt->execute();
    $stmt->close();
}

if(isset($_POST['update'])){
    $id = $_POST['edit_id'];
    $name = $_POST['edit_name'];
    $description = $_POST['edit_description'];
    $price = $_POST['edit_price'];
    $category = $_POST['edit_category'];
    $image = $_POST['edit_image'];

    $query = "UPDATE products SET ";
    $params = [];
    $types = "";

    if($name != ""){
        $query .= "name=?, ";
        $params[] = $name;
        $types .= "s";
    }
    if($description != ""){
        $query .= "description=?, ";
        $params[] = $description;
        $types .= "s";
    }
    if($price != ""){
        $query .= "price=?, ";
        $params[] = $price;
        $types .= "d";
    }
    if($category != ""){
        $query .= "category_id=?, ";
        $params[] = $category;
        $types .= "i";
    }
    if($image != ""){
        $query .= "image=?, ";
        $params[] = $image;
        $types .= "s";
    }

    $query = rtrim($query, ", ") . " WHERE id=?";
    $params[] = $id;
    $types .= "i";

    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $stmt->close();
}

if(isset($_POST['delete'])){
    $id = $_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

$products_res = $conn->query("
    SELECT 
        p.id, 
        p.name, 
        p.description, 
        p.price, 
        p.image, 
        s.name AS subcategory_name,
        c.name AS category_name
    FROM products p
    LEFT JOIN subcategories s ON p.subcategory_id = s.id
    LEFT JOIN categories c ON s.category_id = c.id
");

$categories_res = $conn->query("SELECT id, name FROM categories");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>لوحة إدارة المتجر</title>
<style>
body{font-family: Arial, sans-serif; background:#f5f5f5; margin:0; padding:0;}
header{background:#333; color:#fff; padding:15px; text-align:center;}
.container{display:flex; gap:20px; padding:20px;}
aside{background:#fff; padding:15px; border-radius:10px; flex:0 0 300px;}
main{flex:1; background:#fff; padding:15px; border-radius:10px;}
input, select, button{width:95%; padding:8px; margin:5px 0; border-radius:5px; border:1px solid #ccc;}
button{cursor:pointer; background:#28a745; color:#fff; border:none;}
button.delete-btn{background:#dc3545;}
table{width:100%; border-collapse:collapse;}
th,td{border:1px solid #ccc; padding:8px; text-align:center;}
th{background:#333; color:#fff;}
</style>
</head>
<body>
<header>
<h1>مرحبا الأدمن</h1>
 <a href="logout.php?to=login"><button class="category-btn">تسجيل الخروج</button></a>
<a href="#" style="color:#fff; text-decoration:none; font-weight:bold;"> </a>
</header>

<div class="container">

<aside>
<h3>إضافة منتج جديد</h3>
<form method="POST">
<label>اسم المنتج</label>
<input type="text" name="name" required>

<label>الوصف</label>
<input type="text" name="description" required>

<label>السعر</label>
<input type="number" name="price" step="0.01" required>

<label>الفئة</label>
<select name="category" required>
<option value="">اختر الفئة</option>
<?php while($cat = $categories_res->fetch_assoc()): ?>
<option value="<?= $cat['id']; ?>"><?= $cat['name']; ?></option>
<?php endwhile; ?>
</select>

<label>رابط الصورة</label>
<input type="text" name="image">

<button name="add">إضافة المنتج</button>
</form>

<hr>

<h3>تعديل منتج</h3>
<form method="POST">
<label>رقم المنتج للتعديل</label>
<input type="number" name="edit_id" required>

<label>الاسم الجديد</label>
<input type="text" name="edit_name">

<label>الوصف الجديد</label>
<input type="text" name="edit_description">

<label>السعر الجديد</label>
<input type="number" name="edit_price" step="0.01">

<label>الفئة الجديدة</label>
<select name="edit_category">
<option value="">بدون تغيير</option>
<?php
$categories_res->data_seek(0);
while($cat = $categories_res->fetch_assoc()): ?>
<option value="<?= $cat['id']; ?>"><?= $cat['name']; ?></option>
<?php endwhile; ?>
</select>

<label>رابط الصورة الجديدة</label>
<input type="text" name="edit_image">

<button name="update">تعديل المنتج</button>
</form>

<hr>

<h3>حذف منتج</h3>
<form method="POST">
<label>رقم المنتج للحذف</label>
<input type="number" name="delete_id" required>
<button name="delete" class="delete-btn">حذف المنتج</button>
</form>
</aside>

<main>
<h3>المنتجات الحالية</h3>
<table>
<tr>
<th>رقم المنتج</th>
<th>الاسم</th>
<th>الوصف</th>
<th>السعر</th>
<th>الفئة</th>
<th>الصورة</th>
</tr>
<?php while($row = $products_res->fetch_assoc()): ?>
<tr>
<td><?= $row['id']; ?></td>
<td><?= $row['name']; ?></td>
<td><?= $row['description']; ?></td>
<td><?= $row['price']; ?></td>
<td><?= $row['category_name']; ?></td>
<td><img src="<?= $row['image']; ?>" width="60"></td>
</tr>
<?php endwhile; ?>
</table>
</main>

</div>
</body>
</html>