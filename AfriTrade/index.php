<?php
require_once 'config/db.php';
// Fetch all active products
try {
    $stmt = $pdo->query("
        SELECT p.*, u.full_name as seller_name, u.verification_tier 
        FROM products p 
        JOIN users u ON p.seller_id = u.user_id 
        WHERE p.status = 'active' 
        ORDER BY p.created_at DESC
    ");
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    $products = [];
    $error = "Failed to load products: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AfriTrade - Buy & Sell Locally</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="Assets/css/theme.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg py-2">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="Assets/img/Afri%20Trade.png" alt="AfriTrade Logo" height="80">
        </a>
        <div class="ms-auto">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="btn btn-outline-primary btn-sm me-2">Dashboard</a>
                <a href="logout.php" class="btn btn-outline-primary btn-sm">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-primary btn-sm me-2">Login</a>
                <a href="register.php" class="btn btn-primary btn-sm">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container py-4">
    <h1 class="mb-4">Marketplace</h1>
    <?php if (isset($error)): ?>
        <div class="alert alert-warning"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <div class="row">
        <?php if (count($products) > 0): ?>
            <?php foreach ($products as $product): ?>
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($product['title']) ?></h5>
                        <p class="card-text"><?= htmlspecialchars(substr($product['description'], 0, 80)) ?>...</p>
                        <p class="text-orange fw-bold">R <?= number_format($product['price'], 2) ?></p>
                        <p class="small text-muted">Seller: <?= htmlspecialchars($product['seller_name']) ?></p>
                        <a href="product_detail.php?id=<?= $product['product_id'] ?>" class="btn btn-primary btn-sm">View Details</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">No products listed yet. <a href="register.php" class="alert-link">Register as a seller</a> to add your first product.</div>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>