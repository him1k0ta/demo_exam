<?php
require_once('../db/db.php');
$login = $_POST['login'];
$password = $_POST['password'];
$fio_user = $_POST['fio_user'];
$number = $_POST['number'];
$email = $_POST['email'];

$res = mysqli_query($connect,"INSERT INTO user(login,password,fio_user,number,email) VALUES ('".$login."','".$password."','".$fio_user."','".$number."','".$email."')");
if($res)
{
    header("Location: ../login/login.php");
    echo "УСПЕШНО";
    
}
else
{
    echo "уже существует". mysqli_error($connect);
    header("Location: ../index.html");
    
}

mysqli_close($connect);
?>
