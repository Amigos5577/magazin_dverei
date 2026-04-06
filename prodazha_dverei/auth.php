<?php 
    session_start();
    if(isset($_SESSION['user'])){
        header("Location: vendor/profile.php");
    }
    include "vendor/conn.php";
    include "core/header.php";

?>

    <p class="title-me">Авторизация</p>

    <form action="" class="form">
        <label for="">Логин</label>
        <input type="text" name="login">


        <label for="">Пароль</label>
        <input type="password" name="password">


        <button type="submit" name="auth_btn" class="auth_btn">Войти</button>
        <p>Нету аккаунта? - <a href="register.php">Зарегистрироваться</a></p>
    </form>
    <p class="msg none"></p>

            
<?php

    include "core/footer.php";

?>
    <script src="../scripts/jquery-3.7.1.min.js"></script>
    <script src="../scripts/script.js"></script>