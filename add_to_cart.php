<?php
session_start(); // Start the memory engine

// Get the raw JSON data sent from the JavaScript
$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['product_id'])) {
    $productId = $data['product_id'];

    // Initialize cart if it doesn't exist yet
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Logic: If item already in cart, increase quantity. If not, add it.
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId]++;
    } else {
        $_SESSION['cart'][$productId] = 1;
    }

    // Count total items to send back to the frontend
    $totalItems = array_sum($_SESSION['cart']);

    // Send a success response back to the browser
    echo json_encode(['status' => 'success', 'cart_count' => $totalItems]);
} else {
    echo json_encode(['status' => 'error']);
}
?>