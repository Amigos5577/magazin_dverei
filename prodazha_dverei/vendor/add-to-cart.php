<?php
session_start();
include("conn.php");
$userId = $_SESSION['user']['id'];

if (isset($_POST['productId'])) {
    
    $productId = $_POST['productId'];

    $existingCartItemQuery = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = $userId AND product_id = $productId");

    if (mysqli_num_rows($existingCartItemQuery) > 0) {
        $updateQuantityQuery = mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE user_id = $userId AND product_id = $productId");

        if ($updateQuantityQuery) {
            $response = [
                "status" => true,
                "message" => "Товар добавлен в корзину"
            ];
            echo json_encode($response);
        } else {
            $response = [
                "status" => false,
                "message" => "MySQL Error: " . mysqli_error($conn)
            ];
            echo json_encode($response);
        }
    } else {
        $insertCartItemQuery = mysqli_query($conn, "INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`) VALUES (NULL, '$userId', '$productId', 1)");

        if ($insertCartItemQuery) {
            $response = [
                "status" => true,
                "message" => "Товар добавлен в корзину"
            ];
            echo json_encode($response);
        } else {
            $response = [
                "status" => false,
                "message" => "MySQL Error: " . mysqli_error($conn)
            ];
            echo json_encode($response);
        }
    }
} else {
    $response = [
        "status" => false,
        "message" => "Продукт не найден"
    ];
    echo json_encode($response);
}
?>