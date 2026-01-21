<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'db.php';

$cart_items = [];
$total = 0;

if(isset($_SESSION['cart'])){
    $ids = implode(",", $_SESSION['cart']);
    $sql = "SELECT * FROM products WHERE id IN ($ids)";
    $result = $conn->query($sql);
    if($result){
        while($row = $result->fetch_assoc()){
            $cart_items[] = $row;
            $total += $row['price'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>سلة التسوق</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f0f0; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background-color: #eee; }
        .total { font-weight: bold; font-size: 18px; text-align: right; margin-top: 10px; }
        button { padding: 10px 20px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>سلة التسوق الخاصة بك</h2>
    <?php if(empty($cart_items)): ?>
        <p>السلة فارغة. أضف بعض المنتجات.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>اسم المنتج</th>
                <th>الوصف</th>
                <th>السعر</th>
            </tr>
            <?php foreach($cart_items as $item): ?>
                <tr>
                    <td><?= $item['name']; ?></td>
                    <td><?= $item['description']; ?></td>
                    <td><?= $item['price']; ?> ريال</td>
                </tr>
            <?php endforeach; ?>
        </table>
        <p class="total">المجموع الكلي: <?= $total; ?> ريال</p>
        <form method="POST" action="checkout.php">
            <button type="submit">إتمام الشراء</button>
        </form>
    <?php endif; ?>
</body>
</html>