    <?php
session_start();
include 'db.php';

// If cart is empty, kick them back to the shop
if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

// Calculate Total Again (Security best practice: never trust the total sent from the front-end)
$ids = implode(',', array_keys($_SESSION['cart']));
$stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
foreach ($products as $p) {
    $total += $p['price'] * $_SESSION['cart'][$p['id']];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h3>Finalize Order</h3>
                </div>
                <div class="card-body">
                    <h4 class="mb-4">Total to Pay: <span class="text-success">$<?= number_format($total, 2) ?></span></h4>
                    
                    <form action="place_order.php" method="POST">
                        <div class="mb-3">
                            <label>Full Name</label>
                            <input type="text" name="customer_name" class="form-control" required placeholder="John Doe">
                        </div>
                        <div class="mb-3">
                            <label>Delivery Address</label>
                            <textarea name="address" class="form-control" rows="3" required placeholder="123 Zamboanga Street..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Payment Method</label>
                            <select class="form-select">
                                <option>Cash on Delivery (COD)</option>
                                </select>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100 btn-lg">Confirm Order</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>