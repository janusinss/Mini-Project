<?php
include 'db.php';
session_start();

// Calculate current cart count
$cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;

// Initialize variables
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$sort = $_GET['sort'] ?? '';

// Base SQL query
$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

// 1. Handle Search
if ($search) {
    $sql .= " AND name LIKE ?";
    $params[] = "%$search%";
}

// 2. Handle Category Filter
if ($category) {
    $sql .= " AND category = ?";
    $params[] = $category;
}

// 3. Handle Sorting
if ($sort === 'price_asc') {
    $sql .= " ORDER BY price ASC";
} elseif ($sort === 'price_desc') {
    $sql .= " ORDER BY price DESC";
} elseif ($sort === 'alpha') {
    $sql .= " ORDER BY name ASC";
}

// Fetch products
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch unique categories for the dropdown
$catStmt = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category");
$categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>FreshCart Market</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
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

    <div class="card p-3 mb-4 shadow-sm bg-light">
        <form method="GET" class="row g-2 align-items-center">
            
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Search items..." value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>

            <div class="col-md-3">
                <select name="category" class="form-select" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat ?>" <?= $category === $cat ? 'selected' : '' ?>>
                            <?= $cat ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <select name="sort" class="form-select" onchange="this.form.submit()">
                    <option value="" disabled <?= empty($sort) ? 'selected' : '' ?>>Sort by...</option>
                    <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                    <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                    <option value="alpha" <?= $sort === 'alpha' ? 'selected' : '' ?>>Name: A-Z</option>
                </select>
            </div>

            <div class="col-md-2 d-grid">
                <a href="index.php" class="btn btn-outline-secondary">Reset</a>
            </div>

        </form>
    </div>
    
    <div class="row">
        <?php if (count($products) > 0): ?>
            <?php foreach ($products as $product): ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm">

                        <?php $imgName = $product['image'] ?? 'default.jpg'; ?>
                        <div class="position-relative">
                            <img src="assets/images/<?php echo $imgName; ?>" class="card-img-top" alt="Product Image" style="height: 200px; object-fit: cover;">
                            <span class="position-absolute top-0 start-0 badge bg-info text-dark m-2">
                                <?= $product['category'] ?>
                            </span>
                        </div>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo $product['name']; ?></h5>

                            <div class="d-flex justify-content-between align-items-center mb-3 mt-auto">
                                <span class="fw-bold fs-5">
                                    $<?php echo number_format($product['price'], 2); ?>
                                </span>
                                <?php 
                                $stock = $product['stock_qty']; 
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
                                <button class="btn btn-secondary w-100" disabled>Out of Stock</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <h3 class="text-muted">No products found matching your search.</h3>
                <a href="index.php" class="btn btn-primary mt-3">View All Products</a>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>