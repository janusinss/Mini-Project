<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SESSION['cart'])) {
    
    $name = $_POST['customer_name'];
    $address = $_POST['address'];
    
    // 1. Calculate Total one last time
    $ids = implode(',', array_keys($_SESSION['cart']));
    $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $total = 0;
    foreach ($products as $p) {
        $total += $p['price'] * $_SESSION['cart'][$p['id']];
    }

    try {
        // START TRANSACTION
        $pdo->beginTransaction();

        // 2. Insert into ORDERS table
        $sql = "INSERT INTO orders (customer_name, address, total_amount, status) VALUES (?, ?, ?, 'Pending')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $address, $total]);
        
        $orderId = $pdo->lastInsertId(); 

        // 3. Insert into ORDER_ITEMS table
        $sqlItem = "INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)";
        $stmtItem = $pdo->prepare($sqlItem);

        // 4. Prepare Stock Update (Using 'stock_qty' based on your database)
        $sqlUpdateStock = "UPDATE products SET stock_qty = stock_qty - ? WHERE id = ?";
        $stmtStock = $pdo->prepare($sqlUpdateStock);

        foreach ($products as $p) {
            $qty = $_SESSION['cart'][$p['id']];

            // Save item
            $stmtItem->execute([$orderId, $p['id'], $qty]);
            
            // Decrease stock
            $stmtStock->execute([$qty, $p['id']]);
        }

        // Commit the transaction
        $pdo->commit();

        // 5. Clear Cart and Redirect
        unset($_SESSION['cart']);
        
        header("Location: success.php?orderid=$orderId");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Order failed: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
    exit;
}
?>