
<?php

function formatPrice($price) {
    return "Rs. " . $price;
}

function getProductsUnderPrice($products, $maxPrice) {
    $cheapProducts = [];

    foreach ($products as $product) {
        if ($product["price"] <= $maxPrice) {
            $cheapProducts[] = $product;
        }
    }

    return $cheapProducts;
}

?>
