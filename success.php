<!DOCTYPE html>
<html>
<head>
    <title>Order Success</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="container mt-5 text-center">
    <div class="card p-5 shadow-sm">
        <h1 class="text-success display-1">✔</h1>
        <h2 class="mb-4">Order Placed Successfully!</h2>
        <p class="lead">Thank you. Your order ID is <strong>#<?= htmlspecialchars($_GET['orderid']) ?></strong>.</p>
        <p>We will deliver your groceries to the address provided.</p>
        
        <a href="index.php" class="btn btn-primary mt-3">Shop Again</a>
    </div>
</body>
</html>