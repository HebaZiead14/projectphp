<?php
session_start();
require_once '../inc/function.php';

if(isset($_POST['add_product'])){
    $products = get_products();
    $newProduct = [
        "id" => time(), 
        "name" => $_POST['name'],
        "price" => floatval($_POST['price']),
        "image" => $_POST['image'] ?? "default.jpg"
    ];
    $products[] = $newProduct;
    write_json(__DIR__ . '/../data/products.json', $products);
    header("Location: ../index.php");
    exit;
}
?>