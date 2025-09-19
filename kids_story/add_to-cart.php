<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['product_id'])) {
        $product_id = (int)$_POST['product_id'];
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        
        // Добавляем товар в корзину
        addToCart($product_id, $quantity);
        
        // Получаем обновленные данные корзины
        $cart = getCart();
        $cart_count = countCartItems();
        $product_count = isset($cart[$product_id]) ? $cart[$product_id] : 0;
        
        echo json_encode([
            'success' => true,
            'cart_count' => $cart_count,
            'product_count' => $product_count
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Product ID is required']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
exit;