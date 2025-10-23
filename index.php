<?php
session_start();
if(isset($_SESSION['active']) && $_SESSION['active'] == TRUE){
    echo $_SESSION['login'];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная</title>
</head>
<body>
    <body>
    <div class="form-container">
        <?php if(isset($_SESSION['active']) && $_SESSION['active']): ?>
            <p>Добро пожаловать! <a href="./order/order_form.php">Сделать заявку</a></p>
            <p><a href="./review/review.php">Отзывы</a></p>
            <p><a href="./login/logout.php">Выйти</a></p>
        <?php else: ?>
            <p>Нет аккаунта? <a href="./register/reg.php">Зарегистрируйтесь</a></p>
            <p><a href="./login/login.php">Войти</a></p>
        <?php endif; ?>
    </div>
</body>
</html>