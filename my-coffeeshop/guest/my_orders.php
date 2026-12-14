<?php
require_once __DIR__ . '/../auth/session.php';
require_role('guest');
require_once __DIR__ . '/../auth/config.php';

$stmt = $pdo->prepare("SELECT o.id,o.quantity,o.total_price,o.status,o.created_at,p.name AS product_name FROM orders o JOIN products p ON p.id=o.product_id WHERE o.user_id=:user_id ORDER BY o.created_at DESC");
$stmt->execute(['user_id' => $_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>My Orders</title>
<style>body{font-family:Arial;background:#0D1321;color:#F0EBD8;padding:24px}.panel{max-width:900px;margin:auto;background:#1D2D44;padding:24px;border-radius:14px}table{width:100%;border-collapse:collapse}th,td{padding:10px;border-bottom:1px solid #748CAB;text-align:left}a{color:#F0EBD8}</style></head><body><main class="panel">
<h1>My Orders</h1><table><tr><th>Order</th><th>Product</th><th>Qty</th><th>Total</th><th>Status</th><th>Date</th></tr>
<?php foreach ($orders as $o): ?><tr><td>#<?= (int)$o['id'] ?></td><td><?= e($o['product_name']) ?></td><td><?= (int)$o['quantity'] ?></td><td>Rp <?= number_format((float)$o['total_price'],0,',','.') ?></td><td><?= e($o['status']) ?></td><td><?= e($o['created_at']) ?></td></tr><?php endforeach; ?>
<?php if (!$orders): ?><tr><td colspan="6">Belum ada pesanan.</td></tr><?php endif; ?></table>
<p><a href="/guest/order.php">Place Order</a> · <a href="/guest/dashboard.php">Dashboard</a></p></main></body></html>
