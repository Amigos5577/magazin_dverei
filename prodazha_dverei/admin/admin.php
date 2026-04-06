<?php
session_start();
if (!empty($_SESSION['user']['role']==0)) {
    header("Location: ../index.php");
    exit();
}
include ("../vendor/conn.php");
include ("../core/header.php");
$query = mysqli_query($conn, "SELECT * FROM `orders` ORDER BY CASE WHEN `status` = 'Ожидание' THEN 0 ELSE 1 END, `id` DESC");

?>

<div class="profile-container">
    <p class="title-me">Админ панель</p>
</div>


<div class="block_profile-1">
    <?php
        if(mysqli_num_rows($query)>0){
    ?>
    <h1 class="title-me">Заказы</h1>
    <div class="order-history-container">
        <?php
        $i=0;
        while($row = mysqli_fetch_assoc($query)) {
            ?>
            <div class="order-item">
                <h4>Номер заказа: <?=++$i?></h4>
                <p>ФИО: <?=$row['fullname']?> </p>
                <p>Телефон: <?=$row['phone']?> </p>
                <p>Адрес: <?=$row['address']?> </p>
                <p>Итоговая сумма: <?=$row['total_price']?> р. </p>
                <p>Время заказа: <?= date('d.m.Y, H:i', strtotime($row['created_at'])) ?></p>
                <p>Статус: <?=$row['status']?> </p>
                <?php
                // Получаем все товары для текущего заказа
                $orderId = $row['id'];
                $orderItemsQuery = mysqli_query($conn, "SELECT oi.product_id, oi.quantity, p.product_name FROM order_items oi INNER JOIN products p ON oi.product_id = p.id WHERE oi.order_id = '$orderId'");
                ?>
                <p>Ваши товары:</p>
                <?php
                $orderItems = [];
                while ($orderItem = mysqli_fetch_assoc($orderItemsQuery)) {

                    $orderItems[] = "{$orderItem['product_name']} в количестве {$orderItem['quantity']} шт.";
                }
                echo "<p>" . implode("<br>", $orderItems) . "</p>";
                ?>
                <div class="buttones">
                <a href="button_confirm.php?id=<?= $row['id'] ?>" class="btn-success-adm">Одобрено</a>
                <a href="button_delete.php?id=<?= $row['id'] ?>" class="btn-exit-warning">Отказано</a>
                <a href="button_yellow.php?id=<?= $row['id'] ?>" class="btn-exit-yellow">Ожидание</a>
                <a href="button_remove.php?id=<?= $row['id'] ?>" class="btn-exit-warning">Удалить</a>
                </div>
            </div>
            <?php
        }
    }
    else{ ?>
        <h1 class="title-me">Заказов нет</h1>
<?php
    }
        ?>
    </div>
    </div>
    <?php
    include("../core/footer.php");
    ?>