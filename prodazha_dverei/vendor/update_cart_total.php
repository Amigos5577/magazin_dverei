<?php
session_start();
include("../vendor/conn.php");

if (isset($_SESSION['user']['id'])) {
    
    $userId = $_SESSION['user']['id'];

    // Получаем количество заказов пользователя
    $countQuery = mysqli_query($conn, "SELECT COUNT(*) AS order_count FROM orders WHERE user_id = '$userId'");
    $countResult = mysqli_fetch_assoc($countQuery);
    $orderCount = $countResult['order_count'];

    // Получаем общую сумму покупок пользователя
    $cartQuery = mysqli_query($conn, "SELECT SUM(cart.quantity * products.price) as total FROM cart INNER JOIN products ON cart.product_id = products.id WHERE cart.user_id = $userId");

    if (mysqli_num_rows($cartQuery) > 0) {
        $cartData = mysqli_fetch_assoc($cartQuery);
        $totalPrice = $cartData['total'];

        if ($orderCount >= 2) {
            $totalPrice *= 0.9; 
        }


        $totalPrice = number_format($totalPrice, 3, '.', '');
        
        echo $totalPrice;
    } else {
        echo "0";
    }
} else {
    echo "0";
}
?>