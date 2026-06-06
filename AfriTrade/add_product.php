<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'seller') {
    header('Location: login.php');
    exit;
}
require_once 'config/db.php';
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $condition = $_POST['condition'];
    $meetup_location = trim($_POST['meetup_location']);
    $category_id = intval($_POST['category_id']);

    if ($title && $description && $price && $condition) {
        $stmt = $pdo->prepare("INSERT INTO products (seller_id, category_id, title, description, price, `condition`, meetup_location, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'active')");
        if ($stmt->execute([$_SESSION['user_id'], $category_id, $title, $description, $price, $condition, $meetup_location])) {
            $success = "Product added successfully!";
        } else {
            $error = "Failed to add product.";
        }
    } else {
        $error = "Please fill all required fields.";
    }
}
$cats = $pdo->query("SELECT * FROM categories")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Product - AfriTrade</title>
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
<div class="container py-4" style="max-width: 700px;">
    <div class="card">
        <div class="card-body">
            <h2 class="mb-4">List an Item</h2>
            <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
            <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">Select category</option>
                        <?php foreach ($cats as $cat): ?>
                            <option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="4" class="form-control" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Price (ZAR)</label>
                    <input type="number" step="0.01" name="price" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Condition</label>
                    <select name="condition" class="form-select" required>
                        <option value="New">New</option>
                        <option value="Good">Good</option>
                        <option value="Fair">Fair</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Meetup Location (Township/City)</label>
                    <input type="text" name="meetup_location" class="form-control" placeholder="e.g., Soweto, Khayelitsha">
                </div>
                <button type="submit" class="btn btn-primary">Post Listing</button>
                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>