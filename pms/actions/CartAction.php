<?php
session_start();
require '../inc/function.php';

$action = $_POST['action'] ?? '';
$product_id = (int)($_POST['product_id'] ?? 0);

$products = get_products();
$found = null;
foreach($products as $p){
    if($p['id'] == $product_id){
        $found = $p;
        break;
    }
}

if(!$found){
    header('Location: ../index.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];

if($action === 'add'){
    if(isset($cart[$product_id])){
        $cart[$product_id] += 1;
    } else {
        $cart[$product_id] = 1;
    }
} elseif($action === 'delete'){

    if(isset($cart[$product_id])){
        unset($cart[$product_id]);
    }
} elseif($action === 'update'){
    $qty = (int)($_POST['qty'] ?? 1);
    if($qty <= 0){
        unset($cart[$product_id]);
    } else {
        $cart[$product_id] = $qty;
    }
}

$_SESSION['cart'] = $cart;

header('Location: ../cart.php'); 
exit;
?>