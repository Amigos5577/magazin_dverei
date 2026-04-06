<?php
session_start();
include("../vendor/conn.php");

if (isset($_POST['cartItemId']) && isset($_POST['newQuantity'])) {
    $cartItemId = $_POST['cartItemId'];
    
    $newQuantity = $_POST['newQuantity'];

    $updateQuery = "UPDATE cart SET quantity = $newQuantity WHERE id = $cartItemId";

    if (mysqli_query($conn, $updateQuery)) {
        $response = [
            'status' => true,
            'message' => 'Количество товара обновлено успешно'
        ];
    } else {
        $response = [
            'status' => false,
            'message' => 'Ошибка при обновлении количества товара'
        ];
    }

    echo json_encode($response);
} else {
    $response = [
        'status' => false,
        'message' => 'Ошибка'
    ];
    echo json_encode($response);
}
?>