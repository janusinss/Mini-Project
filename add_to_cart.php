<?php
session_start();

// Check if the form was submitted via standard POST
if (isset($_POST['product_id'])) {
    $productId = $_POST['product_id'];

    // Initialize cart if it doesn't exist
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Logic: If item exists, increment; otherwise set to 1
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId]++;
    } else {
        $_SESSION['cart'][$productId] = 1;
    }

    // REDIRECT back to index.php so the user sees the update
    header('Location: index.php');
    exit;
} else {
    // Fallback if accessed directly
    header('Location: index.php');
    exit;
}
?>