<?php
session_start();
require_once('../db/db.php');

$login = $_SESSION['login'];

$user = mysqli_fetch_assoc(mysqli_query($connect, "SELECT id_user FROM user WHERE login='{$_SESSION['login']}'"));
if(!$user) die("Пользователь не найден");

$id_user = $user['id_user'];

$curse_query = mysqli_query($connect, "SELECT * FROM curse");
$payment_query = mysqli_query($connect, "SELECT * FROM payment");

if($_POST) {
    $course_id = $_POST['course'];
    $payment_id = $_POST['payment'];
    $date = $_POST['date'];

    $res = mysqli_query($connect, "INSERT INTO `orders`(course, payment, data, id_user, status) VALUES ('$course_id','$payment_id','$date','$id_user','1')");
        echo "ЗАЯВКА ОТПРАВЛЕНА!";
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Создать заявку</title>
</head>
<body>
    <h2>Создать заявку</h2>
    
    <form method="POST" action="">
        <div>
            <h3>Выберите курс</h3>
            <select name="course" required>
                <option value="">-- Выберите курс --</option>
                <?php 
                mysqli_data_seek($curse_query, 0);
                while($row = mysqli_fetch_assoc($curse_query)): ?>
                    <option value="<?= $row['id_course'] ?>"><?= $row['name'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div>
            <h3>Выберите способ оплаты</h3>
            <select name="payment" required>
                <option value="">-- Выберите оплату --</option>
                <?php 
                mysqli_data_seek($payment_query, 0);
                while($row = mysqli_fetch_assoc($payment_query)): ?>
                    <option value="<?= $row['id_payment'] ?>"><?= $row['type'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div>
            <h3>Дата</h3>
            <input type="date" name="date" required>
        </div>
        
        <br>
        <button type="submit">Отправить заявку</button>
        <br>
        <a href="../login/login.php">Обратно</a>
    </form>
</body>
</html>