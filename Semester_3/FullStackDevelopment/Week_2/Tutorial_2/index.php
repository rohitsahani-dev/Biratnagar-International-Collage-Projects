

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>

<h1>Week 2 - Advanced PHP</h1>
<p>Full Stack Web Development - Week 2 Tutorial</p>

<?php
require_once "functions.php";

$categories = ["Laptops", "Phones", "Accessories", "Audio"];

echo "<h2>Exercise 1: Categories</h2>";

foreach ($categories as $category) {
    echo $category . "<br>";
}

$product = [
    "name" => "Wireless Mouse",
    "price" => 850,
    "stock" => 12
];

echo "<h2>Exercise 2: Single Product</h2>";

echo "Name: " . $product["name"] . "<br>";
echo "Price: " . formatPrice($product["price"]) . "<br>";
echo "Stock: " . $product["stock"] . "<br>";

$products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id"=>103, "name"=>"Laptop", "category"=>"Laptops", "price"=>65000, "stock"=>5],
    ["id"=>104, "name"=>"Headphones", "category"=>"Audio", "price"=>1500, "stock"=>8],
    ["id"=>105, "name"=>"Smartphone", "category"=>"Phones", "price"=>30000, "stock"=>15]
];

echo "<h2>Exercise 3: Product Catalogue</h2>";
echo "Total Products: " . count($products);

echo "<h2>Exercise 4: Product List</h2>";

foreach ($products as $product) {
    echo "Name: " . $product["name"] . "<br>";
    echo "Category: " . $product["category"] . "<br>";
    echo "Price: " . formatPrice($product["price"]) . "<br>";
    echo "Stock: " . $product["stock"] . "<br><hr>";
}

echo "<h2>Exercise 5: Products Above Rs. 500</h2>";

$expensiveProducts = array_filter($products, function($product) {
    return $product["price"] > 500;
});

foreach ($expensiveProducts as $product) {
    echo $product["name"] . " - " . formatPrice($product["price"]) . "<br>";
}

echo "<h2>Exercise 6: Low Stock Products</h2>";

$lowStock = array_filter($products, function($product) {
    return $product["stock"] < 10;
});

foreach ($lowStock as $product) {
    echo $product["name"] . " - Stock: " . $product["stock"] . "<br>";
}

echo "<h2>Exercise 7: Product Names</h2>";

$productNames = array_map(function($product) {
    return $product["name"];
}, $products);

foreach ($productNames as $name) {
    echo $name . "<br>";
}

echo "<h2>Exercise 8: Product Display</h2>";

$productDetails = array_map(function($product) {
    return $product["name"] . " - " . formatPrice($product["price"]);
}, $products);

foreach ($productDetails as $details) {
    echo $details . "<br>";
}

echo "<h2>Exercise 9: Total Stock Value</h2>";

$totalValue = array_reduce($products, function($total, $product) {
    return $total + ($product["price"] * $product["stock"]);
}, 0);

echo "Total Stock Value: " . formatPrice($totalValue);

echo "<h2>Exercise 10: Available Products</h2>";

$availableProducts = array_reduce($products, function($count, $product) {
    if ($product["stock"] > 0) {
        $count++;
    }
    return $count;
}, 0);

echo "Available Products: " . $availableProducts;

echo "<h2>Exercise 11: Reversed Catalogue</h2>";

$reversedProducts = array_reverse($products);

foreach ($reversedProducts as $product) {
    echo $product["name"] . "<br>";
}

echo "<h3>Original Catalogue</h3>";

foreach ($products as $product) {
    echo $product["name"] . "<br>";
}

echo "<h2>Exercise 12: Format Price</h2>";

echo formatPrice(850);

echo "<h2>Exercise 13: Products Under Rs. 1000</h2>";

$cheapProducts = getProductsUnderPrice($products, 1000);

foreach ($cheapProducts as $product) {
    echo $product["name"] . " - " . formatPrice($product["price"]) . "<br>";
}

echo "<h2>Exercise 14: Products Under Rs. 2000</h2>";

$cheapProducts = getProductsUnderPrice($products, 2000);

foreach ($cheapProducts as $product) {
    echo $product["name"] . " - " . formatPrice($product["price"]) . "<br>";
}
?>

</body>
</html>
