<?php 
    session_start();
    if(isset($_SESSION['user'])){
        header("Location: vendor/profile.php");
    }
    include "vendor/conn.php";
    
    include "core/header.php";

?>

    <p class="title-me">Регистрация</p>

    <form action="" class="form">
        <label for="">Логин</label>
        <input type="text" name="login">

        <label for="">Почта</label>
        <input type="email" name="email">

        <label for="">Пароль</label>
        <input type="password" name="password">

        <label for="">Подтверждение пароля</label>
        <input type="password" name="password_confirm">

        <button type="submit" name="register_btn" class="register_btn">Зарегистрироваться</button>
        <p>Есть аккаунт? - <a href="auth.php">Войти</a></p>
    </form>
    <p class="msg none"></p>

            
<?php

    include "core/footer.php";

?>
    <script src="../scripts/jquery-3.7.1.min.js"></script>
    <script src="../scripts/script.js"></script>