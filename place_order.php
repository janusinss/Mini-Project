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
        // START TRANSACTION: This ensures that if one part fails, everything cancels.
        // We don't want to create an order if the items fail to save!
        $pdo->beginTransaction();

        // 2. Insert into ORDERS table
        $sql = "INSERT INTO orders (customer_name, address, total_amount, status) VALUES (?, ?, ?, 'Pending')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $address, $total]);
        
        $orderId = $pdo->lastInsertId(); // Grab the ID of the order we just made

        // 3. Insert into ORDER_ITEMS table & UPDATE STOCK
        $sqlItem = "INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)";
        $sqlUpdateStock = "UPDATE products SET stock_qty = stock_qty - ? WHERE id = ?";
        
        $stmtItem = $pdo->prepare($sqlItem);
        $stmtStock = $pdo->prepare($sqlUpdateStock);

        foreach ($products as $p) {
            $qty = $_SESSION['cart'][$p['id']];
            
            // Save item
            $stmtItem->execute([$orderId, $p['id'], $qty]);
            
            // Decrease stock
            $stmtStock->execute([$qty, $p['id']]);
        }

        // Commit the transaction (Save everything permanently)
        $pdo->commit();

        // 4. Clear Cart
        unset($_SESSION['cart']);

        // Redirect to success
        header("Location: success.php?orderid=$orderId");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack(); // Undo everything if there was an error
        die("Order failed: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
}
?>