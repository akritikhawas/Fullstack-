<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <?php

     
 // Exercise 1: Indexed Array
    echo "<h2>Exercise 1: Product Categories</h2>";

    $categories = ["Laptops", "Phones", "Accessories", "Audio"];

    foreach ($categories as $category) {
        echo $category . "<br>";
    }


    // Exercise 2: Associative Array
    echo "<h2>Exercise 2: Single Product</h2>";

    $product = [
        "name" => "Wireless Mouse",
        "price" => 850,
        "stock" => 12
    ];

    echo "Product Name: " . $product["name"] . "<br>";
    echo "Price: Rs. " . $product["price"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br>";


    // Exercise 3: Multidimensional Product Catalogue
    echo "<h2>Exercise 3: Product Catalogue</h2>";

    $products = [
        [
            "id" => 101,
            "name" => "Wireless Mouse",
            "category" => "Accessories",
            "price" => 850,
            "stock" => 12
        ],
        [
            "id" => 102,
            "name" => "USB-C Cable",
            "category" => "Accessories",
            "price" => 350,
            "stock" => 25
        ],
        [
            "id" => 103,
            "name" => "Laptop",
            "category" => "Laptops",
            "price" => 75000,
            "stock" => 5
        ],
        [
            "id" => 104,
            "name" => "Smartphone",
            "category" => "Phones",
            "price" => 45000,
            "stock" => 8
        ],
        [
            "id" => 105,
            "name" => "Headphones",
            "category" => "Audio",
            "price" => 2500,
            "stock" => 15
        ]
    ];

    foreach ($products as $productItem) {
        echo "ID: " . $productItem["id"] . "<br>";
        echo "Name: " . $productItem["name"] . "<br>";
        echo "Category: " . $productItem["category"] . "<br>";
        echo "Price: Rs. " . $productItem["price"] . "<br>";
        echo "Stock: " . $productItem["stock"] . "<br><hr>";
    }


    // Exercise 4: Display Product List using foreach
    echo "<h2>Exercise 4: Product List</h2>";

    foreach ($products as $productItem) {
        echo "Name: " . $productItem["name"] . "<br>";
        echo "Category: " . $productItem["category"] . "<br>";
        echo "Price: Rs. " . $productItem["price"] . "<br>";
        echo "Stock: " . $productItem["stock"] . "<br><hr>";
    }


    // Exercise 5: array_filter() - Price greater than 500
    echo "<h2>Exercise 5: Products Price Greater Than 500</h2>";

    $expensiveProducts = array_filter($products, function ($productItem) {
        return $productItem["price"] > 500;
    });

    foreach ($expensiveProducts as $productItem) {
        echo $productItem["name"] . " - Rs. " . $productItem["price"] . "<br>";
    }


    // Exercise 6: array_filter() - Stock below 10
    echo "<h2>Exercise 6: Products with Stock Below 10</h2>";

    $lowStockProducts = array_filter($products, function ($productItem) {
        return $productItem["stock"] < 10;
    });

    foreach ($lowStockProducts as $productItem) {
        echo $productItem["name"] . " - Stock: " . $productItem["stock"] . "<br>";
    }


    // Exercise 7: array_map() - Product names
    echo "<h2>Exercise 7: All Product Names</h2>";

    $productNames = array_map(function ($productItem) {
        return $productItem["name"];
    }, $products);

    foreach ($productNames as $name) {
        echo $name . "<br>";
    }


    // Exercise 8: array_map() - Product display strings
    echo "<h2>Exercise 8: Product Display Strings</h2>";

    $productDisplay = array_map(function ($productItem) {
        return $productItem["name"] . " - Rs. " . $productItem["price"];
    }, $products);

    foreach ($productDisplay as $display) {
        echo $display . "<br>";
    }


    // Exercise 9: array_reduce() - Total stock value
    echo "<h2>Exercise 9: Total Stock Value</h2>";

    $totalStockValue = array_reduce($products, function ($total, $productItem) {
        return $total + ($productItem["price"] * $productItem["stock"]);
    }, 0);

    echo "Total Stock Value: Rs. " . $totalStockValue . "<br>";


    // Exercise 10: array_reduce() - Count products with stock greater than zero
    echo "<h2>Exercise 10: Available Products Count</h2>";

    $availableProducts = array_reduce($products, function ($count, $productItem) {
        if ($productItem["stock"] > 0) {
            return $count + 1;
        }

        return $count;
    }, 0);

    echo "Available Products: " . $availableProducts . "<br>";


    // Exercise 11: array_reverse() - Reverse catalogue
    echo "<h2>Exercise 11: Reversed Product Catalogue</h2>";

    $reversedProducts = array_reverse($products);

    foreach ($reversedProducts as $productItem) {
        echo $productItem["name"] . "<br>";
    }

    ?>
</body>
</html>

