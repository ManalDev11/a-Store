<?php

$host = "localhost";
$db_user = "root";     
$db_pass = "";         
$db_name = "smart_electro";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}
?>
