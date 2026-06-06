<?php
require_once 'config/db.php';
echo "Connected to " . $dbname . "<br>";
$stmt = $pdo->query("SELECT * FROM roles");
while ($row = $stmt->fetch()) {
    echo "Role: " . $row['role_name'] . "<br>";
}
?>