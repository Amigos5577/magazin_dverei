<?php
session_start();
include "conn.php";


$uploadDir = '../avatars/';



$avatarFileName = uniqid() . '_' . basename($_FILES['avatar']['name']);
$uploadFile = $uploadDir . $avatarFileName;


if (move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadFile)) {
   
    $userId = $_SESSION['user']['id'];
    $updateAvatarQuery = "UPDATE users SET avatar = '$uploadFile' WHERE id = $userId";

    if (mysqli_query($conn, $updateAvatarQuery)) {
        
        $_SESSION['user']['avatar'] = $uploadFile;
        

        echo $uploadFile;
    } else {
        $error = mysqli_error($conn);
        error_log("Ошибка при обновлении пути к аватару в базе данных: $error");
        echo 'Произошла ошибка при обновлении пути к аватару в базе данных.';
    }
} else {
    $error = error_get_last();
    error_log("Ошибка при перемещении файла: " . $error['message']);
    echo 'Произошла ошибка при перемещении файла.';
}
?>