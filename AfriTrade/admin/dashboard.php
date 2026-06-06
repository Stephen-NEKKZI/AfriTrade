<?php
session_start();
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'moderator')) {
    header('Location: login.php');
    exit;
}
require_once '../config/db.php';

$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalTransactions = $pdo->query("SELECT COUNT(*) FROM transactions")->fetchColumn();
$pendingDisputes = $pdo->query("SELECT COUNT(*) FROM disputes WHERE status = 'open'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - AfriTrade</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../Assets/css/theme.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
    <div class="row">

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

        <main class="col-md-10 ms-sm-auto px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1>Dashboard</h1>
                <span class="text-white">Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?> (<?= $_SESSION['role'] ?>)</span>
            </div>

            <div class="row">
                <div class="col-md-3 mb-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">Total Users</h5>
                            <p class="display-6"><?= $totalUsers ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">Products Listed</h5>
                            <p class="display-6"><?= $totalProducts ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">Transactions</h5>
                            <p class="display-6"><?= $totalTransactions ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">Open Disputes</h5>
                            <p class="display-6"><?= $pendingDisputes ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <h5>Quick Actions</h5>
                    <a href="users.php" class="btn btn-primary">Manage User Roles (RBAC)</a>
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>