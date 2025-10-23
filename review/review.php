<?php
session_start();
require_once('../db/db.php');

$user = mysqli_fetch_assoc(mysqli_query($connect, "SELECT id_user FROM user WHERE login='{$_SESSION['login']}'"));
if(!$user) die("Пользователь не найден");
$id_user = $user['id_user'];

if($_POST) {
    $id_course = $_POST['id_course'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    $login = $_SESSION['login'];
    
    $check_query = mysqli_query($connect, "SELECT * FROM reviews WHERE id_course='$id_course' AND id_user='$id_user'");
    $res = mysqli_query($connect, "INSERT INTO reviews (id_course, id_user, rating, comment) VALUES ('$id_course', '$id_user', '$rating', '$comment')");
    if($res) {
        $success = "Отзыв успешно добавлен!";
    } else {
        $error = "Ошибка: " . mysqli_error($connect);
    }
}
$courses_query = mysqli_query($connect, "SELECT * FROM curse");
?>

<h2>Добавить отзыв о курсе</h2>
    
    <?php if(isset($success)): ?>
        <div style="color: green; margin: 10px 0;"><?= $success ?></div>
    <?php endif; ?>
    
    <?php if(isset($error)): ?>
        <div style="color: red; margin: 10px 0;"><?= $error ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div>
            <h3>Выберите курс</h3>
            <select name="id_course" required>
                <option value="">-- Выберите курс --</option>
                <?php while($course = mysqli_fetch_assoc($courses_query)): ?>
                    <option value="<?= $course['id_course'] ?>"><?= $course['name'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div>
            <h3>Оценка</h3>
            <div class="star-rating">
                <input type="radio" id="star5" name="rating" value="5" required>
                <label for="star5">★</label>
                <input type="radio" id="star4" name="rating" value="4">
                <label for="star4">★</label>
                <input type="radio" id="star3" name="rating" value="3">
                <label for="star3">★</label>
                <input type="radio" id="star2" name="rating" value="2">
                <label for="star2">★</label>
                <input type="radio" id="star1" name="rating" value="1">
                <label for="star1">★</label>
            </div>
        </div>
        
        <div>
            <h3>Комментарий</h3>
            <textarea name="comment" rows="4" cols="50" placeholder="Напишите ваш отзыв..." required></textarea>
        </div>
        
        <br>
        <button type="submit">Добавить отзыв</button>
        <br>
        <a href="list_review.php">Посмотреть отзывы</a>
        <br>
        <a href="../index.php">На главную</a>
    </form>
</body>
</html>