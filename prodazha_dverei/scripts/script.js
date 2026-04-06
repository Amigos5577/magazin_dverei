// Регисрация
$('.register_btn').click(function(e){
    e.preventDefault();
    $(`input`).removeClass('error');
    let login = $('input[name="login"]').val();
    let email = $('input[name="email"]').val();
    let password = $('input[name="password"]').val();
    let password_confirm = $('input[name="password_confirm"]').val();

    let formData = new FormData();
    formData.append('login',login);
    formData.append('email',email);
    formData.append('password',password);
    formData.append('password_confirm',password_confirm);

    $.ajax({
        url: '../vendor/reg_back.php',
        type: 'POST',
        dataType: 'json',
        processData: false, 
        contentType: false,
        data: formData,
        success: function(data){
            if(data.status === true){
                document.location.href = 'auth.php';
            }
            else{
                if (data.type === 1){
                    data.fields.forEach(function(field){
                        $(`input[name="${field}"]`).addClass('error');
                    });
                }
                $('.msg').removeClass('none').text(data.message);
            }
        }
    });

});


// Авторизация
$('.auth_btn').click(function(e){
    e.preventDefault();
    $(`input`).removeClass('error');
    let login = $('input[name="login"]').val();
    let password = $('input[name="password"]').val();

    $.ajax({
        url: '../vendor/auth_back.php',
        type: 'POST',
        dataType: 'json',
        data: {
            login: login,
            password: password
        },
        success: function(data){
            if(data.status === true){
                document.location.href = '/vendor/profile.php';
            }
            else{
                if (data.type === 1){
                    data.fields.forEach(function(field){
                        $(`input[name="${field}"]`).addClass('error');
                    });
                }
                $('.msg').removeClass('none').text(data.message);
            }
        }
    });

});

// Добавление в корзину
$(document).ready(function () {
    $('.buy-button').click(function (e) {
        e.preventDefault();

        var productId = $(this).data('product-id');

        $.ajax({
            url: '../vendor/add-to-cart.php',
            type: 'POST',
            data: {
                productId: productId
            },
            dataType: 'json',
            success: function (data) {
                if (data.status === true) {
                    $('.msg1').removeClass('none').text(data.message);
                    setTimeout(function() {
                        $('.msg1').addClass('none');
                    }, 3000); 
                    updateCartCount();
                } else {
                    $('.msg1').removeClass('none').text(data.message);
                }
            }
        });
        
    });
    function updateCartCount() {
        $.ajax({
            type: "GET",
            url: "get_cart_count.php", 
            success: function (count) {
                $(".cart-count").text(count);
            }
        });
    }
    
    updateCartCount();
});


// Плюс, минус и удаление из корзины

$(document).ready(function() {

    function updateCartCount() {
        $.ajax({
            type: "GET",
            url: "../vendor/get_cart_count.php", 
            success: function (count) {
                $(".cart-count").text(count);
            }
        });
    }

    // Плюс
    $('.quantity-button.plus').click(function() {
        var itemQuantityElement = $(this).siblings('.item-quantity');
        var currentQuantity = parseInt(itemQuantityElement.text());
        var newQuantity = currentQuantity + 1;
        updateCartQuantity(this, newQuantity);
    });

    // Минус
    $('.quantity-button.minus').click(function() {
        var itemQuantityElement = $(this).siblings('.item-quantity');
        var currentQuantity = parseInt(itemQuantityElement.text());
        var newQuantity = Math.max(currentQuantity - 1, 1);
        updateCartQuantity(this, newQuantity);
    });

    // Обновление количества товара
    function updateCartQuantity(button, newQuantity) {
        var cartItemId = $(button).data('cart-item-id');
        $.ajax({
            type: 'POST',
            url: '../vendor/update_cart_quantity.php',
            data: {
                cartItemId: cartItemId,
                newQuantity: newQuantity
            },
            dataType: 'json'
        }).done(function(response) {
            if (response.status) {
                $(button).siblings('.item-quantity').text(newQuantity);
                updateCartTotal();
                updateCartCount();
            } else {
                alert('Ошибка при обновлении количества товара: ' + response.message);
            }
        }).fail(function() {
            alert('Ошибка при отправке запроса на сервер');
        });
    }

    // Удаление товара из корзины
    $('.remove-button').click(function() {
        var button = this;
        var cartItemId = $(button).data('cart-item-id');
        removeCartItem(cartItemId, button);
    });

    function removeCartItem(cartItemId, button) {
        $.ajax({
            type: 'POST',
            url: '../vendor/remove_cart_item.php',
            data: {
                cartItemId: cartItemId
            },
            dataType: 'json'
        }).done(function(response) {
            if (response.status) {
                $(button).closest('.cart-item').remove();
                updateCartTotal();
                updateCartCount();
                if ($('.cart-item').length === 0) {
                    $('#empty-cart-message').show();
                    $('.cart-container').hide();
                    $('.button_basket').hide();
                    $('.total-price').hide();
                    $('.total-price1').hide();
                }
            } else {
                alert('Ошибка: ' + response.message);
            }
        }).fail(function() {
            alert('Ошибка');
        });
    }

    // Обновление общей суммы
    function updateCartTotal() {
        $.ajax({
            type: 'GET',
            url: '../vendor/update_cart_total.php'
        }).done(function(totalPrice) {
            $('.total-price').text('Общая сумма: ' + totalPrice + ' р.');

        }).fail(function() {
            alert('Ошибка при обновлении общей суммы корзины');
        });
    }
    updateCartCount();
    updateCartTotal();
});


// Запись товаров в таблицу cart

$(document).ready(function () {
    $('#orderForm').submit(function (e) {
        e.preventDefault(); 
        var formData = $(this).serialize(); 

        $.ajax({
            type: 'POST',
            url: '../vendor/process_order.php',
            data: formData,
            dataType: 'json',
            success: function (response) {
                if (response.status === true) {
                    document.location.href = '../vendor/profile.php';
                    $('.cart-item').remove();
                    $('.total-price').remove();
                    $('.btn_div').remove();
                    updateCartTotal();
                    updateCartCount();
                } else {
                    $('.msg1').removeClass('none').text(response.message);
                }
            },
            error: function () {
                alert('Произошла ошибка при отправке запроса.');
            }
        });

    });


});

