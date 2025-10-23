<?php
session_start();
require_once('../db/db.php');

if(isset($_SESSION['active']) && $_SESSION['active']){
    $_SESSION['active'] = 0;
    $_SESSION['login'] = "";
    session_destroy();
    header('Location: login.php');
} else {
    header('Location: login.php');
}

mysqli_close($connect);
?>
