<?php
    session_start();
    include("../vendor/conn.php");

    $id = $_GET["id"];

    mysqli_query($conn,"UPDATE `orders` SET `status`='Одобрено' WHERE `id` = '$id'");
    
    header("Location: admin.php");
?>