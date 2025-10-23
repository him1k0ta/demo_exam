<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация</title>
</head>
<body>
    <div class="form-container">
        <h2>Авторизация пользователя</h2>
        
        <?php if(isset($_SESSION['active']) && $_SESSION['active']): ?>
            <div style="margin-bottom: 20px;">
                <p>Вы вошли как: <?php echo $_SESSION['login']; ?></p>
                <a href="logout.php">Выйти</a>
                <p>Добро пожаловать! <a href="../order/order_form.php">Сделать заявку</a></p>
                <p><a href="../review/review.php">Отзывы</a></p>
            </div>
        <?php else: ?>
            <form method="POST" action="./log.php">
                <div class="form-group">
                    <label for='login'>Логин:</label>
                    <input type="text" id='login' name='login' required>
                </div>
                <div class="form-group">
                    <label for='password'>Пароль:</label>
                    <input type="password" id='password' name='password' required>
                </div>
                <div class="form-group">
                    <button type="submit">Войти</button>
                </div>
            </form>
            <p>Нет аккаунта? <a href="../register/reg.php">Зарегистрируйтесь</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
