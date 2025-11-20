<?php
include 'db.php';
session_start();

// Calculate current cart count
$cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;

// Fetch products (Assuming you are using PDO based on your code snippet)
// If this line errors, check if your db.php uses $conn (MySQLi) or $pdo (PDO)
$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>FreshCart Market</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>🛒 FreshCart Market</h1>
        <a href="cart.php" class="btn btn-success position-relative">
            <i class="bi bi-cart-fill"></i> Cart
            <span id="cart-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                <?= $cartCount ?>
            </span>
        </a>
    </div>
    
    <div class="row">
        <?php foreach ($products as $product): ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm">

                    <img src="assets/images/<?php echo $product['image']; ?>" class="card-img-top" alt="Product Image" style="height: 200px; object-fit: cover;">

                    <div class="card-body d-flex flex-column">
                        
                        <h5 class="card-title"><?php echo $product['product_name']; ?></h5>

                        <div class="d-flex justify-content-between align-items-center mb-3 mt-auto">
                            
                            <span class="fw-bold fs-5">
                                $<?php echo number_format($product['price'], 2); ?>
                            </span>

                            <?php 
                            // FIX 4: Changed $row to $product
                            $stock = $product['stock']; 

                            if ($stock == 0) {
                                echo '<span class="badge bg-danger">Out of Stock</span>';
                            } elseif ($stock < 5) {
                                echo '<span class="text-danger fw-bold small">Only ' . $stock . ' left!</span>';
                            } else {
                                echo '<span class="text-muted small">Stock: ' . $stock . '</span>';
                            }
                            ?>
                        </div>

                        <?php if ($stock > 0): ?>
                            <form action="add_to_cart.php" method="POST">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <button type="submit" name="add_to_cart" class="btn btn-outline-primary w-100">
                                    Add to Cart
                                </button>
                            </form>
                        <?php else: ?>
                            <button class="btn btn-secondary w-100" disabled>
                                Out of Stock
                            </button>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</body>
</html>