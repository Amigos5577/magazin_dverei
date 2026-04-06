<?php
    session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title></title>
        <meta name="description" content="">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="../boot/bootstrap.css">
        <link rel="stylesheet" href="../style.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
    </head>
    <body>
    
    <nav class="navbar navbar-expand-lg border-bottom bg-color">
    <div class="container">
        <a class="navbar-brand" href="/">Boy Next door</a>
        <button class="navbar-toggler bg-light border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav">
                <a class="nav-link " href="../index.php">Главная</a>

                <?php
                if (!empty($_SESSION['user']['role']) == 1) { ?>
                    <a class="nav-link" href="../katalog.php">Товары</a>
                    <a class="nav-link" href="../basket.php">Корзина</a>
                    <a class="nav-link" href="../vendor/profile.php">Профиль</a>
                    <a class="nav-link" href="../admin/admin.php">Админ</a>
                <?php
                } elseif (isset($_SESSION['user'])) { ?>
                    <a class="nav-link" href="../katalog.php">Товары</a>
                    <a class="nav-link" href="../basket.php">Корзина</a>
                    <a class="nav-link" href="../vendor/profile.php">Профиль</a>
                <?php
                } else {
                ?>
                    <a class="nav-link" href="../katalog.php">Товары</a>
                    <a class="nav-link" href="../auth.php">Авторизация</a>
                    <a class="nav-link" href="../register.php">Регистрация</a>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
</nav>
        <script src="../boot/bootstrap.js"></script>