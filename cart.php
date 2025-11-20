<?php
include 'db.php';
session_start();

$cartItems = [];
$totalPrice = 0;

// Check if cart is not empty
if (!empty($_SESSION['cart'])) {
    // Extract just the IDs (e.g., 1, 2, 4)
    $ids = implode(',', array_keys($_SESSION['cart']));
    
    // Fetch details for ONLY the items in the cart
    $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Combine DB data with Session Quantity
    foreach ($products as $product) {
        $qty = $_SESSION['cart'][$product['id']];
        $subtotal = $product['price'] * $qty;
        
        $cartItems[] = [
            'name' => $product['name'],
            'price' => $product['price'],
            'qty' => $qty,
            'subtotal' => $subtotal
        ];
        $totalPrice += $subtotal;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Your Shopping Cart</h2>
    <a href="index.php" class="btn btn-secondary mb-3">&larr; Continue Shopping</a>

    <?php if (empty($cartItems)): ?>
        <div class="alert alert-warning">Your cart is empty!</div>
    <?php else: ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cartItems as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td>$<?= $item['price'] ?></td>
                    <td><?= $item['qty'] ?></td>
                    <td>$<?= number_format($item['subtotal'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                    <td><strong>$<?= number_format($totalPrice, 2) ?></strong></td>
                </tr>
            </tfoot>
        </table>
        
        <div class="text-end">
            <a href="checkout.php" class="btn btn-success btn-lg">Proceed to Checkout</a>
        </div>
    <?php endif; ?>
</body>
</html>