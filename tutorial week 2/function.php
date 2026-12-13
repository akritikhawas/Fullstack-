// Exercise 12: formatPrice() function
    echo "<h2>Exercise 12: Format Price</h2>";

    function formatPrice($price) {
        return "Rs. " . $price;
    }

    echo formatPrice(850) . "<br>";


    // Exercise 13: getProductsUnderPrice() function
    echo "<h2>Exercise 13: Products at or Below Rs. 1000</h2>";

    function getProductsUnderPrice($products, $maxPrice) {
        return array_filter($products, function ($productItem) use ($maxPrice) {
            return $productItem["price"] <= $maxPrice;
        });
    }

    $cheapProducts = getProductsUnderPrice($products, 1000);

    foreach ($cheapProducts as $productItem) {
        echo $productItem["name"] . " - " . formatPrice($productItem["price"]) . "<br>";
    }


