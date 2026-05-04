<?php
$products = json_decode(file_get_contents("products.json"), true);

foreach ($products as $p) {
    echo "
    <div class='card'>
        <img src='{$p["product-image"]}'>

        <div class='product-info'>
            <h2>{$p["product-name"]}</h2>
        </div>

        <p class='about-product'>{$p["product-about"]}</p>

        <div class='action-container'>
            <p class='price'>{$p["product-price"]}</p>

            <button 
                class='btnAddCart'
                hx-post='add-to-cart.php'
                hx-vals='{\"name\":\"{$p["product-name"]}\",\"price\":\"{$p["product-price"]}\"}'
                hx-target='#cart-count'
                hx-swap='innerHTML'>
                Add to Cart
            </button>
        </div>
    </div>
    ";
}
?>
