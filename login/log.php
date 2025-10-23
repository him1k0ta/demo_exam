<?php
session_start();
require_once('../db/db.php');
$login = $_POST['login'];
$password = $_POST['password'];
/*if(!isset($_SESSION['active']) || !$_SESSION['active'] || $_SESSION['user_status'] != 1) {
    header("Location: ../admin/admin.php");
    exit();
}*/


$sql = "SELECT * FROM user WHERE login='".$login."' AND password='".$password."'";
$result = $connect->query($sql);

if($result->num_rows > 0)
{
    while($row = $result->fetch_assoc())
    {

        $_SESSION['active'] = TRUE;
        $_SESSION['login'] = $login;
        header("Refresh: 2; url=../index.php");

        

    }
}
else
{
    echo "пользователь не существует";
}

mysqli_close($connect);
?>