<?php

class Product {
    public $id;
    public $name;
    public $price;
    public $category;

    public function __construct($id, $name, $price, $category) {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->category = $category;
    }
}

function filterProductsByCategory($products, $categoryName) {
    $result = [];

    foreach ($products as $product) {
        if ($product->category === $categoryName) {
            $result[] = $product;
        }
    }

    return $result;
}

function applyDiscount($products, $percent) {
    $discountedProducts = [];

    foreach ($products as $product) {
        $newPrice = $product->price - ($product->price * $percent / 100);

        $discountedProducts[] = new Product(
            $product->id,
            $product->name,
            $newPrice,
            $product->category
        );
    }

    return $discountedProducts;
}

$products = [
    new Product(1, "Laptop", 1200, "Electronics"),
    new Product(2, "Smartphone", 800, "Electronics"),
    new Product(3, "T-shirt", 25, "Fashion"),
    new Product(4, "Sneakers", 100, "Fashion"),
    new Product(5, "Coffee Maker", 150, "Home Appliance"),
];

$electronics = filterProductsByCategory($products, "Electronics");

$discountedProducts = applyDiscount($products, 10);

print_r($electronics);
print_r($discountedProducts);

?>