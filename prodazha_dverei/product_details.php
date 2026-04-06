<?php
    session_start();
    include "core/header.php";
    include "vendor/conn.php";

    $productId = $_GET['id'];

    $query = "SELECT * FROM products WHERE id = $productId";
    $result = mysqli_query($conn, $query);
    echo "<div class='container'>";
    echo "<div class='product-details-container'>";
    echo "<div class='left'>";
    if ($result && mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);
        $imagesUrls = $product['slider'];

        if ($imagesUrls) {
            echo "<div class='product-details-slider'>";
            foreach (explode(',', $imagesUrls) as $imageUrl) {
                echo "<div class='slider-item'><img class='img_det img-fluid' src='$imageUrl' alt='Product Image'></div>";
            }
            echo "</div>";
            echo "</div>";
        }
        echo "<div class='right'>";
        echo "<p class='product-name-details'>" . $product['product_name'] . "</p>";
        if($product['quant']>0){
            echo "<p class='product-description-details'> На складе: " . $product['quant'] . " шт.</p>"; 
        }
        else{
            echo "<p class='product-description-details text-warning'> Товар закончился </p>";
        }
        echo "<p class='product-price-details'>" . $product['price'] . " р.</p>";
        echo "<p class='product-description-details'><span class='fw-bold'>Цвета: </span>" . $product['color'] . "</br> <span class='fw-bold'>Описание: </span> " . $product['description'] . "</br> <span class='fw-bold'>Особенности:</span>  " . $product['osob'] . "</br><span class='fw-bold'> Покрытие/Отделка: </span> " . $product['pokrut'] . " </br><span class='fw-bold'> Материал/Конструктив:</span>  " . $product['material'] . " </br> <span class='fw-bold'>Кромка:</span>  " . $product['krom'] . "</br> <span class='fw-bold'>Толщина:</span>  " . $product['tolshina'] . "</br><span class='fw-bold'> Тип двери:</span>  " . $product['type'] . "</br><span class='fw-bold'> Материалы: </span> " . $product['mater'] . "</br><span class='fw-bold'> Стиль: </span> " . $product['style'] . "</p>";
        echo "<div class='bot'>";
        if($product['quant']>0){
            echo "<a href='#' class='buy-button' data-product-id='" . $product['id'] . "'>В корзину</a>";
        }
        else{
            echo "<a href='#' class='buy-button disabled' data-product-id='" . $product['id'] . "'>В корзину</a>";
        }
        echo "</div>";
        echo "</div>";
    } else {
        echo "<p>Товар не найден.</p>";
    }

    echo "</div>";
    echo "<p class='msg1 none'></p>";
    echo "</div>";
?>


<?php 
    include "core/footer.php";
?>
<script src="scripts/jquery-3.7.1.min.js"></script>
<script src="scripts/script.js"></script>   
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script>
    $(document).ready(function(){
        $(window).on('load', function(){
            $('.product-details-slider').slick({
                dots: false,
                infinite: true,
                speed: 500,
                slidesToShow: 1,
                adaptiveHeight: true
            });
        });
    });
</script>