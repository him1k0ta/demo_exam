<?php
session_start();

require_once("../db/db.php");

if(!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit();
}

$user_res = $connect->query("SELECT status_user FROM user WHERE login='".$_SESSION['login']."'");
$user_row = $user_res->fetch_assoc();
$user_status = $user_row['status_user'];

if($user_status != 1) {
    header("Location: ../index.php");
    exit();
}

if(isset($_POST['change_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    
    $update_query = mysqli_query($connect, "UPDATE orders SET status = '$new_status' WHERE id_order = '$order_id'");
    if($update_query) {
        echo "Статус заявки успешно изменен!";
    } else {
        echo "ошибка изменения статуса: " . mysqli_error($connect);
    }
}

$orders_query = mysqli_query($connect, "SELECT o.*, 
                                      u.login as user_login, 
                                      s.status as status_name,
                                      c.name as course_name,
                                      p.type as payment_type
                                      FROM orders o 
                                      LEFT JOIN user u ON o.id_user = u.id_user
                                      LEFT JOIN status s ON o.status = s.id_status
                                      LEFT JOIN curse c ON o.course = c.id_course
                                      LEFT JOIN payment p ON o.payment = p.id_payment");
$orders = [];
if($orders_query) {
    $orders = mysqli_fetch_all($orders_query, MYSQLI_ASSOC);
}

$statuses_query = mysqli_query($connect, "SELECT * FROM status");
$statuses = [];
if($statuses_query) {
    $statuses = mysqli_fetch_all($statuses_query, MYSQLI_ASSOC);
}

$curse_query = mysqli_query($connect, "SELECT * FROM curse");
$courses = [];
if($curse_query) {
    $courses = mysqli_fetch_all($curse_query, MYSQLI_ASSOC);
}

$payment_query = mysqli_query($connect, "SELECT * FROM payment");
$payments = [];
if($payment_query) {
    $payments = mysqli_fetch_all($payment_query, MYSQLI_ASSOC);
}

if(isset($_POST['add_order'])) {
    $course_id = $_POST['course'];
    $payment_id = $_POST['payment'];
    $date = $_POST['date'];
    $status = $_POST['status'];
    $res = mysqli_query($connect, "INSERT INTO `orders`(course, payment, data, status) VALUES ('$course_id','$payment_id','$date','$status')");
    if($res) {
        echo "ЗАЯВКА ОТПРАВЛЕНА!";
        $orders_query = mysqli_query($connect, "SELECT o.*, 
                                              u.login as user_login, 
                                              s.status as status_name,
                                              c.name as course_name,
                                              p.type as payment_type
                                              FROM orders o 
                                              LEFT JOIN user u ON o.id_user = u.id_user
                                              LEFT JOIN status s ON o.status = s.id_status
                                              LEFT JOIN curse c ON o.course = c.id_course
                                              LEFT JOIN payment p ON o.payment = p.id_payment");
        $orders = mysqli_fetch_all($orders_query, MYSQLI_ASSOC);
    } else {
        echo "ошибка при добавлении заявки: " . mysqli_error($connect);
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заявки</title>
    
</head>
<body>
    <h1>Все заявки</h1>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Пользователь</th>
            <th>Курс</th>
            <th>Способ оплаты</th>
            <th>Дата</th>
            <th>Статус</th>
            <th>Действия</th>
        </tr>
       <?php if(!empty($orders)): ?>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= $order['id_order'] ?></td>
                <td><?= htmlspecialchars($order['user_login'] ?? 'Не указан') ?></td>
                <td><?= htmlspecialchars($order['course_name'] ?? 'Неизвестно') ?></td>
                <td><?= htmlspecialchars($order['payment_type'] ?? 'Неизвестно') ?></td>
                <td><?= $order['data'] ?></td>
                <td>
                    <?= htmlspecialchars($order['status_name'] ?? 'Неизвестно') ?>
                </td>
                <td>
                    <form method="POST" class="status-form">
                        <input type="hidden" name="order_id" value="<?= $order['id_order'] ?>">
                        <select name="status">
                            <?php foreach ($statuses as $status): ?>
                                <option value="<?= $status['id_status'] ?>" 
                                    <?= $status['id_status'] == $order['status'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($status['status']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" name="change_status">Изменить</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">Нет заявок</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>