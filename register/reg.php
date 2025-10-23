<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
</head>
<body>
    <div class="form-container">
        <h2>Регистрация пользователя</h2>
        <form method="POST" action="registration.php">
            <div class="form-group">
                <label for='login'>Логин:</label>
                <input type="text" id='login' name='login' required>
            </div>
            <div class="form-group">
                <label for='password'>Пароль:</label>
                <input type="password" id='password' name='password' required>
            </div>
            <div class="form-group">
                <label for='fio_user'>ФИО пользователя:</label>
                <input type="text" id='fio_user' name='fio_user' required>
            </div>
            <div class="form-group">
                <label for='number'>Номер телефона:</label>
                <input type="tel" id='number' name='number' required>
            </div>
            <div class="form-group">
                <label for='email'>Email:</label>
                <input type="email" id='email' name='email' required>
            </div>
            <div class="form-group">
                <button type="submit">Зарегистрироваться</button>
            </div>
        </form>
    </div>
</body>
</html>