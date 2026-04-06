<?php 
    session_start();
    include "vendor/conn.php";
    include "core/header.php";


    if (!isset($_SESSION["user"])) {
        $alert = "<p class='alert'>Для начала нужно авторизоваться - <a href='auth.php' class='auth_katalog'>войти</a></p>";
        echo $alert;
    } else {
        
        $query_apex = "SELECT * FROM products LIMIT 4";
        $result = mysqli_query($conn, $query_apex); ?>

        <div class="container">
        
        <?php
        
        if (mysqli_num_rows($result) > 0) {
            echo "<div class='product_block'>";
            
            while ($check_prod = mysqli_fetch_assoc($result)) {
                $productId = $check_prod['id'];
                $check = mysqli_query($conn,"SELECT * FROM products WHERE id = $productId");
                $row = mysqli_fetch_assoc($check);
                echo "<div class='product'>";
                echo "<a  href='product_details.php?id=" . $check_prod['id'] . "' class='details-button'><img src='" . $check_prod['image_url'] . "' alt='Product Image' class='product-image'></a>";
                echo "<a  href='product_details.php?id=" . $check_prod['id'] . "' class='details-button'><p class='product-name'>" . $check_prod['product_name'] . "</p></a>";
                echo "<p class='product-price'>" . $check_prod['price'] . " р.</p>";
                if($row['quant']>0){
                    echo "<a href='#' class='buy-button' data-product-id='" . $check_prod['id'] . "'>В корзину</a>";
                }
                else{
                    echo "<a href='#' class='buy-button disabled' data-product-id='" . $product['id'] . "'>В корзину</a>";
                }
                
                echo "</div>";
    
                
            }
            echo "</div>";
            echo "<p class='msg1 none'></p>";
        } else {
            echo "<p class='no-products'>На данный момент товаров нет в наличии.</p>";
        }
    }
    ?>
    </div>

    <?php 

    if (!isset($_SESSION["user"])) {
        
    } else {
        
        $query_apex = "SELECT * FROM products ORDER BY id LIMIT 4 OFFSET 4";
        $result = mysqli_query($conn, $query_apex); ?>

        <div class="container">
        
        <?php
        
        if (mysqli_num_rows($result) > 0) {
            echo "<div class='product_block'>";
            while ($check_prod = mysqli_fetch_assoc($result)) {

                echo "<div class='product'>";
                echo "<a  href='product_details.php?id=" . $check_prod['id'] . "' class='details-button'><img src='" . $check_prod['image_url'] . "' alt='Product Image' class='product-image'></a>";
                echo "<a  href='product_details.php?id=" . $check_prod['id'] . "' class='details-button'><p class='product-name'>" . $check_prod['product_name'] . "</p></a>";
                echo "<p class='product-price'>" . $check_prod['price'] . " р.</p>";
                echo "<a href='#' class='buy-button' data-product-id='" . $check_prod['id'] . "'>В корзину</a>";
                echo "</div>";

                
            }
            echo "</div>";
            echo "<p class='msg1 none'></p>";
        } else {
            echo "<p class='no-products'>На данный момент товаров нет в наличии.</p>";
        }
    }
    ?>
    </div>




    

    







<?php 
    include "core/footer.php";
?>
    <script src="scripts/jquery-3.7.1.min.js"></script>
    <script src="scripts/script.js"></script>   
