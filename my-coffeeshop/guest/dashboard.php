<?php
require_once __DIR__ . '/../auth/session.php';
require_role('guest');
require_once __DIR__ . '/../auth/config.php';

$stmt = $pdo->prepare('SELECT id, name, email FROM users WHERE id = :id');
$stmt->execute(['id' => $_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Guest Dashboard</title>
<style>body{font-family:Arial;background:#0D1321;color:#F0EBD8;padding:30px}.panel{max-width:760px;margin:auto;background:#1D2D44;padding:28px;border-radius:14px}a{color:#F0EBD8;margin-right:16px}</style></head><body><main class="panel">
<h1>Welcome, <?= e($user['name'] ?? $_SESSION['user_name']) ?>!</h1><p>Guest Dashboard — My Coffee Shop</p>
<p>Email: <?= e($user['email'] ?? $_SESSION['user_email']) ?></p>
<p><a href="/index.php">Home</a><a href="/product.php">Products</a><a href="/guest/my_orders.php">My Orders</a><a href="/auth/logout.php">Logout</a></p>
</main></body></html>
