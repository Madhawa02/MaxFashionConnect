<?php
session_start();

// Make sure product ID and quantity are sent
if(isset($_POST['product_id']) && isset($_POST['quantity'])){
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);

    // Initialize cart if not exists
    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = [];
    }

    // If product already in cart, update quantity
    if(isset($_SESSION['cart'][$product_id])){
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }

    echo json_encode([
        'status' => 'success',
        'message' => 'Product added to cart',
        'cart_count' => count($_SESSION['cart'])
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid data'
    ]);
}
?>
