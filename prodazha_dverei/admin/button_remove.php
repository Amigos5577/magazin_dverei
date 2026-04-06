<?php
session_start();
include("../vendor/conn.php");

$id = $_GET["id"];

// Удаляем записи из таблицы order_items, связанные с удаляемым заказом
$query_delete_items = "DELETE FROM order_items WHERE order_id = '$id'";
mysqli_query($conn, $query_delete_items);

// Теперь удаляем сам заказ из таблицы orders
$query_delete_order = "DELETE FROM orders WHERE id = '$id'";
mysqli_query($conn, $query_delete_order);


header("Location: admin.php");
?>
