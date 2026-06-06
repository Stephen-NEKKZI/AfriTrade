<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_role'])) {
    $user_id = $_POST['user_id'];
    $new_role_id = $_POST['role_id'];
    $stmt = $pdo->prepare("UPDATE users SET role_id = ? WHERE user_id = ?");
    $stmt->execute([$new_role_id, $user_id]);
    header('Location: users.php');
    exit;
}

if (isset($_GET['delete'])) {
    $user_id = $_GET['delete'];
    if ($user_id != $_SESSION['user_id']) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
        $stmt->execute([$user_id]);
    }
    header('Location: users.php');
    exit;
}

$users = $pdo->query("SELECT u.user_id, u.phone_number, u.full_name, u.role_id, r.role_name FROM users u JOIN roles r ON u.role_id = r.role_id ORDER BY u.user_id")->fetchAll();
$roles = $pdo->query("SELECT role_id, role_name FROM roles")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Users - Admin</title>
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
                <h1>Manage Users (RBAC)</h1>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr><th>ID</th><th>Phone</th><th>Full Name</th><th>Current Role</th><th>Change Role</th><th>Delete</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= $user['user_id'] ?></td>
                            <td><?= htmlspecialchars($user['phone_number']) ?></td>
                            <td><?= htmlspecialchars($user['full_name']) ?></td>
                            <td><span class="badge bg-secondary"><?= $user['role_name'] ?></span></td>
                            <td>
                                <form method="post" class="d-inline">
                                    <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
                                    <select name="role_id" class="form-select form-select-sm d-inline w-auto bg-dark text-white">
                                        <?php foreach ($roles as $role): ?>
                                            <option value="<?= $role['role_id'] ?>" <?= $role['role_id'] == $user['role_id'] ? 'selected' : '' ?>>
                                                <?= $role['role_name'] ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" name="update_role" class="btn btn-sm btn-primary">Update</button>
                                </form>
                            </td>
                            <td>
                                <?php if ($user['user_id'] != $_SESSION['user_id']): ?>
                                    <a href="?delete=<?= $user['user_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')">Delete</a>
                                <?php else: ?>
                                    <span class="text-muted">(You)</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>
</body>
</html>