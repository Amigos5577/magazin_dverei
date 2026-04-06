<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: register.php");
    exit();
}
include ("conn.php");
include ("../core/header.php");
$user_id = $_SESSION["user"]['id'];

$query = mysqli_query($conn, "SELECT * FROM `orders` WHERE `user_id` = '$user_id' ORDER BY `id` DESC");


if(mysqli_num_rows($query) == 0) {
?>

<div class="profile-container">
    <p class="title-me">Профиль</p>
    <div class="profile-info">
        <form id="avatarForm" enctype="multipart/form-data">
            <label for="avatarInput" class="avatar-label">
                <img class="img_profile" src="<?= $_SESSION['user']['avatar'] ?? '../img/default.png'; ?>" alt="">
            </label>
            <input type="file" name="avatar" id="avatarInput" style="display: none;">
        </form>
        <p class="info-item">Логин: <?= $_SESSION['user']['login']; ?></p>
        <p class="info-item">E-mail: <?= $_SESSION['user']['email']; ?></p>
    </div>
    <a href="exit.php" class="btn-exit">Выйти</a>
</div>
<?php
}
else{   ?>

<div class="block_profile-1">
    <div class="profile-container">
        <p class="title-me">Профиль</p>
        <div class="profile-info">
            <form id="avatarForm" enctype="multipart/form-data">
                <label for="avatarInput" class="avatar-label">
                    <img class="img_profile" src="<?= $_SESSION['user']['avatar'] ?? '../img/default.png'; ?>" alt="">
                </label>
                <input type="file" name="avatar" id="avatarInput" style="display: none;">
            </form>
            <p class="info-item">Логин: <?= $_SESSION['user']['login']; ?></p>
            <p class="info-item">E-mail: <?= $_SESSION['user']['email']; ?></p>
        </div>
        <a href="exit.php" class="btn-exit">Выйти</a>
    </div>
    <h1 class="title-me">Ваши заказы</h1>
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
                
            </div>
            <?php
        }
        ?>
    </div>
    </div>
    <?php
    }
    include("../core/footer.php");
    ?>






<script src="../scripts/jquery-3.7.1.min.js"></script>
<!-- Добавление аватара -->
<script>
$(document).ready(function() {
    $('#avatarInput').on('change', function() {
        var formData = new FormData($('#avatarForm')[0]);

        $.ajax({
            url: 'upload_avatar.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                $('.img_profile').attr('src', response);
            },
            error: function() {
                alert('Произошла ошибка при загрузке файла.');
            }
        });
    });
});
</script>