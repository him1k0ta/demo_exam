<?php
$servername = "localhost";
$username = "123";
$password = "123";
$db_name = "new_bd";
$connect = mysqli_connect($servername, $username, $password, $db_name);

if(!$connect) {
    die('Connection Failed: ' . mysqli_connect_error());
} else {
    echo "подключено к базе данных!";       
}

?>