<?php
session_start();
include("../vendor/conn.php");

if (isset($_SESSION["user"])) {
    $userId = $_SESSION["user"]["id"];
    $cartQuery = "SELECT COALESCE(SUM(quantity), 0) as count FROM cart WHERE user_id = '$userId'";
    $cartResult = mysqli_query($conn, $cartQuery);

    if ($cartResult !== false) {
        $cartData = mysqli_fetch_assoc($cartResult);

        if ($cartData["count"] !== NULL) {
            echo $cartData["count"];
        } else {
            echo "0";
        }
    } else {
        echo "0";
    }
} else {
    echo "0";
}
?>