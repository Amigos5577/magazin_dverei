<?php

session_start();
include("vendor/conn.php");
include("core/header.php");

if (!isset($_SESSION["user"]) ) {
    $alert = "<p class='alert'>Для начала нужно авторизоваться - <a href='vendor/auth.php' class='auth_katalog'>войти</a></p>";
    echo $alert;
} 
else {

    $userId = $_SESSION['user']['id'];
$countQuery = mysqli_query($conn, "SELECT COUNT(*) AS order_count FROM orders WHERE user_id = '$userId'");
$countResult = mysqli_fetch_assoc($countQuery);
$orderCount = $countResult['order_count'];
    $cartQuery = mysqli_query($conn, "SELECT cart.*, products.product_name, products.price, products.image_url FROM cart INNER JOIN products ON cart.product_id = products.id WHERE cart.user_id = $userId");
    
    if (mysqli_num_rows($cartQuery) > 0) {
        echo "<div class='cart-container'>";
        $totalPrice = 0;
        while ($cartItem = mysqli_fetch_assoc($cartQuery)) {
            $totalPrice += $cartItem['quantity'] * $cartItem['price'];
            echo "<div class='cart-item'>";
            echo "<img src='" . $cartItem['image_url'] . "' alt='Product Image' class='product-image'>";
            echo "<p class='product-name'>" . $cartItem['product_name'] . "</p>";
            echo "<p class='product-price'>" . $cartItem['price'] . " р.</p>";
            echo "<div class='quantity-controls'>";
            echo "<button class='quantity-button minus' data-cart-item-id='" . $cartItem['id'] . "'>-</button>";
            echo "<p class='item-quantity' data-cart-item-id='" . $cartItem['id'] . "'>" . $cartItem['quantity'] . "</p>";
            echo "<button class='quantity-button plus' data-cart-item-id='" . $cartItem['id'] . "'>+</button>";
            echo "</div>";
            echo "<button class='remove-button' data-cart-item-id='" . $cartItem['id'] . "'>Удалить</button>";
            echo "</div>";

        }
        echo "</div>";
        if ($orderCount >= 2) {
            // Применяем скидку 10%
            $discountedPrice = $totalPrice * 0.9;
        } else {
            $discountedPrice = $totalPrice;
        }
        $formattedTotalPrice = number_format($discountedPrice, 3, '.', '.');
        if ($orderCount >= 2) {
            echo "<div class='total-price'>Общая сумма со скидкой: $formattedTotalPrice р.</div>"; 
            echo "<div class='text-center text-light total-price1'>У вас больше 2 заказов, поэтому действует скидка 10%</div>";

        } else {
            echo "<div class='total-price'>Общая сумма: $formattedTotalPrice р.</div>"; 

        }
        
            
       ?>
<div class='btn_div'>
    <a class='button_basket' id='orderButton'>Заказать</a>
</div>

<!-- <div id="orderModal" class="modal">
                <div class="modal-content">
                    <span id="closeModal" class="close">&times;</span>
                    <h2>Форма заказа</h2>
                    <form id="orderForm" method="POST" action="vendor/process_order.php">
                        <label for="fullname">ФИО:</label>
                        <input type="text" id="fullname" name="fullname" required>
                        <label for="phone">Телефон:</label>
                        <input type="tel" id="phone" name="phone" required>
                        <label for="address">Адрес:</label>
                        <input type="text" id="address" name="address" required>
                        <input value="<?=$formattedTotalPrice?>" name="totalPrice" class=' none'>
                        <button type="submit">Отправить</button>
                    </form>
                </div>
            </div> -->

            <div id="orderModal" class="modal">
    <div class="modal-content">
        <span id="closeModal" class="close">&times;</span>
        <h2>Форма заказа</h2>
        <form id="orderForm" method="POST" action="vendor/process_order.php">
            <label for="fullname">ФИО:</label>
            <input type="text" id="fullname" name="fullname" required>
            <label for="phone">Телефон:</label>
            <input type="tel" id="phone" name="phone" required>

            <div class="btn-group btn_deside" role="group" aria-label="Delivery options">
                <input type="radio" name="delivery" value="pickup" id="pickup" class="btn-check" autocomplete="off" checked>
                <label class="btn btn-outline-primary" for="pickup">Пункт выдачи</label>

                <input type="radio" name="delivery" value="address" id="addressOption" class="btn-check" autocomplete="off">
                <label class="btn btn-outline-primary" for="addressOption">Ввести свой адрес</label>
            </div>
            

            <label for="address">Адрес:</label>
            <input type="text" id="address" name="address" value="Каширское ш., 19, корп. 1, 115230" readonly required>
            

            <input value="<?=$formattedTotalPrice?>" name="totalPrice" class='none'>
            <button type="submit">Отправить</button>
        </form>
    </div>
</div>


<?php
echo "<p class='msg1 none'></p>";
    } else {
        echo "<div id='empty-cart-message'>";
        echo "<p class='no-products'>Ваша корзина пуста.</p>";
        echo "</div>";
    }
}
?>

<div id="empty-cart-message" style="display:none;">
    <p class='no-products'>Ваша корзина пуста.</p>
</div>

<?php
include("core/footer.php");
?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
    const pickupRadio = document.getElementById('pickup');
    const addressRadio = document.getElementById('addressOption');
    const addressField = document.getElementById('address');

    pickupRadio.addEventListener('change', function() {
        if (pickupRadio.checked) {
            addressField.value = 'Каширское ш., 19, корп. 1, 115230';
            addressField.readOnly = true;
        }
    });

    addressRadio.addEventListener('change', function() {
        if (addressRadio.checked) {
            addressField.value = '';
            addressField.readOnly = false;
        }
    });

    // По умолчанию выбран пункт выдачи
    if (pickupRadio.checked) {
        addressField.value = 'Каширское ш., 19, корп. 1, 115230';
        addressField.readOnly = true;
    }
});

</script>
<script src="scripts/jquery-3.7.1.min.js"></script>
<script src="scripts/script.js"></script>
<script src="scripts/modal.js"></script>
