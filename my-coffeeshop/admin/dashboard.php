<?php
require_once __DIR__ . '/../auth/session.php';
require_role('admin');
require_once __DIR__ . '/../auth/config.php';

$orders = $pdo->query("SELECT o.id,o.quantity,o.total_price,o.status,o.created_at,u.name AS customer_name,p.name AS product_name FROM orders o JOIN users u ON u.id=o.user_id JOIN products p ON p.id=o.product_id ORDER BY o.created_at DESC")->fetchAll();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin Dashboard</title>
<style>body{font-family:Arial;background:#0D1321;color:#F0EBD8;padding:24px}.panel{max-width:1100px;margin:auto;background:#1D2D44;padding:24px;border-radius:14px;overflow:auto}table{width:100%;border-collapse:collapse}th,td{padding:10px;border-bottom:1px solid #748CAB;text-align:left}a{color:#F0EBD8}</style></head><body><main class="panel">
<h1>Admin Dashboard</h1><p>Welcome, <?= e($_SESSION['user_name']) ?>. Total orders: <?= count($orders) ?></p>
<table><tr><th>ID</th><th>Customer</th><th>Product</th><th>Qty</th><th>Total</th><th>Status</th><th>Date</th><th>Action</th></tr>
<?php foreach ($orders as $o): ?><tr><td>#<?= (int)$o['id'] ?></td><td><?= e($o['customer_name']) ?></td><td><?= e($o['product_name']) ?></td><td><?= (int)$o['quantity'] ?></td><td>Rp <?= number_format((float)$o['total_price'],0,',','.') ?></td><td><?= e($o['status']) ?></td><td><?= e($o['created_at']) ?></td><td><a href="/admin/order_detail.php?id=<?= (int)$o['id'] ?>">Detail</a></td></tr><?php endforeach; ?>
<?php if (!$orders): ?><tr><td colspan="8">Belum ada pesanan.</td></tr><?php endif; ?></table>
<p><a href="/index.php">Home</a> · <a href="/auth/logout.php">Logout</a></p></main></body></html>
