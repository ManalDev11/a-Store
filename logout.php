<?php
session_start();
session_destroy();

if(isset($_GET['to']) && $_GET['to'] == 'login'){
    header("Location: login.php");
} else {
    header("Location: index.php");
}

exit();
?>