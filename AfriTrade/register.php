<?php
session_start();
require_once 'config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = trim($_POST['phone'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'buyer';

    if ($phone && $full_name && $password) {
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE phone_number = ?");
        $stmt->execute([$phone]);
        if ($stmt->fetch()) {
            $error = 'Phone number already registered.';
        } else {
            $role_id = ($role === 'seller') ? 2 : 1;
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (phone_number, full_name, password_hash, role_id, pref_lang) VALUES (?, ?, ?, ?, 'en')");
            if ($stmt->execute([$phone, $full_name, $hashed, $role_id])) {
                $success = 'Registration successful. <a href="login.php" class="alert-link">Login here</a>';
            } else {
                $error = 'Registration failed.';
            }
        }
    } else {
        $error = 'All fields are required.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - AfriTrade</title>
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
<div class="container py-5" style="max-width: 500px;">
    <div class="card shadow">
        <div class="card-body p-4">
            <h2 class="text-center mb-4">Join AfriTrade</h2>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <label for="full_name" class="form-label">Full name</label>
                    <input type="text" class="form-control" id="full_name" name="full_name" required>
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone number (e.g., 0712345678)</label>
                    <input type="tel" class="form-control" id="phone" name="phone" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">I want to:</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="role" value="buyer" id="buyer" checked>
                        <label class="form-check-label" for="buyer">Buy goods</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="role" value="seller" id="seller">
                        <label class="form-check-label" for="seller">Sell goods</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100">Register</button>
            </form>
            <p class="text-center mt-3">Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>
</div>
<script>document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const phone = document.getElementById('phone');
            if (phone && phone.value.trim() === '') {
                alert('Please enter a phone number.');
                e.preventDefault();
            }
        });
    }
});</script>
</body>
</html>
