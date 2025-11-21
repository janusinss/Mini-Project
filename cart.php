<?php
include 'db.php';
session_start();

$cartItems = [];
$totalPrice = 0;

// Check if cart is not empty
if (!empty($_SESSION['cart'])) {
    // Extract just the IDs (e.g., 1, 2, 4)
    // We use array_keys because the ID is the 'key' and the quantity is the 'value'
    $ids = implode(',', array_keys($_SESSION['cart']));

    // Fetch details for ONLY the items in the cart
    // NOTE: We select 'name' explicitly if your DB column is 'name'
    // If your DB column is 'product_name', change 'name' below to 'product_name'
    $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Combine DB data with Session Quantity
    // Combine DB data with Session Quantity
    foreach ($products as $product) {
        $qty = $_SESSION['cart'][$product['id']];
        $subtotal = $product['price'] * $qty;
        
        $cartItems[] = [
            'id' => $product['id'],   // <--- ADD THIS LINE (We need the ID for the delete button)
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">    
</head>
<body class="container mt-5">
    <h2><i class="bi bi-cart-check"></i> Your Shopping Cart</h2>
    <a href="index.php" class="btn btn-secondary mb-3">&larr; Continue Shopping</a>

    <?php if (empty($cartItems)): ?>
        <div class="alert alert-warning text-center py-5">
            <h4>Your cart is empty!</h4>
            <p>Go back and add some fresh groceries.</p>
            <a href="index.php" class="btn btn-primary">Start Shopping</a>
        </div>
    <?php else: ?>
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-hover">
                    <thead class="table-light">
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th> </tr>
            </thead>
                <tbody>
                    <?php foreach ($cartItems as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td>$<?= number_format($item['price'], 2) ?></td>
                        <td>
                            <span class="badge bg-primary rounded-pill"><?= $item['qty'] ?></span>
                        </td>
                        <td class="fw-bold">$<?= number_format($item['subtotal'], 2) ?></td>
                        <td>
                            <form action="remove_from_cart.php" method="POST">
                                <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i> Remove
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end text-muted">Total:</td>
                            <td class="fs-4 fw-bold text-success">$<?= number_format($totalPrice, 2) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        
        <div class="text-end mt-4">
            <a href="checkout.php" class="btn btn-success btn-lg shadow">
                Proceed to Checkout <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    <?php endif; ?>
</body>
</html>