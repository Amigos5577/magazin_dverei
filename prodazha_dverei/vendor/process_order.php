<?php
session_start();
include("conn.php");

$userId = $_SESSION['user']['id'];
$fullname = $_POST['fullname'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$totalPrice = $_POST['totalPrice']; 

$query = mysqli_query($conn, "INSERT INTO orders (user_id, fullname, phone, address, total_price, status) VALUES ('$userId', '$fullname', '$phone', '$address', '$totalPrice', 'Ожидание')");

if ($query) {
    // Получаем последний вставленный ID заказа
    $orderId = mysqli_insert_id($conn);
    
    $cartItemsQuery = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = '$userId'");
    
    // Проходимся по товарам в корзине
    while ($cartItem = mysqli_fetch_assoc($cartItemsQuery)) {
        $productId = $cartItem['product_id'];
        $quantity = $cartItem['quantity'];
        
        $insertOrderItemQuery = mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity) VALUES ('$orderId', '$productId', '$quantity')");
        
        if (!$insertOrderItemQuery) {
            mysqli_query($conn, "DELETE FROM orders WHERE order_id = '$orderId'");
            $response = [
                "status" => false,
                "message" => "Ошибка при создании заказа"
            ];
            echo json_encode($response);
            exit;
        }
    }
    $check1 = mysqli_query($conn, "SELECT id FROM orders ORDER BY id DESC LIMIT 1");
    $row1 = mysqli_fetch_assoc($check1);
    $order_id = $row1['id'];
    $check = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = '$order_id'");
    while ($row = mysqli_fetch_assoc($check)){
        $product_id = $row['product_id'];
        $quantity = $row['quantity']; // Получаем order_id из таблицы order_items
    
        // SQL запрос для обновления количества товаров в таблице products
        $updateProductQuery = "UPDATE products p
                               JOIN (
                                   SELECT product_id, SUM(quantity) AS total_quantity
                                   FROM order_items
                                   GROUP BY product_id
                               ) o ON p.id = o.product_id
                               SET p.quant = p.quant - $quantity
                               WHERE p.id = $product_id";
    
        // Выполняем SQL запрос
        $result = mysqli_query($conn, $updateProductQuery);
    }
    
    // Очищаем корзину пользователя
    $clearCartQuery = mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$userId'");
    
    if ($clearCartQuery) {
        $response = [
            "status" => true,
            "message" => "Заказ создан"
        ];
    } else {
        $response = [
            "status" => false,
            "message" => "Ошибка при очистке корзины"
        ];
    }
} else {
    $response = [
        "status" => false,
        "message" => "Ошибка при создании заказа"
    ];
}

echo json_encode($response);
?>
