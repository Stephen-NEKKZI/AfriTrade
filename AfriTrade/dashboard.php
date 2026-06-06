<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once 'config/db.php';
// Fetch user's own products if seller
$my_products = [];
if ($_SESSION['role'] === 'seller') {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE seller_id = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $my_products = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Dashboard - AfriTrade</title>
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
    <h1>My Dashboard</h1>
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Your Info</h5>
                    <p>Role: <strong><?= $_SESSION['role'] ?></strong></p>
                    <p>You can <?= ($_SESSION['role'] === 'seller') ? 'list items for sale' : 'browse and buy items' ?>.</p>
                    <?php if ($_SESSION['role'] === 'seller'): ?>
                        <a href="add_product.php" class="btn btn-primary">Add New Product</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php if ($_SESSION['role'] === 'seller' && count($my_products) > 0): ?>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Your Listings</h5>
                    <ul class="list-unstyled">
                        <?php foreach ($my_products as $prod): ?>
                            <li><a href="product_detail.php?id=<?= $prod['product_id'] ?>" class="text-white"><?= htmlspecialchars($prod['title']) ?></a> - R <?= number_format($prod['price'], 2) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>