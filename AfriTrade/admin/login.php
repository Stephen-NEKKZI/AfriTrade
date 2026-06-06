<?php
session_start();
require_once '../config/db.php';

$error = '';

$is_post = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';

if ($is_post) {
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($phone && $password) {
        $stmt = $pdo->prepare("SELECT u.*, r.role_name FROM users u JOIN roles r ON u.role_id = r.role_id WHERE u.phone_number = ?");
        $stmt->execute([$phone]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            if ($user['role_name'] === 'admin' || $user['role_name'] === 'moderator') {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['role'] = $user['role_name'];
                $_SESSION['full_name'] = $user['full_name'];
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'You do not have admin/moderator privileges.';
            }
        } else {
            $error = 'Invalid phone number or password.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AfriTrade Admin - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../Assets/css/theme.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg py-2">
        <div class="container">
            <a class="navbar-brand" href="../index.php">
                <img src="../Assets/img/Afri%20Trade.png" alt="AfriTrade Logo" height="80">
            </a>
            <div class="ms-auto">
                <a href="../logout.php" class="btn btn-outline-primary btn-sm">Logout</a>
            </div>
        </div>
    </nav>

<div class="container py-5" style="max-width: 420px;">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h1 class="h4 mb-3">Admin / Moderator Login</h1>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone number</label>
                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="+27XXXXXXXXX" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button class="btn btn-primary w-100" type="submit">Sign in</button>
            </form>
            <p class="text-center mt-3 mb-0">
                Not an admin? <a href="/login.php">Go to user login</a>
            </p>
        </div>
    </div>
</div>
</body>
</html>