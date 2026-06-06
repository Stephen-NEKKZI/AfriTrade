<?php
require_once 'config/db.php';
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("
    SELECT p.*, u.full_name as seller_name, u.phone_number as seller_phone, u.verification_tier 
    FROM products p 
    JOIN users u ON p.seller_id = u.user_id 
    WHERE p.product_id = ? AND p.status = 'active'
");
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) {
    header('HTTP/1.0 404 Not Found');
    die("Product not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($product['title']) ?> - AfriTrade</title>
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
    <div class="card">
        <div class="card-body">
            <h1><?= htmlspecialchars($product['title']) ?></h1>
            <p class="text-orange fw-bold fs-3">R <?= number_format($product['price'], 2) ?></p>
            <p><strong>Condition:</strong> <?= $product['condition'] ?></p>
            <p><strong>Meetup:</strong> <?= htmlspecialchars($product['meetup_location'] ?: 'To be arranged') ?></p>
            <p><strong>Description:</strong><br><?= nl2br(htmlspecialchars($product['description'])) ?></p>
            <hr>
            <h5>Seller Info</h5>
            <p>Name: <?= htmlspecialchars($product['seller_name']) ?><br>
            Phone: <?= htmlspecialchars($product['seller_phone']) ?><br>
            Verification: <?= $product['verification_tier'] == '2' ? '✓ Verified' : 'Basic' ?></p>
            <a href="index.php" class="btn btn-secondary">← Back to listings</a>
            <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != $product['seller_id']): ?>
                <a href="tel:<?= $product['seller_phone'] ?>" class="btn btn-primary">Call Seller</a>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>