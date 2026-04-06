<?php
session_start();
include("../vendor/conn.php");

if (isset($_POST['cartItemId'])) {
    
    $cartItemId = $_POST['cartItemId'];

    $deleteQuery = "DELETE FROM cart WHERE id = $cartItemId";

    if (mysqli_query($conn, $deleteQuery)) {
        $response = [
            'status' => true,
            'message' => 'Товар удален из корзины'
        ];
    } else {
        $response = [
            'status' => false,
            'message' => 'Ошибка при удалении товара из корзины'
        ];
    }

    echo json_encode($response);
} else {
    $response = [
        'status' => false,
        'message' => 'Недостаточно данных для удаления товара из корзины'
    ];
    echo json_encode($response);
}
?>
