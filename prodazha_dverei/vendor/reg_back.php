<?php
    session_start();
    include ("conn.php");

    
    $login = $_POST['login'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];


    $check_login = mysqli_query($conn, "SELECT * FROM `users` WHERE `login` = '$login'");
    if (mysqli_num_rows($check_login) > 0) {
        $response = [
            "status" => false,
            "type" => 1,
            "message" => "Данный логин занят",
            "fields" => ['login']
        ];
    
        echo json_encode($response);
        die();
    }
    $error_fields = [];


    if ($login === '') {
        $error_fields[] = 'login';
    }

    if ($password === '') {
        $error_fields[] = 'password';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_fields[] = 'email';
    }

    if ($password_confirm === '') {
        $error_fields[] = 'password_confirm';
    }

    if (!empty($error_fields)) {
        $response = [
            "status" => false,
            "type" => 1,
            "message" => "Заполните поля",
            "fields" => $error_fields
        ];

        echo json_encode($response);

        die();
    }
    


if ($password === $password_confirm) {
        $password = md5($password);
        $query = mysqli_query($conn, "INSERT INTO `users`(`id`, `login`, `email`, `password`, `role`) VALUES (NULL,'$login','$email','$password', '0')");
        if ($query) {
            $response = [
                "status" => true,
                "message" => "Успешная регистрация"
            ];
            echo json_encode($response);
        } else {
            $response = [
                "status" => false,
                "message" => "Ошибка регистрации"
            ];
            echo json_encode($response);
        }
    }
    else{
        $response = [
            "status" => false,
            "type" => 1,
            "message" => "Пароли не совпадают",
            "fields" => ['password','password_confirm']
        ];
        echo json_encode($response);
    }
?>