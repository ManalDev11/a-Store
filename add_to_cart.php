<?php
session_start();

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

if(isset($_GET['id'])){
    $product_id = intval($_GET['id']);
    $_SESSION['cart'][] = $product_id;
}

header("Location: cart.php");
exit();
?>