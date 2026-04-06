<?php
    session_start();
    include("conn.php");

    $login = $_POST['login'];
    $password = $_POST['password'];
    

    $error_fields = [];

    if($login ===''){
        $error_fields[] = 'login';
    }
    if($password ===''){
        $error_fields[] = 'password';
    }

    if(!empty($error_fields)){
        $response = [
            "status" => false,
            "type" => 1,
            "message" => "Заполните поля",
            "fields" => $error_fields
        ];
        echo json_encode($response);
        die();
    }
    $password = md5($password);

    $check_user = mysqli_query($conn,"SELECT * FROM `users` WHERE `login` = '$login' AND `password` = '$password'");

    if (mysqli_num_rows($check_user) > 0) {
        $user = mysqli_fetch_assoc($check_user);
        $avatar = !empty($user['avatar']) ? $user['avatar'] : 'avatars/default.png';
        $_SESSION['user'] = [
            'login' => $user['login'],
            'email'=> $user['email'],
            'role'=> $user['role'],
            'id'=> $user['id'],
            'avatar' => $avatar
        ];
        $response = [
            "status" => true
        ];
        echo json_encode($response);
        } 
        else {
            $response = [
                "status" => false,
                "type" => 1,
                "fields" => ['login','password'],
                "message" => "Неправильный логин или пароль"
            ];
            echo json_encode($response);
        }
    
?>